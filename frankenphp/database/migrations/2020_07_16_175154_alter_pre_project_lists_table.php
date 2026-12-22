<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPreProjectListsTable extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::table("\x70\x72\x6f\x6a\x65\x63\x74\x5f\x6c\x69\x73\x74\x73", function (Blueprint $table) {
$table->text("\x73\x65\x74\x74\x69\x6e\x67")->after("\x64\x65\x6c\x65\x74\x65\x64\x61\x74\x65")->nullable();
});
}

/**
     * Reverse the migrations.
     *
     * @return void
     */
public function down()
{
Schema::table("\x70\x72\x6f\x6a\x65\x63\x74\x5f\x6c\x69\x73\x74\x73", function (Blueprint $table) {
$table->dropColumn("\x73\x65\x74\x74\x69\x6e\x67");
});
}
}
