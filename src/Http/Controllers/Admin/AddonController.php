<?php

namespace LaraFlux\CmsCore\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use LaraFlux\CmsCore\Lib\FileHandler;
use LaraFlux\CmsCore\Models\Addon;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class AddonController extends Controller
{
    /**
     * @return View|Factory|Application
     */
    public function index(): View|Factory|Application
    {
        $addons = Addon::get();
        return view('admin.addons.index',compact('addons'));
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function status(Request $request): mixed
    {
        $request->validate([
            'id' => 'required'
        ]);

        $addon = Addon::findOrFail($request->id);

        $activatorClass = "App\\Addons\\$addon->nickname\\Activator";
        $activator = new $activatorClass;

        if ($addon->status == 1) {
            $activator->deactivate();
            $addon->status = 0;
            $alert = ['success', 'Addon deactivated successfully'];
        } else {
            $finalAddonPath = base_path("app/Addons/{$addon->nickname}");
            $migrationPath = "$finalAddonPath/database/migrations";

            if (is_dir($migrationPath)) {
                try {
                    $relativePath = ltrim(str_replace(base_path(), '', $migrationPath), '/\\');
                    Artisan::call('migrate', [
                        '--path' => $relativePath,
                        '--force' => true,
                    ]);
                } catch (\Throwable $e) {
                    return back()->withAlert(['danger', 'Migration failed during activation: ' . $e->getMessage()]);
                }
            }

            $activator->activate();
            $addon->status = 1;
            $alert = ['success', 'Addon activated successfully'];
        }

        $addon->save();

        return back()->withAlert($alert);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function add(Request $request): mixed
    {
        $request->validate([
            'file' => 'required|file|mimes:zip',
        ]);

        if (!extension_loaded('zip')) {
            return back()->withAlert(['danger', 'Zip extension is not enabled on the server.']);
        }

        $location = 'app/Addons';
        $zipFile = $request->file('file');

        try {
            $fileHandler = new FileHandler;
            $fileName = $fileHandler->uploadFile('file', [
                'file' => $zipFile,
                'path' => $location,
                'prevFile' => null,
            ]);
        } catch (\Throwable $e) {
            return back()->withAlert(['danger', 'File upload failed: ' . $e->getMessage()]);
        }

        $zipPath = base_path(file_by_id($fileName));
        $tempExtractPath = base_path("$location/_temp_addon");

        if (!$this->extractZip($zipPath, $tempExtractPath)) {
            $this->removeDir($tempExtractPath);
            $this->removeFile($zipPath);
            return back()->withAlert(['danger', 'Failed to extract the addon ZIP file.']);
        }

        $composerPath = "$tempExtractPath/composer.json";
        if (!file_exists($composerPath)) {
            $this->removeDir($tempExtractPath);
            $this->removeFile($zipPath);
            return back()->withAlert(['danger', 'Invalid addon structure. composer.json is missing.']);
        }

        $addonConfig = json_decode(file_get_contents($composerPath));

        if (empty($addonConfig->nickname)) {
            $this->removeDir($tempExtractPath);
            $this->removeFile($zipPath);
            return back()->withAlert(['danger', 'Addon nickname is missing in composer.json.']);
        }

        $finalAddonPath = base_path("$location/{$addonConfig->nickname}");

        if (file_exists($finalAddonPath)) {
            $this->removeDir($tempExtractPath);
            $this->removeFile($zipPath);
            return back()->withAlert(['danger', 'This addon already exists.']);
        }

        $requiredAddons = $addonConfig->required_addons ?? [];

        if (is_array($requiredAddons) && !empty($requiredAddons)) {
            $installedAddons = Addon::whereIn('nickname', $requiredAddons)
                ->pluck('nickname')
                ->toArray();

            $missingAddons = array_diff($requiredAddons, $installedAddons);

            if (!empty($missingAddons)) {
                $this->removeDir($tempExtractPath);
                $this->removeFile($zipPath);

                return back()->withAlert([
                    'danger',
                    'Missing required addons: ' . implode(', ', $missingAddons)
                ]);
            }
        }


        rename($tempExtractPath, $finalAddonPath);

        $requiredVersion = $addonConfig->required_system_version ?? '0.0';
        if (!version_compare(systemVersion(), $requiredVersion, '>=')) {
            $this->removeDir($finalAddonPath);
            $this->removeFile($zipPath);
            return back()->withAlert([
                'danger',
                'Your system version must be at least ' . $requiredVersion,
            ]);
        }

        Addon::create([
            'name' => $addonConfig->name ?? 'Unnamed Addon',
            'nickname' => $addonConfig->nickname,
            'version' => $addonConfig->version ?? '1.0.0',
            'required_addons' => $addonConfig->required_addons ?? null,
            'description' => $addonConfig->description ?? '',
            'is_free' => $addonConfig->is_default ?? 0,
            'status' => 0,
        ]);

        $this->removeFile($zipPath);

        return back()->withAlert(['success' , 'Addon installed successfully.']);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function delete(Request $request): mixed
    {
        $request->validate([
            'id' => 'required'
        ]);

        $addon = Addon::findOrFail($request->id);
        $addonPath = base_path('app/Addons/' . $addon->nickname);
        $migrationPath = "$addonPath/database/migrations";

        if (is_dir($migrationPath)) {
            try {
                $relativePath = ltrim(str_replace(base_path(), '', $migrationPath), '/\\');
                Artisan::call('migrate:rollback', [
                    '--path' => $relativePath,
                    '--force' => true,
                ]);
            } catch (\Throwable $e) {
                return back()->withAlert(['danger', 'Migration rollback failed: ' . $e->getMessage()]);
            }
        }

        $activatorClass = "App\\Addons\\$addon->nickname\\Activator";
        $activator = new $activatorClass;
        $activator->delete();

        $this->removeDir($addonPath);
        $addon->delete();

        $alert = ['success', 'Addon deleted successfully (with tables dropped)'];
        return back()->withAlert($alert);
    }


    /**
     * @param $zipFilePath
     * @param $extractToPath
     * @return bool
     */
    public function extractZip($zipFilePath, $extractToPath): bool
    {
        $zip = new \ZipArchive();
        if ($zip->open($zipFilePath) !== true) {
            return false;
        }

        $zip->extractTo($extractToPath);
        $zip->close();

        return true;
    }

    /**
     * @param $path
     * @return void
     */
    protected function removeFile($path): void
    {
         $fileManager = new FileHandler();
         $fileManager->deleteFile($path);
     }

    /**
     * @param $location
     * @return void
     */
    protected function removeDir($location): void
     {
         $fileManager = new FileHandler();
         $fileManager->deleteDirectory($location);
     }

    /**
     * @param $source
     * @param $destination
     * @return void
     */
    protected function copyFolder($source, $destination): void
     {
         if (!is_dir($destination)) {
             mkdir($destination, 0777, true);
         }

         $iterator = new \RecursiveIteratorIterator(
             new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
             \RecursiveIteratorIterator::SELF_FIRST
         );

         foreach ($iterator as $file) {
             $target = $destination . '/' . $iterator->getSubPathName();

             if ($file->isDir()) {
                 mkdir($target);
             } else {
                 copy($file, $target);
             }
         }
     }
}
