---
name: spec-driven-development
description: "Usa este skills cuando el usuario quiera diseñar o planificar una nueva funcionalidad en el proyecto, este skill funciona como unica fuente de la verdad, en este skill esta todas las especificaciones de la API REST"
license: MIT
metadata:
    - author: "Alejandro Cabeza"
---

## SECCIÓN 1: Visión General (Elevator Pitch)
Este proyecto es un **Marketplace de Oportunidades y Generador de MVPs** llamado **GAPO** esta diseñado para emprendedores. La herramienta actúa como un radar global que escanea redes sociales (Reddit, TikTok, Twitter, etc.) para identificar frustraciones reales de los usuarios. Se diferencia por su modelo de "descubrimiento público y reserva exclusiva", permitiendo a los usuarios privatizar dolencias y obtener un plan de ejecución técnico generado por IA.

---

## SECCIÓN 2: Perfiles de Usuario
* **Visitante/Explorador**: Puede ver el feed global de dolencias con detalles limitados y **Visualización obligatoria de anuncios (Ads)** a los lados de la pagina, en el footer y en el header.
* **Usuario Suscriptor (Emprendedor)**: Accede a puntuaciones de viabilidad, genera roadmaps de MVP y posee la capacidad de **Reservar** una dolencia para eliminarla del pool público y una experiencia de naveganción 100% libre de publicidad.
* **Administrador (Staff)**: Supervisa scrapers vía Laravel Horizon, gestiona límites de tokens y monitorea suscripciones.

---

## SECCIÓN 3: Arquitectura y Stack Tecnológico
* **Lenguaje**: PHP 8.4.
* **Framework**: Laravel 11.
* **Frontend**: TALL Stack (Livewire 3, Alpine.js, Tailwind CSS).
* **Base de Datos**: PostgreSQL (Persistencia relacional) y Redis (Colas/Caché).
* **Tiempo Real**: Laravel Reverb para notificaciones WebSockets.
* **Infraestructura de Extracción**: Uso de **Residential Proxies** o **Browserless.io** para rotar IPs y evadir huellas digitales.
* **Publicidad (Ads):** Integración con **Google AdSense** o **Carbon Ads** mediante componentes de livewire.
* **Gestion de Scripts:** Uso de **Laravel Pennant** o condicionales de blade para la carga diferida (Lazy Loading) de scripts de anuncios, evitando penalizaciones en el SEO/Performance para usuarios de pago.

---

## SECCIÓN 4: Ingeniería de Datos (El Motor de Ingesta)
1.  **Estrategia de Scraping**: Ejecución semanal por plataforma utilizando APIs públicas o técnicas de web scraping asíncronas.
2.  **Normalización de Datos**: 
    * Limpieza de texto: eliminación de emojis innecesarios, espacios extra y conversión a minúsculas.
    * **Deduplicación**: Generación de un **Hash Único (SHA-256)** del texto. Si el hash ya existe, se descarta la ingesta.
3.  **Resiliencia (Circuit Breaker)**: Si una fuente devuelve error **429 (Too Many Requests)** tres veces seguidas, el scraper se pausa automáticamente por 6 horas.
4.  **Flujo de Ingesta**: Endpoint interno `POST /api/pain-points` -> Validación de Hash -> Persistencia en `pain_points` con `user_id = null`.

---

## SECCIÓN 5: El Cerebro (Modelos de IA)
1.  **Modelos**: Integración con **DeepSeek** mediante **Function Calling** para asegurar respuestas JSON válidas.
2.  **Calificación de Viabilidad**: Uso de la fórmula:
    $$V = (F * 0.5) + (D * 0.3) + (S * 0.2)$$
    Donde `F` es frecuencia, `D` es dificultad percibida y `S` es sentimiento.
3.  **Estructura del Plan MVP**: Al reservar una dolencia, el Job `GenerateMVPForPainPoint` debe generar un plan con:
    * **Visión General**: Elevator pitch y valor diferencial.
    * **Funcionalidades**: Listado de "Superpoderes" clave.
    * **Flujos**: Mapa de rutas y comportamiento dinámico.
    * **Arquitectura**: Stack recomendado, árbol de carpetas y **Diagrama de Arquitectura (formato Mermaid.js)**.

---

## SECCIÓN 6: Flujos de Negocio y Seguridad
1.  **Reserva Exclusiva**: 
    * Uso de transacción DB con `lockForUpdate()` para evitar que dos usuarios reserven la misma dolencia simultáneamente.
    * Cambio de estado a `is_reserved = true` y asignación de `authUserId`.
2.  **Gestión de Pagos**: 
    * Suscripciones vía PayPal y Cryptomus con validación estricta de firmas en Webhooks.
    * Notificaciones de bienvenida y alertas de expiración vía Resend.
3.  **Liberación Automática**: 
    * Periodo de gracia de **3 días** tras pago fallido.
    * Al 4º día, la dolencia vuelve al pool público (`user_id = null`, `is_reserved = false`) y se aplica `SoftDelete` al plan MVP vinculado.

---

## SECCIÓN 7: Reglas del Juego (Límites y Restricciones)
* **Visibilidad**: El feed público aplica un Global Scope `whereNull('user_id')`.
* **Límites de Reserva**: Máximo de **3 Reservas Activas** por usuario simultáneamente.
* **Cuota de IA**: Máximo de **5 planes MVP** detallados por mes por usuario.
* **Emails**: Envío semanal de las 5 dolencias más prometedoras para incentivar la interacción de suscriptores.

---

