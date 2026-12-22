<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPreReportCcuser extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::table("\x72\x65\x70\x6f\x72\x74\x5f\x63\x63\x75\x73\x65\x72", function (Blueprint $table) {
$table->bigInteger("\x69\x6e\x64\x61\x74\x65")->after("\x63\x63")->nullable()->default(0)->comment("\xe5\x8f\x91\xe9\x80\x81\xe6\x97\xb6\xe9\x97\xb4");
});
}

/**
     * Reverse the migrations.
     *
     * @return void
     */
public function down()
{
Schema::table("\x72\x65\x70\x6f\x72\x74\x5f\x63\x63\x75\x73\x65\x72", function (Blueprint $table) {
$table->dropColumn("\x69\x6e\x64\x61\x74\x65");
});
}
}
