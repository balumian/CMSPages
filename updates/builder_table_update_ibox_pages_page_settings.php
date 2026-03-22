<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateIboxPagesPageSettings extends Migration
{
    public function up()
    {
        Schema::table('ibox_pages_page_settings', function($table)
        {
            $table->boolean('feature_img')->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('ibox_pages_page_settings', function($table)
        {
            $table->dropColumn('feature_img');
        });
    }
}
