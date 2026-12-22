<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCacheTable extends Migration
{
public function up()
{
Schema::create("\x63\x61\x63\x68\x65", function (Blueprint $table) {
$table->string("\x6b\x65\x79")->unique();
$table->mediumText("\x76\x61\x6c\x75\x65");
$table->integer("\x65\x78\x70\x69\x72\x61\x74\x69\x6f\x6e");
});
}

public function down()
{
Schema::dropIfExists("\x63\x61\x63\x68\x65");
}
}
