<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateIboxPagesPageSettings2 extends Migration
{
    public function up()
    {
        Schema::table('ibox_pages_page_settings', function($table)
        {
            $table->string('page_title', 255)->nullable();
            $table->text('page_desc')->nullable();
            $table->boolean('feature_img')->nullable()->change();
        });
    }
    
    public function down()
    {
        Schema::table('ibox_pages_page_settings', function($table)
        {
            $table->dropColumn('page_title');
            $table->dropColumn('page_desc');
            $table->boolean('feature_img')->nullable(false)->change();
        });
    }
}
