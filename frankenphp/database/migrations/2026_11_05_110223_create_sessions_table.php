<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSessionsTable extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::create("\x73\x65\x73\x73\x69\x6f\x6e\x73", function (Blueprint $table) {
$table->string("\x69\x64")->primary();
$table->foreignId("\x75\x73\x65\x72\x5f\x69\x64")->nullable()->index();
$table->string("\x69\x70\x5f\x61\x64\x64\x72\x65\x73\x73", 45)->nullable();
$table->text("\x75\x73\x65\x72\x5f\x61\x67\x65\x6e\x74")->nullable();
$table->text("\x70\x61\x79\x6c\x6f\x61\x64");
$table->integer("\x6c\x61\x73\x74\x5f\x61\x63\x74\x69\x76\x69\x74\x79")->index();
});
}

/**
     * Reverse the migrations.
     *
     * @return void
     */
public function down()
{
Schema::dropIfExists("\x73\x65\x73\x73\x69\x6f\x6e\x73");
}
}
