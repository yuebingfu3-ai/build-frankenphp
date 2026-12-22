<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreDocsBookTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x64\x6f\x63\x73\x5f\x62\x6f\x6f\x6b", function(Blueprint $table)
{
$table->increments("\x69\x64");
$table->string("\x75\x73\x65\x72\x6e\x61\x6d\x65", 100)->nullable()->default("");
$table->string("\x74\x69\x74\x6c\x65", 100)->nullable()->default("");
$table->bigInteger("\x69\x6e\x64\x61\x74\x65")->nullable()->default(0);
});
}

/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
public function down()
{
Schema::drop("\x64\x6f\x63\x73\x5f\x62\x6f\x6f\x6b");
}
}
