<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * CreateCmsPagesTable Migration
 */
class CreateCmsPagesTable extends Migration
{
    public function up()
    {
        Schema::create('ibox_pages_cms_pages', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ibox_pages_cms_pages');
    }
}
