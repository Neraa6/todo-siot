<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Tambahkan kolom jika belum ada
            if (!Schema::hasColumn('tasks', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
            if (!Schema::hasColumn('tasks', 'board_id')) {
                $table->foreignId('board_id')->nullable()->constrained('boards')->onDelete('cascade')->after('id');
            }
            if (!Schema::hasColumn('tasks', 'status')) {
                $table->enum('status', ['todo', 'in-progress', 'done'])->default('todo')->after('description');
            }
            if (!Schema::hasColumn('tasks', 'deadline')) {
                $table->date('deadline')->nullable()->after('status');
            }
            if (!Schema::hasColumn('tasks', 'assigned_to')) {
                $table->string('assigned_to')->nullable()->after('deadline');
            }
            // Hapus kolom is_completed jika masih ada (kita pakai status sekarang)
            if (Schema::hasColumn('tasks', 'is_completed')) {
                $table->dropColumn('is_completed');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['description', 'board_id', 'status', 'deadline', 'assigned_to']);
        });
    }
};