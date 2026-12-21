<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table): void {
            $table->string('attachment_path')->nullable();
            $table->string('attachment_original_name')->nullable();
            $table->unsignedBigInteger('status_changed_by')->nullable();
            $table->timestamp('status_changed_at')->nullable();
        });

        Schema::table('announcements', function (Blueprint $table): void {
            $table->string('category', 60)->default('General');
            $table->boolean('is_pinned')->default(false);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table): void {
            $table->dropColumn([
                'attachment_path',
                'attachment_original_name',
                'status_changed_by',
                'status_changed_at',
            ]);
        });

        Schema::table('announcements', function (Blueprint $table): void {
            $table->dropColumn(['category', 'is_pinned', 'starts_at', 'ends_at']);
        });
    }
};
