<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChatFilesTable extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::create("\x63\x68\x61\x74\x5f\x66\x69\x6c\x65\x73", function (Blueprint $table) {
$table->increments("\x69\x64");
$table->integer("\x64\x69\x64")->nullable()->default(0)->comment("\xe5\xaf\xb9\xe8\xaf\x9d\x49\x44");
$table->string("\x67\x72\x6f\x75\x70", 100)->nullable()->default("")->comment("\xe7\xbe\xa4\xe7\xbb\x84");
$table->string("\x6e\x61\x6d\x65", 100)->nullable()->default("")->comment("\xe6\x96\x87\xe4\xbb\xb6\xe5\x90\x8d\xe7\xa7\xb0");
$table->integer("\x73\x69\x7a\x65")->nullable()->default(0)->comment("\xe6\x96\x87\xe4\xbb\xb6\xe5\xa4\xa7\xe5\xb0\x8f\x28\x42\x29");
$table->string("\x65\x78\x74", 20)->nullable()->default("")->comment("\xe6\x96\x87\xe4\xbb\xb6\xe6\xa0\xbc\xe5\xbc\x8f");
$table->string("\x70\x61\x74\x68")->nullable()->default("")->comment("\xe6\x96\x87\xe4\xbb\xb6\xe5\x9c\xb0\xe5\x9d\x80");
$table->string("\x74\x68\x75\x6d\x62")->nullable()->default("")->comment("\xe7\xbc\xa9\xe7\x95\xa5\xe5\x9b\xbe");
$table->string("\x75\x73\x65\x72\x6e\x61\x6d\x65")->nullable()->default("")->comment("\xe4\xb8\x8a\xe4\xbc\xa0\xe7\x94\xa8\xe6\x88\xb7");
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
Schema::dropIfExists("\x63\x68\x61\x74\x5f\x66\x69\x6c\x65\x73");
}
}
