<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePreReportContentTable extends Migration
{
/**
	 * Run the migrations.
	 *
	 * @return void
	 */
public function up()
{
Schema::create("\x72\x65\x70\x6f\x72\x74\x5f\x63\x6f\x6e\x74\x65\x6e\x74", function(Blueprint $table)
{
$table->increments("\x69\x64");
$table->integer("\x72\x69\x64")->nullable()->default(0)->unique("\x49\x44\x45\x58\x5f\x72\x69\x64")->comment("\xe6\xb1\x87\xe6\x8a\xa5\x49\x44");
$table->text("\x63\x6f\x6e\x74\x65\x6e\x74")->nullable()->comment("\xe5\x86\x85\xe5\xae\xb9");
});
}

/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
public function down()
{
Schema::drop("\x72\x65\x70\x6f\x72\x74\x5f\x63\x6f\x6e\x74\x65\x6e\x74");
}
}
