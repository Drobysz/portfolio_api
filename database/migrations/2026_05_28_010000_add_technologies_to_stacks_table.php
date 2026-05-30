<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stacks', function (Blueprint $table): void {
            $table->text('technologies')->nullable()->after('slug');
        });
    }

    public function down(): void
    {
        Schema::table('stacks', function (Blueprint $table): void {
            $table->dropColumn('technologies');
        });
    }
};
