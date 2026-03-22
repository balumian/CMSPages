<?php namespace Ibox\Pages\Models;

use Model;
use Lang;
use Ibox\Posts\Models\Post;
use Ibox\Forms\Models\Form;
use Ibox\Slider\Models\Slider;
/**
 * PageSection Model
 */
class PageSection extends Model
{
    use \October\Rain\Database\Traits\Validation;
    public $implement = [
        \RainLab\Translate\Behaviors\TranslatableModel::class
    ];
    public $translatable = ['sec_title'];
    /**
     * @var string table associated with the model
     */
    public $table = 'ibox_pages_page_sections';

    /**
     * @var array guarded attributes aren't mass assignable
     */
    protected $guarded = ['*'];

    protected $jsonable = ['html_content'];
    /**
     * @var array fillable attributes are mass assignable
     */
    protected $fillable = [];

    /**
     * @var array rules for validation
     */
    public $rules = [];


    /**
     * @var array dates attributes that should be mutated to dates
     */
    protected $dates = [
        'created_at',
        'updated_at'
    ];


    public function filterFields($fields, $context = null){
        
        if($this->sec_type != 'html_content'){
             if(isset($fields->html_content)){
                $fields->html_content->hidden = true;
             }
        }else{
            if(isset($fields->html_content)){
                $fields->html_content->hidden = false;
                $fields->sec_template->hidden = true;
                $fields->full_width->hidden = false;
                $fields->sec_border->hidden = false;
            }
        }
        
        if($this->sec_type == 'eventlist' || $this->sec_type == 'postlist'){
            $fields->is_carousel->hidden = false;
            $fields->sec_template->hidden = false;
             
        }
        if($this->sec_type == 'form_section'){
            $fields->sec_form->hidden = false;
            $fields->sec_template->hidden = true;
        }
        if($this->sec_type == 'slider'){
            $fields->sec_template->hidden = false;
            $fields->slider_data->hidden = false;
        }
        if($this->sec_type == 'content_block'){
            $fields->block_title->hidden = false;
            $fields->block_content->hidden = false;
            $fields->btn_link->hidden = false;
            $fields->btn_label->hidden = false;
            $fields->btn_link2->hidden = false;
            $fields->btn_label2->hidden = false;
            $fields->sec_col->hidden = false;
            $fields->sec_bg->hidden = false;
        }

         
         
    }
    public function getSecTypeOptions(){
        return [
            'na' => 'Select section', 
            'slider' => 'Sliders', 
            'eventlist' => 'Event List', 
            'postlist' => 'Post List',
            'html_content' => 'Html Content', 
            'offer' => 'Offer Section', 
            'charter-slider'=> 'Charter Slider Section', 
            'form_section'=> 'Form Section',
            'content_block' => 'Content Block',
            'our_vision' => 'Our Vision Section',
            'text_slider' => 'Text Slider',
            'charter_list' => 'Charter Listing',
            'brokerage_list' => 'Brokerage Listing'
            ];
    }

    public function getSecTemplateOptions(){
        if($this->sec_type == 'slider'){
            return ['1' => 'Template 1 (Image Slider)', '2' => 'Template 2 (Header background video)', '3' => 'Template 3 (Image slider with background)'];
        }
        elseif($this->sec_type == 'eventlist'){
            return ['1' => 'Style 1', '1' => 'Style 2'];
        }
        elseif($this->sec_type == 'postlist'){
            return ['1' => 'Style 1', '2' => 'Style 2', '3' => 'Style 3', '4' => 'Style 4'];
        }
        
        return ['1' => 'Template 1 (Image Slider)', '2' => 'Template 2 (Header background video)', '3' => 'Template 3 (Image slider with background)'];
        
    }
    public function getSliderDataOptions(){
        return Slider::orderBy('created_at')->lists('title', 'id');
    }
    public function getSecFormOptions(){
        return Form::lists('title','id');
    }
    public function getSortOrderOptions()
    {
        $options = Post::$allowedSortingOptions;

        foreach ($options as $key => $value) {
            $options[$key] = Lang::get($value);
        }

        return $options;
    }
   
}
