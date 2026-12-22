<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTagToCalendarEventsTable extends Migration
{
public function up()
{
Schema::table("\x63\x61\x6c\x65\x6e\x64\x61\x72\x5f\x65\x76\x65\x6e\x74\x73", function (Blueprint $table) {
$table->text("\x74\x61\x67")->nullable()->after("\x64\x65\x6c\x65\x74\x65\x64\x61\x74\x65")->comment("\xe4\xba\x8b\xe4\xbb\xb6\xe6\xa0\x87\xe7\xad\xbe");
});
}

public function down()
{
Schema::table("\x63\x61\x6c\x65\x6e\x64\x61\x72\x5f\x65\x76\x65\x6e\x74\x73", function (Blueprint $table) {
$table->dropColumn("\x74\x61\x67");
});
}
}
