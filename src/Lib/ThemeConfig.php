<?php

namespace LaraFlux\CmsCore\Lib;

class ThemeConfig{

    private static $configuration = [];
    private static $pushAbleSections = [];
    private static $pages = [
        [
            'position'=>1,
            'name'=>'Home',
            'slug'=>'home',
            'show_on_menu'=>true
        ]
    ];

    public function addSection($section){
        self::$configuration[$section['key']] = [
            'title' => $section['title'],
            'position'=>$section['position'],
            'include_section'=>isset($section['include_section']) ? $section['include_section'] : true,
            'view'=>isset($section['view']) && $section['view'] ? $section['view'] : null,
            'section_configs'=>$section['section_configs'] ?? null,
            'pages'=>$section['pages']
        ];
    }

    public function addField($sectionKey, $sectionFields) {
        $content = get_theme_content($sectionKey)?->section_content?->{$sectionFields['key']} ?? null;
        if ($sectionFields['type'] == 'image') {
            $contentValue = $content ? load_image(file_by_id($content)) : $sectionFields['default'];
        }else{
            $contentValue = $content ?? $sectionFields['default'];
        }
        self::$configuration[$sectionKey]['section_fields'][] = array_merge($sectionFields,['value'=>$contentValue]);

    }

    public function addRepeaterGroup($sectionKey,$repeater){
        self::$configuration[$sectionKey]['section_repeater'][$repeater['key']] = [
            'title'=>$repeater['title'],
        ];
    }

    public function addRepeaterField($sectionKey, $repeaterKey ,$repeaterFields){
        self::$configuration[$sectionKey]['section_repeater'][$repeaterKey]['section_fields'][] = $repeaterFields;
    }


    public function setPushAbleSections($addonName,$sections){
        self::$pushAbleSections = array_merge([$addonName=>$sections],self::$pushAbleSections);
    }

    public static function getPushAbleSections(){
        return self::$pushAbleSections;
    }


    public function getContent($sectionKey, $fieldKey)
    {
        if (!isset(self::$configuration[$sectionKey]['section_fields'])) {
            return null; // or return ''; or handle gracefully
        }

        $sectionFields = collect(self::$configuration[$sectionKey]['section_fields']);
        $field = $sectionFields->firstWhere('key', $fieldKey);

        return $field['value'] ?? null; // return null if not found
    }


    public static function getConfigs(){
        return self::$configuration;
    }

    public static function registerPages($pages){
        $pageItem = [];
        foreach ($pages as $item) {
            if (!array_key_exists('show_on_menu',$item)) {
                $item['show_on_menu'] = true;
            }
            $pageItem[] = $item;
        }
        self::$pages = array_merge($pageItem,self::$pages);
    }

    public static function getPages($showOnMenu = true){
        $pages = collect(self::$pages)->sortBy('position');
        if ($showOnMenu) {
            $pages = $pages->where('show_on_menu',true);
        }
        return $pages;
    }
}
