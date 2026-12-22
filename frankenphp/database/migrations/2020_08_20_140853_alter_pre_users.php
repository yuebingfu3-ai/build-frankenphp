<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPreUsers extends Migration
{
/**
     * Run the migrations.
     *
     * @return void
     */
public function up()
{
Schema::table("\x75\x73\x65\x72\x73", function (Blueprint $table) {
$table->string("\x61\x7a", 10)->after("\x74\x6f\x6b\x65\x6e")->nullable()->default("")->index("\x49\x44\x45\x58\x5f\x61\x7a")->comment("\x41\x2d\x5a");
});
 
$lists = \App\Module\Base::DBC2A(DB::table("\x75\x73\x65\x72\x73")->select(["\x69\x64","\x75\x73\x65\x72\x6e\x61\x6d\x65","\x6e\x69\x63\x6b\x6e\x61\x6d\x65"])->where("\x61\x7a", "")->get());
foreach ($lists AS $item) {
DB::table("\x75\x73\x65\x72\x73")->where("\x69\x64", $item["\x69\x64"])->update([
"\x61\x7a" => \App\Module\Base::getFirstCharter($item["\x6e\x69\x63\x6b\x6e\x61\x6d\x65"] ?: $item["\x75\x73\x65\x72\x6e\x61\x6d\x65"])
]);
}
}

/**
     * Reverse the migrations.
     *
     * @return void
     */
public function down()
{
Schema::table("\x75\x73\x65\x72\x73", function (Blueprint $table) {
$table->dropColumn("\x61\x7a");
});
}
}
