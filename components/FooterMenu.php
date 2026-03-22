<?php namespace Ibox\Pages\Components;

use Cms\Classes\ComponentBase;
use Ibox\Pages\Models\Menu;
/**
 * FooterMenu Component
 */
class FooterMenu extends ComponentBase
{
    public $menudata;
    public function componentDetails()
    {
        return [
            'name' => 'FooterMenu',
            'description' => 'This component is used for footer menu'
        ];
    }

    public function defineProperties()
    {
        return [
            'Menu' => [
                'title' => 'Footer Menu',
                'description' => 'Display navigation',                 
            ]
        ];
    }

    public function onRender(){


        $this->menudata = Menu::where('is_active','=',1)->where('code','=','footer-menu')->first();
     

    }
}
