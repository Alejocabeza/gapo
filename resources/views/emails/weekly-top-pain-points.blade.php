<x-mail::message>
# Las 5 Oportunidades más Prometedoras de la Semana

Hola, aquí tienes el resumen semanal de las frustraciones más intensas detectadas por nuestro radar. ¡Tu próximo MVP podría estar aquí!

<x-mail::panel>
Estas dolencias han sido seleccionadas por su alto score de viabilidad y nivel de sentimiento detectado por nuestra IA.
</x-mail::panel>

@foreach($painPoints as $painPoint)
## 💡 Oportunidad #{{ $loop->iteration }} (Score: {{ $painPoint->score_v }}/10)
"{{ Str::limit($painPoint->raw_text, 150) }}"
*Fuente: {{ ucfirst($painPoint->source) }}*

<x-mail::button :url="route('home', ['search' => $painPoint->content_hash])">
Ver detalles y Reservar
</x-mail::button>

---
@endforeach

<x-mail::button :url="route('home')" color="success">
Explorar todo el Feed
</x-mail::button>

¿Alguna de estas te inspira? Recuerda que como suscriptor Pro puedes privatizar estas dolencias antes que nadie.

¡Buen fin de semana!<br>
El equipo de {{ config('app.name') }}
</x-mail::message>
