<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stacks', function (Blueprint $table): void {
            $table->dropUnique('stacks_slug_unique');
            $table->foreignId('project_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->index(['project_id', 'slug']);
        });

        if (Schema::hasTable('project_stack')) {
            DB::table('project_stack')
                ->orderBy('project_id')
                ->get(['project_id', 'stack_id'])
                ->each(function (object $pivot): void {
                    DB::table('stacks')
                        ->where('id', $pivot->stack_id)
                        ->whereNull('project_id')
                        ->update(['project_id' => $pivot->project_id]);
                });
        }
    }

    public function down(): void
    {
        Schema::table('stacks', function (Blueprint $table): void {
            $table->dropIndex(['project_id', 'slug']);
            $table->dropConstrainedForeignId('project_id');
            $table->unique('slug');
        });
    }
};
