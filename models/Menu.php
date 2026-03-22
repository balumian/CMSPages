<?php namespace Ibox\Pages\Models;

use Model;

/**
 * Menu Model
 */
class Menu extends Model
{
    use \October\Rain\Database\Traits\Validation;
    public $implement = [
        \RainLab\Translate\Behaviors\TranslatableModel::class
    ];
    public $translatable = [];
    /**
     * @var string table associated with the model
     */
    public $table = 'ibox_pages_menus';

      /**
     * @var array rules for validation
     */
    public $rules = [
     
    ];

    /**
     * @var array dates attributes that should be mutated to dates
     */
    protected $dates = [
        'created_at',
        'updated_at'
    ];

    public $hasMany = [
    	'menulinks' => [
    		\Ibox\Pages\Models\Menulink::class, 
    		 'key' => 'menu_id'
             
    	]
	];
}
