<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * CreateMenulinksTable Migration
 */
class CreateMenulinksTable extends Migration
{
    public function up()
    {
        Schema::create('ibox_pages_menulinks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('menu_id')->nullable();
            $table->string('title')->nullable();
            $table->string('type')->nullable();
            $table->string('code')->nullable();
            $table->string('class')->nullable();
            $table->string('page')->nullable();
            $table->string('url')->nullable();
            $table->boolean('target')->default(0);
            $table->boolean('hidden')->default(0);
            $table->boolean('is_child')->default(0);
            $table->boolean('is_parent')->default(0);
            $table->boolean('parent')->default(0);
            $table->boolean('orderno')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ibox_pages_menulinks');
    }
}
