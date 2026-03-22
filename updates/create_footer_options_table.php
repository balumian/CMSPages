<?php namespace Ibox\Pages\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;

/**
 * CreateFooterOptionsTable Migration
 */
class CreateFooterOptionsTable extends Migration
{
    public function up()
    {
        Schema::create('ibox_pages_footer_options', function (Blueprint $table) {
            $table->increments('id');
            $table->string('class_name')->nullable();
            $table->string('id_name')->nullable();
            $table->longText('copyright',1200)->nullable();
            $table->longText('innovated',1200)->nullable();
            $table->longText('content',1200)->nullable();
            $table->longText('footer_sections',6000)->nullable();
            $table->integer('foo_form')->nullable();
            $table->boolean('display_logo')->default(1);
            $table->boolean('social_icons')->default(1);
            $table->boolean('contactno')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ibox_pages_footer_options');
    }
}
