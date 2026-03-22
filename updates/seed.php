<?php namespace Ibox\Pages\Updates;

use Seeder;
use Ibox\Pages\Models\PageSetting;
use Ibox\Pages\Models\Menu;
use Cms\Classes\Page as Pg;
use Cms\Classes\Theme;
use Ibox\Pages\Models\FooterOption;
class SeedCreatePageSettingsTable extends Seeder {
    public function run(){
        $theme = Theme::getEditTheme();
        $pages = Pg::listInTheme($theme, true);

        foreach ( $pages as $page ){
            if(strpos($page->url, ':') === false){
            PageSetting::create([
                'title' => $page->title,
                'page'  => $page->url
            ]);
            }
        }

        // Create Menu List
        Menu::create([
            'title' => 'Main Menu',
            'code' => 'main-menu',
        ]);
        Menu::create([
            'title' => 'Footer Menu',
            'code' => 'footer-menu',
        ]);
        
        // Footer Create
        
        FooterOption::create([
            'copyright' => '<p>© Copyrights 2022&nbsp;<a href="#">Innovation Box</a></p>',
            'innovated' => '<p>Innovated by&nbsp;<a href="https://www.innovationbox.ae/" target="_blank">Innovation Box</a></p>'
            ]);
    }
}