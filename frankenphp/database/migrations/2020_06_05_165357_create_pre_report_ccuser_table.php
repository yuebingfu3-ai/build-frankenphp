<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreReportCcuserTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x72\x65\x70\x6f\x72\x74\x5f\x63\x63\x75\x73\x65\x72", function(Blueprint $table)
{
$table->increments("\x69\x64");
$table->integer("\x72\x69\x64")->nullable()->default(0)->comment("\xe6\xb1\x87\xe6\x8a\xa5\x49\x44");
$table->string("\x75\x73\x65\x72\x6e\x61\x6d\x65", 100)->nullable()->default("");
$table->boolean("\x63\x63")->nullable()->default(0)->comment("\xe6\x98\xaf\xe5\x90\xa6\xe7\x94\x9f\xe6\x95\x88");
$table->unique(["\x72\x69\x64","\x75\x73\x65\x72\x6e\x61\x6d\x65"], "\x49\x44\x45\x58\x5f\x72\x69\x64\x5f\x75\x73\x65\x72\x6e\x61\x6d\x65");
});
}

/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
public function down()
{
Schema::drop("\x72\x65\x70\x6f\x72\x74\x5f\x63\x63\x75\x73\x65\x72");
}
}
