<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tablas de negocio: pain_points, mvp_plans, plans, subscriptions
     */
    public function up(): void
    {
        // Pain Points - Las dolencias capturadas del scraping
        Schema::create('pain_points', function (Blueprint $table) {
            $table->id();
            $table->string('content_hash', 64)->unique();
            $table->text('raw_text');
            $table->string('source'); // reddit, twitter, tiktok, etc.
            $table->decimal('score_v', 5, 2)->nullable(); // Viabilidad calculada
            $table->boolean('is_reserved')->default(false);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index('source');
            $table->index('is_reserved');
            $table->index('score_v');
        });

        // MVP Plans - Planes generados por IA
        Schema::create('mvp_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pain_point_id')->constrained('pain_points')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->json('plan_content'); // JSON con visión, funcionalidades, flujos, arquitectura
            $table->string('status')->default('pending'); // pending, generating, completed, failed
            $table->timestamps();

            $table->index('status');
        });

        // Plans - Planes de suscripción disponibles
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('stripe_id')->unique()->nullable();
            $table->string('paypal_id')->nullable();
            $table->integer('credit_limit'); // Cantidad de planes MVP permitidos
            $table->integer('reservation_limit')->default(3); // Máximo reservas activas
            $table->decimal('price', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Subscriptions - Suscripciones activas de usuarios
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained('plans')->restrictOnDelete();
            $table->string('stripe_subscription_id')->unique()->nullable();
            $table->string('paypal_subscription_id')->unique()->nullable();
            $table->string('status')->default('pending'); // pending, active, past_due, cancelled
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('mvp_plans');
        Schema::dropIfExists('pain_points');
    }
};
