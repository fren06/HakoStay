<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_trail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('action', 100);
            $table->string('table_affected', 50);
            $table->integer('record_id');
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->dateTime('timestamp');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_trail');
    }
};
