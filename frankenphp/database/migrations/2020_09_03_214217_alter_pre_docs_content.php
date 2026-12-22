<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPreDocsContent extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::table("\x64\x6f\x63\x73\x5f\x63\x6f\x6e\x74\x65\x6e\x74", function (Blueprint $table) {
$table->text("\x74\x65\x78\x74")->after("\x63\x6f\x6e\x74\x65\x6e\x74")->nullable()->comment("\xe5\x86\x85\xe5\xae\xb9\xef\xbc\x88\xe4\xb8\xbb\xe8\xa6\x81\xe7\x94\xa8\xe4\xba\x8e\xe6\x96\x87\xe6\xa1\xa3\xe7\xb1\xbb\xe5\x9e\x8b\xe6\x90\x9c\xe7\xb4\xa2\xef\xbc\x89");
});
}

/**
     * Reverse the migrations.
     *
     * @return void
     */
public function down()
{
Schema::table("\x64\x6f\x63\x73\x5f\x63\x6f\x6e\x74\x65\x6e\x74", function (Blueprint $table) {
$table->dropColumn("\x74\x65\x78\x74");
});
}
}
