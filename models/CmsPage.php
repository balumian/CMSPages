<?php namespace Ibox\Pages\Models;

use Model;

/**
 * CmsPage Model
 */
class CmsPage extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /**
     * @var string table associated with the model
     */
    public $table = 'ibox_pages_page_settings';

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

    /**
     * @var array dates attributes that should be mutated to dates
     */
    protected $dates = [
        'created_at',
        'updated_at'
    ];

    public function beforeSave()
    {
        $page = new \Cms\Classes\Page([
            'fileName' => $this->url,
            'title' => $this->title,
            'url' => '/'.$this->url,
            'layout' => 'main',
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'is_hidden' => false,
            'markup' => "
            {% set cmspage = CmsPage.sections %}
            {% put header = cmspage.header %}
            {% put footer = cmspage.footer %}
            
            {% if(cmspage.feature_img) %}
               {% partial 'theme/feature-image' cms = cmspage %}
            {% endif %}
            
            {% for section in cmspage.pagesections %}
            
            {# Image Slider Style 1 #}
            {% if(section.sec_type == 'slider' and section.sec_template == '1') %}
                 {% partial 'theme/slider01' section = section %}
            {% endif %}
            
            {# Video Banner #}
            {% if(section.sec_type == 'slider' and section.sec_template == '2') %}
                 {% partial 'theme/slider02' section = section %}
            {% endif %}
            
            {# Featured Image Slider #}
            {% if(section.sec_type == 'slider' and section.sec_template == '3') %}
                 {% partial 'theme/slider03' section = section %}
            {% endif %}
            
            {# News/Post Style 1 #}
            {% if(section.sec_type == 'postlist') %}
                 {% partial 'theme/news01' section = section %}
            {% endif %}
            {% if(section.sec_type == 'offer') %}
                 {% partial 'theme/about-offer' section = section%}
            {% endif %}
            
            {% if(section.sec_type == 'charter-slider') %}
                 {% partial 'theme/charter-slider' section = section%}
            {% endif %}
            {# Event Style 1 #}
            {% if(section.sec_type == 'eventlist' and section.sec_template == '1') %}
                 {% partial 'theme/event01' %}
            {% endif %}
            {# Event Style 2 #}
            {% if(section.sec_type == 'eventlist' and section.sec_template == '2') %}
                 {% partial 'theme/event02' %}
            {% endif %}
            {# Event Style 3 #}
            {% if(section.sec_type == 'eventlist' and section.sec_template == '3') %}
                 {% partial 'theme/event03' %}
            {% endif %}
            {# Custom Html Section #}
            {% if(section.sec_type == 'html_content') %}
                 {% partial 'theme/htmlcontent' section = section%}
            {% endif %}
            {# Form Section #}
            {% if(section.sec_type == 'form_section') %}
                 {% partial 'theme/form' section = section%}
            {% endif %}
            {% if(section.sec_type == 'content_block') %}
                 {% partial 'theme/content-block' section = section%}
            {% endif %}
            {% if(section.sec_type == 'content_block') %}
                 {% partial 'theme/content-block' section = section%}
            {% endif %}
            {% if(section.sec_type == 'our_vision') %}
                 {% partial 'theme/our-vision' section = section%}
            {% endif %}
            {% if(section.sec_type == 'brokerage_list') %}
                 {% partial 'theme/brokerage-listing' section = section%}
            {% endif %}
            {% if(section.sec_type == 'charter_list') %}
                 {% partial 'theme/charter-listing' section = section%}
            {% endif %}
            {% endfor %}
            "
        ]);
        $page->attributes['CmsPage'] = [];
        $page->save();
        $this->page = $page->url;
        unset($this->url);
     //    unset($this->is_hidden);
     //    unset($this->meta_title);
     //    unset($this->meta_description);
        
    }
 
}
