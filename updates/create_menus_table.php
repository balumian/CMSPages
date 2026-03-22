<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * CreateMenusTable Migration
 */
class CreateMenusTable extends Migration
{
    public function up()
    {
        Schema::create('ibox_pages_menus', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title',256);
            $table->string('code',256);
            $table->string('class',256)->nullable();
            $table->boolean('is_active')->default(false);        
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ibox_pages_menus');
    }
}
