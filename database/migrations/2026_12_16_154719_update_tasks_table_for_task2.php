
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('completed_at')->nullable();
            $table->softDeletes();
        });

        DB::table('tasks')->update([
            'created_by' => DB::raw('user_id'),
        ]);

        Schema::table('tasks', function (Blueprint $table) {
            $table->enum('priority', [
                'urgent', 'high', 'medium', 'low'
            ])->default('medium')->change();

            $table->enum('status', [
                'cancelled', 'completed', 'in_progress', 'pending'
            ])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['assigned_to']);
            $table->dropColumn([
                'created_by',
                'assigned_to',
                'completed_at',
                'deleted_at',
            ]);
        });
    }
};
