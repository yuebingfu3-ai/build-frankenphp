<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPreDocsSectionTable extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::table("\x64\x6f\x63\x73\x5f\x73\x65\x63\x74\x69\x6f\x6e", function (Blueprint $table) {
$table->string("\x6c\x6f\x63\x6b\x6e\x61\x6d\x65", 100)->after("\x74\x79\x70\x65")->nullable()->default("")->comment("\xe9\x94\x81\xe5\xae\x9a\xe4\xbc\x9a\xe5\x91\x98");
$table->bigInteger("\x6c\x6f\x63\x6b\x64\x61\x74\x65")->after("\x6c\x6f\x63\x6b\x6e\x61\x6d\x65")->nullable()->default(0)->comment("\xe9\x94\x81\xe5\xae\x9a\xe6\x97\xb6\xe9\x97\xb4");
});
}

/**
     * Reverse the migrations.
     *
     * @return void
     */
public function down()
{
Schema::table("\x64\x6f\x63\x73\x5f\x73\x65\x63\x74\x69\x6f\x6e", function (Blueprint $table) {
$table->dropColumn("\x6c\x6f\x63\x6b\x6e\x61\x6d\x65");
$table->dropColumn("\x6c\x6f\x63\x6b\x64\x61\x74\x65");
});
}
}
