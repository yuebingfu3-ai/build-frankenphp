<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreDocsSectionTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x64\x6f\x63\x73\x5f\x73\x65\x63\x74\x69\x6f\x6e", function(Blueprint $table)
{
$table->increments("\x69\x64");
$table->integer("\x62\x6f\x6f\x6b\x69\x64")->nullable()->default(0)->comment("\xe7\x9f\xa5\xe8\xaf\x86\xe5\xba\x93\xe6\x95\xb0\xe6\x8d\xae\x49\x44");
$table->integer("\x70\x61\x72\x65\x6e\x74\x69\x64")->nullable()->default(0)->comment("\xe4\xb8\x8a\xe7\xba\xa7\xe6\x95\xb0\xe6\x8d\xae\x49\x44");
$table->string("\x75\x73\x65\x72\x6e\x61\x6d\x65", 100)->nullable()->default("");
$table->string("\x74\x69\x74\x6c\x65", 100)->nullable()->default("");
$table->string("\x74\x79\x70\x65", 100)->nullable()->default("");
$table->integer("\x69\x6e\x6f\x72\x64\x65\x72")->nullable()->default(0)->comment("\xe6\x8e\x92\xe5\xba\x8f\x28\x44\x45\x53\x43\x29");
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
Schema::drop("\x64\x6f\x63\x73\x5f\x73\x65\x63\x74\x69\x6f\x6e");
}
}
