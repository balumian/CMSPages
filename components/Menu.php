<?php namespace Ibox\Pages\Components;

use Cms\Classes\ComponentBase;
use Ibox\Pages\Models\Menu as Menus;
/**
 * Menu Component
 */
class Menu extends ComponentBase
{
    public $slug;
    public $menudata;

    public function componentDetails()
    {
        return [
            'name' => 'Header Menu',
            'description' => 'This component is used for header menu'
        ];
    }

    public function defineProperties()
    {
        return [
            'Menu' => [
                'title' => 'Header Menu',
                'description' => 'Display navigation',                 
            ]
        ];
    }

    public function onRender(){

        $this->slug = $this->page['slug'] = $this->property('Menu')??0;

        $this->menudata = Menus::where('is_active','=',1)->where('code','=','main-menu')->first();

    }

}