## SECCIÓN 8: Reglas de Monetización y Limites.
1. **Modelo de Anuncios:**
	- Usuarios gratuitos visualiza banners de anuncios publicitarios a los costados de la web, en el footer y en el header del feed.
	- Los anuncios se inyectan dinamicamente mediante componentes Blade/Livewire solso si el usuario no tiene una suscripción activa.
2. **Limites de Producto:**
	- **Reservas:** Maximo de 3 reservas activas por suscriptor.
	- **IA:** Limite de 5 planes de MVP detallados generados por mes.
3. **Control de Ad-Blockers:** Notificación al  usuario visitante solicitando desactivar bloqueadores para acceder al contenido gratuito.

---

## SECCIÓN 9: ERD
```mermaid
erDiagram
    %% --- TABLAS CORE DE LARAVEL ---
    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        boolean is_subscribed
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    SESSIONS {
        string id PK
        bigint user_id FK
        string ip_address
        text user_agent
        text payload
        integer last_activity
    }

    FAILED_JOBS {
        bigint id PK
        string uuid UK
        text connection
        text queue
        longText payload
        longText exception
        timestamp failed_at
    }

    %% --- TABLAS DE NEGOCIO (EL RADAR) ---
    PAIN_POINTS {
        bigint id PK
        string content_hash UK
        text raw_text
        string source
        decimal score_v
        boolean is_reserved
        bigint user_id FK
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    MVP_PLANS {
        bigint id PK
        bigint pain_point_id FK
        bigint user_id FK
        jsonb plan_content
        string status
        timestamp created_at
        timestamp updated_at
    }

    %% --- MONETIZACIÓN Y PLANES ---
    PLANS {
        bigint id PK
        string name
        string stripe_id UK
        integer credit_limit
        decimal price
        boolean is_active
    }

    SUBSCRIPTIONS {
        bigint id PK
        bigint user_id FK
        bigint plan_id FK
        string stripe_subscription_id
        string status
        timestamp expires_at
        timestamp created_at
        timestamp updated_at
    }

    %% --- CONTROL, IA Y SCRAPING ---
    AI_USAGE_LOGS {
        bigint id PK
        bigint user_id FK
        string action_type
        integer credits_consumed
        timestamp created_at
    }

    SOURCES_CONFIG {
        bigint id PK
        string platform_name
        json search_queries
        boolean is_enabled
    }

    SCRAPING_HEALTH {
        bigint id PK
        string source UK
        integer failure_count
        timestamp is_paused_until
        timestamp updated_at
    }

    %% --- FEEDBACK Y VALIDACIÓN ---
    FEEDBACK_LOGS {
        bigint id PK
        bigint user_id FK
        bigint pain_point_id FK
        integer rating
        text comment
        timestamp created_at
    }

    %% --- RELACIONES ---
    USERS ||--o{ SESSIONS : "has"
    USERS ||--o{ PAIN_POINTS : "reserves"
    USERS ||--o{ MVP_PLANS : "owns"
    USERS ||--o{ SUBSCRIPTIONS : "pays"
    USERS ||--o{ AI_USAGE_LOGS : "consumes"
    USERS ||--o{ FEEDBACK_LOGS : "provides"
    
    PLANS ||--o{ SUBSCRIPTIONS : "defines"
    
    PAIN_POINTS ||--o| MVP_PLANS : "generates"
    PAIN_POINTS ||--o{ FEEDBACK_LOGS : "rated_on"

    SOURCES_CONFIG ||--o| SCRAPING_HEALTH : "monitors"
```

---
## SECCIÓN 10: Estructura de Módulos del Frontend (TALL Stack)

El frontend se dividirá en módulos reactivos organizados por su responsabilidad dentro de la plataforma **GAPO**.

* Módulo de Navegación y Layout (Main Layout)
    * **Navbar Principal**: Gestión de estados de autenticación y navegación dinámica.
    * **Contenedor de Ads (Wrapper)**: 
        * Uso de **Laravel Pennant** para verificar el feature flag `is-subscriber`.
        * Si es `false`, se inyectan componentes de Livewire que cargan scripts de **Google AdSense/Carbon Ads**.
    * **Sidebar de Filtros**: Alpine.js para colapsar/expandir menús de filtrado por plataforma (Reddit, Twitter, etc.).

* Módulo de Exploración (Feed Engine)
    * **Livewire `PainPointFeed`**: 
        * Carga asíncrona de dolencias con **Infinite Scroll**.
        * **Global Scope**: Filtrado automático de `user_id = null` para visitantes.
        * Componente de búsqueda en tiempo real (Real-time Search).
    * **Livewire `PainPointCard`**: 
        * Representación visual de la dolencia (texto normalizado, fuente y score $V$).
        * Botón dinámico de **Reserva**: Dispara el bloqueo `lockForUpdate()` en el backend.

* 10.3. Módulo de Suscriptor (Dashboard de Emprendedor)
    * **Panel de Reservas**: Listado de hasta **3 dolencias activas**.
    * **Visor de MVP (Livewire `MVPViewer`)**: 
        * Renderización del contenido JSON generado por la IA.
        * Integración de **Mermaid.js** para dibujar el diagrama de arquitectura en el cliente.
    * **Contador de Cuota**: Barra de progreso visual para el límite mensual de 5 planes de IA.

* 10.4. Módulo de Checkout y Pagos
    * **Componente de Precios**: Selección de planes vinculados a Stripe/PayPal.
    * **Listener de Webhooks**: Notificaciones tipo "Toast" (Alpine.js) cuando el pago es validado.

* 10.5. Módulo de Administración (Staff)
    * **Monitor de Salud (Health Dashboard)**: 
        * Visualización de `SCRAPING_HEALTH` (circuit breakers activos).
        * Acceso rápido a **Laravel Horizon** para monitorear las colas de ingesta.
---
