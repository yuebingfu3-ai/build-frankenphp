<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreSettingTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x73\x65\x74\x74\x69\x6e\x67", function(Blueprint $table)
{
$table->increments("\x69\x64");
$table->string("\x74\x69\x74\x6c\x65", 100)->nullable()->default("")->index("\x49\x44\x45\x58\x5f\x54\x49\x54\x4c\x45");
$table->string("\x64\x65\x73\x63")->nullable()->default("")->comment("\xe5\x8f\x82\xe6\x95\xb0\xe6\x8f\x8f\xe8\xbf\xb0\xe3\x80\x81\xe5\xa4\x87\xe6\xb3\xa8");
$table->longText("\x73\x65\x74\x74\x69\x6e\x67")->nullable();
});
}

/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
public function down()
{
Schema::drop("\x73\x65\x74\x74\x69\x6e\x67");
}
}
