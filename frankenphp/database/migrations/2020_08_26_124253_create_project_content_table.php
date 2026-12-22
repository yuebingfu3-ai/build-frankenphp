<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectContentTable extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::create("\x70\x72\x6f\x6a\x65\x63\x74\x5f\x63\x6f\x6e\x74\x65\x6e\x74", function (Blueprint $table) {
$table->increments("\x69\x64");
$table->integer("\x70\x72\x6f\x6a\x65\x63\x74\x69\x64")->nullable()->default(0)->comment("\xe9\xa1\xb9\xe7\x9b\xae\x49\x44");
$table->integer("\x74\x61\x73\x6b\x69\x64")->nullable()->default(0)->unique("\x70\x72\x6f\x6a\x65\x63\x74\x5f\x63\x6f\x6e\x74\x65\x6e\x74\x5f\x49\x44\x45\x58\x5f\x74\x61\x73\x6b\x69\x64")->comment("\xe4\xbb\xbb\xe5\x8a\xa1\x49\x44");
$table->text("\x63\x6f\x6e\x74\x65\x6e\x74")->nullable()->comment("\xe5\x86\x85\xe5\xae\xb9");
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
Schema::dropIfExists("\x70\x72\x6f\x6a\x65\x63\x74\x5f\x63\x6f\x6e\x74\x65\x6e\x74");
}
}
