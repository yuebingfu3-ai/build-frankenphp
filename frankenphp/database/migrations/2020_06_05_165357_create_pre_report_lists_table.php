<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreReportListsTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x72\x65\x70\x6f\x72\x74\x5f\x6c\x69\x73\x74\x73", function(Blueprint $table)
{
$table->increments("\x69\x64");
$table->string("\x75\x73\x65\x72\x6e\x61\x6d\x65", 100)->nullable()->default("");
$table->string("\x74\x69\x74\x6c\x65", 100)->nullable()->default("");
$table->string("\x74\x79\x70\x65", 100)->nullable()->default("");
$table->string("\x73\x74\x61\x74\x75\x73", 100)->nullable()->default("");
$table->text("\x63\x63\x75\x73\x65\x72")->nullable()->comment("\xe6\x8a\x84\xe9\x80\x81\xe4\xba\xba");
$table->string("\x64\x61\x74\x65", 20)->nullable()->default("")->comment("\xe6\x97\xa5\xe6\x9c\x9f");
$table->bigInteger("\x69\x6e\x64\x61\x74\x65")->nullable()->default(0);
$table->unique(["\x75\x73\x65\x72\x6e\x61\x6d\x65","\x74\x79\x70\x65","\x64\x61\x74\x65"], "\x49\x44\x45\x58\x5f\x75\x73\x65\x72\x6e\x61\x6d\x65\x5f\x74\x79\x70\x65\x5f\x64\x61\x74\x65");
});
}

/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
public function down()
{
Schema::drop("\x72\x65\x70\x6f\x72\x74\x5f\x6c\x69\x73\x74\x73");
}
}
