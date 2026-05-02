<?php

namespace Database\Seeders;

use App\Models\AiUsageLog;
use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\Plan;
use App\Models\ScrapingHealth;
use App\Models\SourceConfig;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear Planes
        $freePlan = Plan::factory()->free()->create(['name' => 'Free', 'price' => 0]);
        $proPlan = Plan::factory()->pro()->create(['name' => 'Pro', 'price' => 49.99]);
        $businessPlan = Plan::factory()->business()->create(['name' => 'Business', 'price' => 100]);

        // 2. Crear Usuarios de prueba
        
        // Staff/Admin (ID 1)
        $admin = User::factory()->create([
            'name' => 'Gapo Staff',
            'email' => 'admin@gapo.com',
            'password' => Hash::make('password'),
            'is_subscribed' => false,
        ]);

        // Usuario Pro con reservas y planes
        $proUser = User::factory()->create([
            'name' => 'Emprendedor Pro',
            'email' => 'pro@example.com',
            'password' => Hash::make('password'),
            'is_subscribed' => true,
        ]);

        Subscription::factory()->active()->create([
            'user_id' => $proUser->id,
            'plan_id' => $proPlan->id,
        ]);

        // Usuario Gratuito
        $freeUser = User::factory()->create([
            'name' => 'Visitante Free',
            'email' => 'free@example.com',
            'password' => Hash::make('password'),
            'is_subscribed' => false,
        ]);

        // 3. Crear Dolencias (Pain Points)
        
        // Disponibles (Feed Público)
        PainPoint::factory()->count(15)->create();
        
        // Dolencias Top (Alta Viabilidad)
        PainPoint::factory()->count(5)->create([
            'score_v' => 9.5,
            'raw_text' => 'No hay una herramienta que automatice el envío de facturas a clientes de Latam con retenciones locales.',
            'source' => 'twitter',
        ]);
        
        PainPoint::factory()->count(3)->create([
            'score_v' => 8.8,
            'raw_text' => 'Me frustra tener que usar 3 apps diferentes para gestionar mi inventario de Shopify y mis ventas físicas.',
            'source' => 'reddit',
        ]);

        // Dolencias Reservadas por el Pro User
        $reserved1 = PainPoint::factory()->reserved($proUser)->create([
            'raw_text' => 'Plataforma para conectar micro-influencers de nicho con agencias de marketing locales sin intermediarios costosos.',
            'source' => 'reddit',
            'score_v' => 7.5,
        ]);

        $reserved2 = PainPoint::factory()->reserved($proUser)->create([
            'raw_text' => 'Extensión de navegador que resume hilos de Reddit y extrae puntos de dolor automáticamente usando IA.',
            'source' => 'reddit',
            'score_v' => 9.2,
        ]);

        // 4. Crear Planes MVP para las reservas
        MvpPlan::factory()->completed()->create([
            'pain_point_id' => $reserved1->id,
            'user_id' => $proUser->id,
            'plan_content' => [
                'vision' => [
                    'overview' => 'MicroConnect - El Uber de los Micro-Influencers',
                    'differential_value' => 'Eliminamos el 20% de comisión de las agencias tradicionales mediante un marketplace directo.',
                ],
                'functionalities' => [
                    ['name' => 'Marketplace Bidireccional', 'description' => 'Las marcas publican campañas y los influencers aplican.', 'priority' => 'high'],
                    ['name' => 'Escrow de Pagos', 'description' => 'El pago se libera solo cuando el influencer publica el contenido.', 'priority' => 'high'],
                    ['name' => 'Dashboard de Métricas', 'description' => 'Analítica real de alcance y engagement.', 'priority' => 'medium'],
                ],
                'flows' => [
                    'user_journey' => 'Registro -> Vinculación social -> Búsqueda de campañas -> Aplicación -> Ejecución -> Cobro.',
                    'key_screens' => ['Landing', 'Explorador de Campañas', 'Panel de Influencer', 'Admin de Marcas'],
                ],
                'architecture' => [
                    'recommended_stack' => [
                        'frontend' => 'Livewire + Tailwind',
                        'backend' => 'Laravel 11',
                        'database' => 'PostgreSQL',
                        'cache' => 'Redis',
                    ],
                    'folder_structure' => "app/\n  Http/\n    Livewire/\n  Models/\nresources/\n  views/\n    livewire/",
                    'mermaid_diagram' => 'graph TD; A[Influencer] -->|Aplica| B(Campañas); C[Marca] -->|Publica| B; B -->|Pagos| D{Escrow};',
                ],
            ],
        ]);

        MvpPlan::factory()->generating()->create([
            'pain_point_id' => $reserved2->id,
            'user_id' => $proUser->id,
        ]);

        // 5. Configuración de Fuentes y Salud (Monitor Admin)
        $sources = ['reddit', 'twitter', 'tiktok', 'instagram', 'hackernews'];
        foreach ($sources as $source) {
            SourceConfig::factory()->create([
                'platform_name' => $source,
                'search_queries' => ['frustrated with', 'i hate it when', 'why is there no app for'],
            ]);

            ScrapingHealth::create([
                'source' => $source,
                'failure_count' => $source === 'instagram' ? 3 : 0,
                'is_paused_until' => $source === 'instagram' ? now()->addHours(6) : null,
                'last_success_at' => now()->subMinutes(rand(10, 120)),
            ]);
        }

        // 6. Logs de Uso de IA
        AiUsageLog::factory()->count(20)->create([
            'user_id' => $proUser->id,
            'created_at' => now()->subDays(rand(0, 15)),
        ]);

        // 7. Suscripciones adicionales para el gráfico del admin
        Subscription::factory()->count(10)->create([
            'plan_id' => $proPlan->id,
            'status' => 'active',
        ]);
        
        Subscription::factory()->count(3)->create([
            'plan_id' => $businessPlan->id,
            'status' => 'active',
        ]);
        
        Subscription::factory()->count(2)->create([
            'status' => 'past_due',
            'expires_at' => now()->subDays(4),
        ]);
    }
}
