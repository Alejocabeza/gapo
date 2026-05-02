<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tablas de control: ai_usage_logs, sources_config, scraping_health, feedback_logs
     */
    public function up(): void
    {
        // AI Usage Logs - Control de consumo de IA
        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('action_type'); // mvp_generation, viability_score, etc.
            $table->integer('credits_consumed')->default(1);
            $table->string('model_used')->nullable(); // deepseek, gpt, etc.
            $table->timestamps();

            $table->index('action_type');
            $table->index('user_id');
        });

        // Sources Config - Configuración de fuentes de scraping
        Schema::create('sources_config', function (Blueprint $table) {
            $table->id();
            $table->string('platform_name'); // reddit, twitter, tiktok, etc.
            $table->json('search_queries'); // Array de queries de búsqueda
            $table->boolean('is_enabled')->default(true);
            $table->integer('priority')->default(1); // Prioridad de scraping
            $table->timestamps();

            $table->unique('platform_name');
        });

        // Scraping Health - Health check y circuit breaker
        Schema::create('scraping_healths', function (Blueprint $table) {
            $table->id();
            $table->string('source')->unique();
            $table->integer('failure_count')->default(0);
            $table->timestamp('is_paused_until')->nullable();
            $table->timestamp('last_success_at')->nullable();
            $table->timestamp('last_failure_at')->nullable();
            $table->timestamps();

            $table->index('is_paused_until');
        });

        // Feedback Logs - Feedback de usuarios sobre dolencias
        Schema::create('feedback_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pain_point_id')->constrained('pain_points')->cascadeOnDelete();
            $table->integer('rating'); // 1-5
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index('rating');
            $table->index(['user_id', 'pain_point_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedback_logs');
        Schema::dropIfExists('scraping_healths');
        Schema::dropIfExists('sources_config');
        Schema::dropIfExists('ai_usage_logs');
    }
};
