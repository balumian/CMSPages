<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * CreateGlobalOptionsTable Migration
 */
class CreateGlobalOptionsTable extends Migration
{
    public function up()
    {
        Schema::create('ibox_pages_global_options', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type');
            $table->longText('value')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ibox_pages_global_options');
    }
}
