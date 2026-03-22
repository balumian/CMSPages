<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateIboxPagesPageSections2 extends Migration
{
    public function up()
    {
        Schema::table('ibox_pages_page_sections', function($table)
        {
            $table->boolean('full_width')->nullable()->default(0);
            $table->boolean('sec_border')->nullable()->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('ibox_pages_page_sections', function($table)
        {
            $table->dropColumn('full_width');
            $table->dropColumn('sec_border');
        });
    }
}
