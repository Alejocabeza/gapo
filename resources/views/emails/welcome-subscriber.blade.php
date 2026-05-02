<x-mail::message>
# ¡Hola {{ $user->name }}!

Estamos emocionados de tenerte en la comunidad Pro de **GAPO**. Ahora tienes el poder de transformar dolencias del mercado en oportunidades reales de negocio.

Con tu nueva suscripción Pro, ya puedes:
- **Privatizar dolencias**: Reserva hasta 3 oportunidades exclusivamente para ti.
- **Generar MVPs con IA**: Obtén planes detallados, arquitecturas y roadmaps técnicos.
- **Navegación Limpia**: Disfruta de una experiencia 100% libre de publicidad.

<x-mail::button :url="route('dashboard')">
Ir a mi Dashboard
</x-mail::button>

Estamos aquí para ayudarte a construir tu próximo gran proyecto. Si tienes alguna duda, simplemente responde a este correo.

¡A por ello!<br>
El equipo de {{ config('app.name') }}
</x-mail::message>
