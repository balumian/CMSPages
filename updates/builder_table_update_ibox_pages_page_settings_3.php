<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateIboxPagesPageSettings3 extends Migration
{
    public function up()
    {
        Schema::table('ibox_pages_page_settings', function($table)
        {
            $table->string('page_sub_title', 255)->nullable();
            $table->string('class_name', 255)->nullable();
            $table->integer('style_template')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('ibox_pages_page_settings', function($table)
        {
            $table->dropColumn('page_sub_title');
            $table->dropColumn('class_name');
            $table->dropColumn('style_template');
        });
    }
}
