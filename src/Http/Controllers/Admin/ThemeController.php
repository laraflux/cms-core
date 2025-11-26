<?php

namespace LaraFlux\CmsCore\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use LaraFlux\CmsCore\Lib\FileHandler;
use LaraFlux\CmsCore\Lib\ThemeConfig;
use LaraFlux\CmsCore\Models\SectionPusher;
use LaraFlux\CmsCore\Models\Theme;
use LaraFlux\CmsCore\Models\ThemeContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ThemeController extends Controller
{
    public function list()
    {
        $themes = Theme::where('status', 1)->get();
        return view('admin.theme.list', compact('themes'));
    }

    public function customize($pageSlug)
    {
        $pages = get_pages(false);
        $page = $pages->where('slug', $pageSlug)->firstOrFail();
        $configs = ThemeConfig::getConfigs();
        $configs = collect($configs)->filter(function ($section) use ($page) {
            if ($section['pages'] == '*') {
                return true;
            }
            return in_array($page['slug'], $section['pages']);
        })->sortBy(function ($item) {
            return $item['position'];
        });
        $pushableSections = ThemeConfig::getPushAbleSections();

        return view('admin.theme.customize', compact('configs', 'page', 'pages', 'pushableSections'));
    }

    public function storeCustomization(Request $request, $pageSlug, $section, $repeaterKey = null)
    {

        $configs = ThemeConfig::getConfigs();
        if (!array_key_exists($section, $configs)) {
            return response()->json([
                'status'  => 'error',
                'errors'  => ['section_error' => ['Section key doesn\'t match']]
            ]);
        }
        $config = json_decode(json_encode($configs[$section]));
        if (!$repeaterKey) {
            if (!isset($config->section_fields)) {
                return response()->json([
                    'status'  => 'error',
                    'errors'  => ['section_error' => ['Section key doesn\'t match']]
                ]);
            };
            $sectionFields = $config->section_fields;
        } else {
            if (!isset($config->section_repeater->{$repeaterKey}->section_fields)) {
                return response()->json([
                    'status'  => 'error',
                    'errors'  => ['section_error' => ['Repeater key doesn\'t match']]
                ]);
            }
            $sectionFields = $config->section_repeater->{$repeaterKey}->section_fields;
        }
        $validationRule = [];
        foreach ($sectionFields as $sectionField) {
            if ($sectionField->type == 'image') {
                $validationRule[$sectionField->key] = ['nullable', 'image', 'mimes:' . str_replace('.', '', $sectionField->accept)];
                continue;
            }
            $validationRule[$sectionField->key] = ['required'];
        }
        $validator = Validator::make($request->all(), $validationRule);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors'  => $validator->errors()
            ]);
        }

        $activeTheme = get_active_theme();
        if (!$repeaterKey) {
            $themeContent = ThemeContent::where('section_key', $section)->where('is_repeater', 0)->where('theme_id', $activeTheme->id)->first();
        } else {
            $themeContent = ThemeContent::where('section_key', $section)->where('repeater_key', $repeaterKey)->where('id', $request->id)->where('theme_id', $activeTheme->id)->first();
        }

        if (!$themeContent) {
            $themeContent = new ThemeContent();
            $themeContent->section_key = $section;
            $themeContent->theme_id = $activeTheme->id;
        }
        $contents = [];
        foreach ($sectionFields as $sectionField) {
            if ($sectionField->type == 'image') {
                if ($request->hasFile($sectionField->key)) {
                    try {
                        $imageData = [
                            'file' => $request->{$sectionField->key},
                            'path' => 'assets/images/frontend/',
                            'prevFile' => null,
                        ];
                        $fileHandler = new FileHandler;
                        $imageId = $fileHandler->uploadFile('image', $imageData);
                        $contents[$sectionField->key] = $imageId;
                    } catch (\Exception $e) {
                        return response()->json([
                            'status'  => 'error',
                            'errors'  => ['file_upload_issue' => ['Something wrong']]
                        ]);
                    }
                } elseif ($themeContent) {
                    $contents[$sectionField->key] = $themeContent?->section_content?->{$sectionField->key} ?? null;
                }
                continue;
            }
            $contents[$sectionField->key] = $request->{$sectionField->key};
        }
        $themeContent->section_content = $contents;
        if ($repeaterKey) {
            $themeContent->repeater_key = $repeaterKey;
            $themeContent->is_repeater = 1;
        }
        $themeContent->save();
        $repeaterSlice = null;
        $tableContent = null;
        if ($repeaterKey) {
            $repeaterSlice = view('Theme::slices.' . $section . '.' . $repeaterKey, ['repeaterValue' => $themeContent])->render();
            $tableContent = '<tr>
                                <td>' . __(Str::limit(reset($themeContent->section_content), 10)) . '</td>
                                <td>
                                    <button class="edit-icon action-icon text-primary editElement" data-config-id="' . $section . '_' . $repeaterKey . '" data-section_repeater=' . json_encode($sectionFields) . ' data-contents=\'' . json_encode($themeContent->section_content) . '\' data-repeater="' . $section . '_' . $repeaterKey . '" data-content_id="' . $themeContent->id . '"><i class="fas fa-pen"></i></button>
                                    <button type="button" class="remove-icon action-icon text-danger ms-1 removeConfirmation" data-action="' . route('admin.theme.element.delete', [$pageSlug, $section, $repeaterKey, $themeContent->id]) . '" data-repeater="' . $section . '_' . $repeaterKey . '" data-id="' . $themeContent->id . '"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>';
        }



        return response()->json([
            'status'  => 'success',
            'repeaterSlice' => $repeaterSlice,
            'themeContent' => $themeContent,
            'tableContent' => $tableContent,
            'isEdited' => $request->id ? true : false
        ]);
    }

    public function activate($themeId)
    {
        $theme = Theme::findOrFail($themeId);
        set_option('active_theme', $theme->nickname);
        cache()->delete('themeContents');
        $alert = ['success', 'Theme activated successfully'];
        return back()->withAlert($alert);
    }

    public function deleteElement($pageSlug, $section, $repeaterKey, $id)
    {
        $themeContent = ThemeContent::where('section_key', $section)->where('repeater_key', $repeaterKey)->where('is_repeater', 1)->find($id);
        if (!$themeContent) {
            return response()->json([
                'status'  => 'error',
                'errors'  => ['no_element' => ['Element not found']]
            ]);
        }

        $themeContent->delete();

        return response()->json([
            'status'  => 'success'
        ]);
    }


    public function seoUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'meta_keywords' => 'required',
            'meta_description' => 'required',
            'seo_image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'errors'  => $validator->errors()
            ]);
        }

        $seoImage = get_option('seo_image');
        if ($request->hasFile('seo_image')) {
            try {
                $imageData = [
                    'file' => $request->{'seo_image'},
                    'path' => 'assets/images/frontend/seo_images',
                    'prevFile' => null,
                ];
                $fileHandler = new FileHandler;
                $imageId = $fileHandler->uploadFile('image', $imageData);
                $seoImage = $imageId;
            } catch (\Exception $e) {
                return response()->json([
                    'status'  => 'error',
                    'errors'  => ['file_upload_issue' => ['Something wrong']]
                ]);
            }
        }


        set_option('seo_meta_keywords', $request->meta_keywords);
        set_option('seo_meta_description', $request->meta_description);
        set_option('seo_image', $seoImage);

        return response()->json([
            'status'  => 'success'
        ]);
    }

    public function logoIconUpdate(Request $request)
    {
        $darkBgLogo = get_option('dark_bg_logo');
        $lightBgLogo = get_option('light_bg_logo');
        $favicon = get_option('favicon');

        if ($request->hasFile('dark_bg_logo')) {
            try {
                $imageData = [
                    'file' => $request->dark_bg_logo,
                    'path' => 'assets/images/logoIcons',
                    'prevFile' => null,
                ];
                $fileHandler = new FileHandler;
                $imageId = $fileHandler->uploadFile('image', $imageData);
                $darkBgLogo = $imageId;
            } catch (\Exception $e) {
                return response()->json([
                    'status'  => 'error',
                    'errors'  => ['file_upload_issue' => ['Something wrong']]
                ]);
            }
        }

        if ($request->hasFile('light_bg_logo')) {
            try {
                $imageData = [
                    'file' => $request->light_bg_logo,
                    'path' => 'assets/images/logoIcons',
                    'prevFile' => null,
                ];
                $fileHandler = new FileHandler;
                $imageId = $fileHandler->uploadFile('image', $imageData);
                $lightBgLogo = $imageId;
            } catch (\Exception $e) {
                return response()->json([
                    'status'  => 'error',
                    'errors'  => ['file_upload_issue' => ['Something wrong']]
                ]);
            }
        }

        if ($request->hasFile('favicon')) {
            try {
                $imageData = [
                    'file' => $request->favicon,
                    'path' => 'assets/images/logoIcons',
                    'prevFile' => null,
                ];
                $fileHandler = new FileHandler;
                $imageId = $fileHandler->uploadFile('image', $imageData);
                $favicon = $imageId;
            } catch (\Exception $e) {
                return response()->json([
                    'status'  => 'error',
                    'errors'  => ['file_upload_issue' => ['Something wrong']]
                ]);
            }
        }

        set_option('dark_bg_logo', $darkBgLogo);
        set_option('light_bg_logo', $lightBgLogo);
        set_option('favicon', $favicon);

        return response()->json([
            'status'  => 'success'
        ]);
    }


    public function pushSection(Request $request)
    {
        if (!$request->selected_section) {
            $alert = ['danger', 'No section selected'];
            return back()->withAlert($alert);
        }
        $selectedSection = json_decode($request->selected_section, true);
        $sectionPusher = new SectionPusher;
        $sectionPusher->section_name = $selectedSection[1];
        $sectionPusher->addon_name = $selectedSection[0];
        $sectionPusher->section_position = $request->section_position;
        $sectionPusher->page_slug = $request->page_slug;
        $sectionPusher->save();

        $alert = ['success', 'Section pushed successfully'];
        return back()->withAlert($alert);
    }

    public function deletePushedSection(Request $request)
    {
        $sectionPusher = SectionPusher::find($request->section_id);
        $sectionPusher->delete();

        $alert = ['success', 'Section deleted successfully'];
        return back()->withAlert($alert);
    }

    public function aiGenerate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
            'tone'   => 'nullable|string',
            'length' => 'nullable|string',
        ]);

        $tone = $request->input('tone');
        $length = $request->input('length');

        $lengthHints = [
            'short' => 'about 1-2 sentences (40-60 words).',
            'medium' => 'about 3-4 sentences (80-120 words).',
            'long' => 'about 1-2 short paragraphs (150-220 words).',
        ];

        $toneHint = $tone ? "Tone: {$tone}." : '';
        $lengthHint = $lengthHints[$length] ?? '';

        $system = 'You are a helpful assistant that writes clear, high-converting website copy. '
            . 'Respect the user prompt, keep it concise, avoid fluff, and return only raw text without markdown or code fences.';
        $user = trim($request->string('prompt'));
        $finalUserPrompt = trim("{$user}\n\n{$toneHint} Aim for {$lengthHint}");

        try {
            $apiKey = get_option('openai_api_key') ?: config('openai.api_key');
            if (!$apiKey) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'OpenAI API key is not configured. Please set it in AI Settings.'
                ], 422);
            }

            $client = \OpenAI::factory()
                ->withApiKey($apiKey)
                ->make();
            $model = env('OPENAI_MODEL', 'gpt-4o-mini');
            $response = $client->chat()->create([
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $system],
                    ['role' => 'user', 'content' => $finalUserPrompt],
                ],
                'temperature' => 0.7,
            ]);

            $text = trim($response->choices[0]->message->content ?? '');
            if ($text === '') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Empty response from AI.'
                ], 502);
            }

            return response()->json([
                'status' => 'success',
                'text' => $text,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function aiSettings()
    {
        $apiKey = get_option('openai_api_key');
        return view('admin.theme.ai_settings', compact('apiKey'));
    }

    public function aiSettingsUpdate(Request $request)
    {
        $request->validate([
            'openai_api_key' => 'required|string',
        ]);

        set_option('openai_api_key', $request->input('openai_api_key'));

        return back()->withAlert(['success', 'OpenAI API key updated successfully']);
    }
}
