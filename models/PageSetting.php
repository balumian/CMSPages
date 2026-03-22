<?php namespace Ibox\Pages\Models;
use Cms\Classes\Page as Pg;
use Cms\Classes\PartialStack as Prtl;
use Cms\Classes\Theme;
use Ibox\Events\Models\Eventlist;
use Model;

/**
 * PageSetting Model
 */
class PageSetting extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /**
     * @var string table associated with the model
     */
    public $table = 'ibox_pages_page_settings';

    public $implement = [
        \RainLab\Translate\Behaviors\TranslatableModel::class
    ];
    public $translatable = ['title'];

    /**
     * @var array guarded attributes aren't mass assignable
     */
    protected $guarded = ['*'];

    /**
     * @var array fillable attributes are mass assignable
     */
    protected $fillable = [];

    /**
     * @var array rules for validation
     */
    public $rules = [];

    protected $jsonable = ['page_content'];

    /**
     * @var array dates attributes that should be mutated to dates
     */
    protected $dates = [
        'created_at',
        'updated_at'
    ];
    
    public $attachOne = [
    'feature' => 'System\Models\File'
    ];
    
    public $hasMany = [
    	'pagesections' => [
    		\Ibox\Pages\Models\PageSection::class, 
    		 'key' => 'page_id',
    		 'order' => 'sec_order asc'
    		 
             
    	]
	];
	
	 public function filterFields($fields, $context = null){
        
        if($this->feature_img == true){
            $fields->feature->hidden = false;
            $fields->page_title->hidden = false;
            $fields->page_desc->hidden = false;
            $fields->style_template->hidden = false;
            $fields->page_sub_title->hidden = false;
            $fields->class_name->hidden = false;
        }

    }
    
    public function getStyleTemplateOptions(){
        return ['0' => 'Select Template', '1' => 'Half Banner', '2' => 'Banner Bottom Content' , '3' => 'Banner Top Content', '4' => 'Side Feature Image Banner', '5' => 'Full Hight Banner'];
    }
	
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

    public function beforeUpdate(){
        $theme = Theme::getEditTheme();
        $pages = $pages = Pg::listInTheme($theme, true);
        foreach ( $pages as $page ){
            if($this->page == $page->url){
             $page->title = $this->title;
             $page->meta_title = $this->meta_title;
             $page->meta_description = $this->meta_description;
             $page->is_hidden = $this->is_hidden;
             $page->save();
            }else{
                // throw new \Exception("Not Matched");
            }
        }

    }

    public function beforeDelete(){
        $theme = Theme::getEditTheme();
        $pages = $pages = Pg::listInTheme($theme, true);
        foreach ( $pages as $page ){
            if($this->page == $page->url){
                $page->delete();
            } 
        }

    }

}
