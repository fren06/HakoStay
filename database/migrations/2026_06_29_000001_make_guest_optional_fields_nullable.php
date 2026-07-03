<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->string('ic_number', 20)->nullable()->change();
            $table->string('address', 255)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('guests', function (Blueprint $table) {
            $table->string('ic_number', 20)->nullable(false)->change();
            $table->string('address', 255)->nullable(false)->change();
        });
    }
};
