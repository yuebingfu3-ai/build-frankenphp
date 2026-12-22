<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreDocsContentTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x64\x6f\x63\x73\x5f\x63\x6f\x6e\x74\x65\x6e\x74", function(Blueprint $table)
{
$table->increments("\x69\x64");
$table->integer("\x62\x6f\x6f\x6b\x69\x64")->nullable()->default(0)->comment("\xe7\x9f\xa5\xe8\xaf\x86\xe5\xba\x93\x49\x44");
$table->integer("\x73\x69\x64")->nullable()->default(0)->index("\x49\x44\x45\x58\x5f\x73\x69\x64")->comment("\xe7\xab\xa0\xe8\x8a\x82\x49\x44");
$table->longtext("\x63\x6f\x6e\x74\x65\x6e\x74")->nullable()->comment("\xe5\x86\x85\xe5\xae\xb9");
$table->string("\x75\x73\x65\x72\x6e\x61\x6d\x65", 100)->nullable()->default("");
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
Schema::drop("\x64\x6f\x63\x73\x5f\x63\x6f\x6e\x74\x65\x6e\x74");
}
}
