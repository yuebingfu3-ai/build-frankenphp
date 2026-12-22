<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreProjectLabelTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x70\x72\x6f\x6a\x65\x63\x74\x5f\x6c\x61\x62\x65\x6c", function(Blueprint $table)
{
$table->increments("\x69\x64");
$table->integer("\x70\x72\x6f\x6a\x65\x63\x74\x69\x64")->nullable()->default(0)->comment("\xe9\xa1\xb9\xe7\x9b\xae\x49\x44");
$table->string("\x74\x69\x74\x6c\x65", 100)->nullable()->default("")->comment("\xe5\x88\x86\xe7\xb1\xbb\xe5\x90\x8d\xe7\xa7\xb0");
$table->integer("\x69\x6e\x6f\x72\x64\x65\x72")->nullable()->comment("\xe6\x8e\x92\xe5\xba\x8f\x28\x41\x53\x43\x29");
});
}

/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
public function down()
{
Schema::drop("\x70\x72\x6f\x6a\x65\x63\x74\x5f\x6c\x61\x62\x65\x6c");
}
}
