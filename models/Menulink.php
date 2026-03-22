<?php namespace Ibox\Pages\Models;

use Cms\Classes\Page as Pg;
use Cms\Classes\Partial as Prtl;
use Cms\Classes\Theme;
use Model;

/**
 * Menulink Model
 */
class Menulink extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $implement = [
        \RainLab\Translate\Behaviors\TranslatableModel::class
    ];
    public $translatable = ['title'];

    /**
     * @var string table associated with the model
     */
    public $table = 'ibox_pages_menulinks';

    /**
     * @var array rules for validation
     */
    public $rules = [
        'title'   => 'required',
    ];

    /**
     * @var array dates attributes that should be mutated to dates
     */
    protected $dates = [
        'created_at',
        'updated_at'
    ];

    protected $pages = [];
    protected $partials = [];

    public function pages()
    {
        if ( !$this->pages )
        {
            $theme = Theme::getEditTheme();
            $pages = Pg::listInTheme($theme, true);

            $options = [];
            foreach ( $pages as $page ){
                if(strpos($page->url, ':') === false){
                $options[$page->url] = $page->title . ' ('.$page->url.')';
                }

            }
            asort($options);

            $this->pages = $options;
            return $this->pages;
        }
    }
    
    public function filterFields($fields, $context = null){
        if($this->type == 'page'){
            $fields->url->hidden = true;
            $fields->page->hidden = false;
        }
        if($this->type == 'url'){
            $fields->url->hidden = false;
            $fields->page->hidden = true;

        }
        if($this->is_child){
            $fields->parent->hidden = false;
        }else{
            $fields->parent->hidden = true;
           
        }
    }

    public function getPageOptions(){
    
        return self::pages();
    }

    public function getParentOptions(){
        return self::where('is_parent',1)->lists('title','id');
    }

}
