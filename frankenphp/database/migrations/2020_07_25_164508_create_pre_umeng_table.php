<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreUmengTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x75\x6d\x65\x6e\x67", function(Blueprint $table)
{
$table->string("\x74\x6f\x6b\x65\x6e", 64)->default("")->unique("\x49\x44\x45\x58\x5f\x74\x6f\x6b\x65\x6e");
$table->string("\x75\x73\x65\x72\x6e\x61\x6d\x65", 100)->nullable()->default("")->index("\x49\x44\x45\x58\x5f\x75\x73\x65\x72\x6e\x61\x6d\x65");
$table->string("\x70\x6c\x61\x74\x66\x6f\x72\x6d", 50)->nullable()->default("");
$table->bigInteger("\x75\x70\x64\x61\x74\x65")->nullable()->default(0);
});
}

/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
public function down()
{
Schema::drop("\x75\x6d\x65\x6e\x67");
}
}
