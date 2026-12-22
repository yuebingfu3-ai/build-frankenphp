<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPreDocsBookTable2 extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::table("\x64\x6f\x63\x73\x5f\x62\x6f\x6f\x6b", function (Blueprint $table) {
$table->string("\x72\x6f\x6c\x65\x5f\x6c\x6f\x6f\x6b", 20)->after("\x72\x6f\x6c\x65\x5f\x65\x64\x69\x74")->nullable()->default("\x65\x64\x69\x74")->index("\x49\x44\x45\x58\x5f\x72\x6f\x6c\x65\x5f\x6c\x6f\x6f\x6b");
});
}

/**
     * Reverse the migrations.
     *
     * @return void
     */
public function down()
{
Schema::table("\x64\x6f\x63\x73\x5f\x62\x6f\x6f\x6b", function (Blueprint $table) {
$table->dropColumn("\x72\x6f\x6c\x65\x5f\x6c\x6f\x6f\x6b");
});
}
}
