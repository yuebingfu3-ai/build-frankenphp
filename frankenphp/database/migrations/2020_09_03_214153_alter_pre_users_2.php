<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPreUsers2 extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::table("\x75\x73\x65\x72\x73", function (Blueprint $table) {
$table->tinyInteger("\x63\x68\x61\x6e\x67\x65\x70\x61\x73\x73")->after("\x6c\x6f\x67\x69\x6e\x6e\x75\x6d")->nullable()->default(0)->comment("\xe7\x99\xbb\xe9\x99\x86\xe9\x9c\x80\xe8\xa6\x81\xe4\xbf\xae\xe6\x94\xb9\xe5\xaf\x86\xe7\xa0\x81");
});
}

/**
     * Reverse the migrations.
     *
     * @return void
     */
public function down()
{
Schema::table("\x75\x73\x65\x72\x73", function (Blueprint $table) {
$table->dropColumn("\x63\x68\x61\x6e\x67\x65\x70\x61\x73\x73");
});
}
}
