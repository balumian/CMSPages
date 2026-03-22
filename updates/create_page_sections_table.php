<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * CreatePageSectionsTable Migration
 */
class CreatePageSectionsTable extends Migration
{
    public function up()
    {
        Schema::create('ibox_pages_page_sections', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('page_id')->nullable();
            $table->string('sec_title')->nullable();
            $table->string('sec_type')->nullable();
            $table->string('sec_template')->nullable();
            $table->boolean('is_carousel')->default(0);
            $table->string('sec_class')->nullable();
            $table->integer('posts_per_page')->nullable();
            $table->string('sort_order')->nullable();
            $table->longText('html_content',6000)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ibox_pages_page_sections');
    }
}
