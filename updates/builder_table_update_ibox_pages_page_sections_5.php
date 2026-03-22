<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateIboxPagesPageSections5 extends Migration
{
    public function up()
    {
        Schema::table('ibox_pages_page_sections', function($table)
        {
            $table->integer('slider_data')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('ibox_pages_page_sections', function($table)
        {
            $table->dropColumn('slider_data');
        });
    }
}
