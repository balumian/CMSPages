<?php namespace Ibox\Pages;

use Backend;
use System\Classes\PluginBase;

/**
 * Pages Plugin Information File
 */
class Plugin extends PluginBase
{
    /**
     * Returns information about this plugin.
     *
     * @return array
     */
    public function pluginDetails()
    {
        return [
            'name'        => 'Pages',
            'description' => 'No description provided yet...',
            'author'      => 'Ibox',
            'icon'        => 'icon-leaf'
        ];
    }

    /**
     * Register method, called when the plugin is first registered.
     *
     * @return void
     */
    public function register()
    {

    }

    /**
     * Boot method, called right before the request route.
     *
     * @return void
     */
    public function boot()
    {

    }

    /**
     * Registers any front-end components implemented in this plugin.
     *
     * @return array
     */
    public function registerComponents()
    {

        return [
            'Ibox\Pages\Components\Menu' => 'Menu',
            'Ibox\Pages\Components\CmsPage' => 'CmsPage',
            'Ibox\Pages\Components\FooterMenu' => 'FooterMenu'
        ];
    }

    /**
     * Registers any back-end permissions used by this plugin.
     *
     * @return array
     */
    public function registerPermissions()
    {
        return []; // Remove this line to activate

        return [
            'ibox.pages.some_permission' => [
                'tab' => 'Pages',
                'label' => 'Some permission'
            ],
        ];
    }

    /**
     * Registers back-end navigation items for this plugin.
     *
     * @return array
     */
    public function registerNavigation()
    {

        return [
            'pages' => [
                'label'       => 'Pages',
                'url'         => Backend::url('ibox/pages/menus'),
                'iconSvg'     => '/plugins/ibox/pages/assets/images/pages-icon.svg',
                'permissions' => ['ibox.pages.*'],
                'order'       => 300,

                'sideMenu' => [
                    'menuslist' => [
                        'label'       => 'Menus',
                        'icon'        => 'icon-link',
                        'url'         => Backend::url('ibox/pages/menus'),
                        'permissions' => ['ibox.pages.menus'],
                    ],
                    'newpage' => [
                        'label'       => 'Create New Page',
                        'icon'        => 'icon-plus',
                        'url'         => Backend::url('ibox/pages/cmspages/create'),
                        'permissions' => ['ibox.pages.pagesettings'],
                    ],
                    'pagesettings' => [
                        'label'       => 'Manage Pages',
                        'icon'        => 'icon-file-o',
                        'url'         => Backend::url('ibox/pages/pagesettings'),
                        'permissions' => ['ibox.pages.pagesettings'],
                    ],
                    'footeroptions' => [
                        'label'       => 'Footer Options',
                        'icon'        => 'icon-file-o',
                        'url'         => Backend::url('ibox/pages/footeroptions/update/1'),
                        'permissions' => ['ibox.pages.footeroptions'],
                    ]
                     
                     
                ]
            ],
        ];
    }
}
