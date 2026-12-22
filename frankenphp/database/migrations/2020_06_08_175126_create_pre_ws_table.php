<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreWsTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x77\x73", function(Blueprint $table)
{
$table->string("\x6b\x65\x79", 50)->default("")->unique("\x77\x73\x5f\x49\x44\x45\x58\x5f\x6b\x65\x79");
$table->string("\x66\x64", 50)->nullable()->default("");
$table->string("\x75\x73\x65\x72\x6e\x61\x6d\x65", 100)->nullable()->default("")->index("\x77\x73\x5f\x49\x44\x45\x58\x5f\x75\x73\x65\x72\x6e\x61\x6d\x65");
$table->string("\x63\x68\x61\x6e\x6e\x65\x6c", 50)->nullable()->default("");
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
Schema::drop("\x77\x73");
}
}
