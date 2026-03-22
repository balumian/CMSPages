<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateIboxPagesPageSections3 extends Migration
{
    public function up()
    {
        Schema::table('ibox_pages_page_sections', function($table)
        {
            $table->string('block_title')->nullable();
            $table->text('block_content')->nullable();
            $table->string('btn_link')->nullable();
            $table->string('btn_label')->nullable();
            $table->string('btn_link2')->nullable();
            $table->string('btn_label2')->nullable();
            $table->string('sec_bg')->nullable();
            $table->boolean('sec_col')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('ibox_pages_page_sections', function($table)
        {
            $table->dropColumn('block_title');
            $table->dropColumn('block_content');
            $table->dropColumn('btn_link');
            $table->dropColumn('btn_label');
            $table->dropColumn('btn_link2');
            $table->dropColumn('btn_label2');
            $table->dropColumn('sec_bg');
            $table->dropColumn('sec_col');
        });
    }
}
