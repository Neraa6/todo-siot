<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('board_id')->nullable()->constrained('boards')->onDelete('cascade');
            $table->enum('status', ['todo', 'in-progress', 'done'])->default('todo');
            $table->date('deadline')->nullable();
            $table->string('assigned_to')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['board_id']);
            $table->dropColumn(['board_id', 'status', 'deadline', 'assigned_to']);
        });
    }
};