<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * CreatePageSettingsTable Migration
 */
class CreatePageSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('ibox_pages_page_settings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title')->nullable();
            $table->string('page')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->boolean('header')->default(1);
            $table->boolean('footer')->default();
            $table->boolean('is_hidden')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ibox_pages_page_settings');
    }
}
