<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms');
            $table->foreignId('reported_by')->constrained('users');
            $table->text('issue_description');
            $table->enum('status', ['pending', 'in_progress', 'resolved'])->default('pending');
            $table->dateTime('reported_at');
            $table->dateTime('resolved_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_issues');
    }
};
