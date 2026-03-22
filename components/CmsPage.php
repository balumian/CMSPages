<?php namespace Ibox\Pages\Components;

use Cms\Classes\ComponentBase;
use Ibox\Pages\Models\PageSetting;
/**
 * CmsPage Component
 */
class CmsPage extends ComponentBase
{
    public function componentDetails()
    {
        return [
            'name' => 'CmsPage',
            'description' => 'No description provided yet...'
        ];
    }

    public function defineProperties()
    {
        return [];
    }

    public function sections(){
        $page = PageSetting::where('page',$this->page->url)->first();
        return $page;
    }
}
