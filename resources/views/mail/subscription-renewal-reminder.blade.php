<x-mail::message>
# {{ __('Herinnering: abonnementen verlengen') }}

{{ __('Hallo,') }}

{{ __('De volgende jaarlijkse abonnementen moeten volgende week opnieuw gefactureerd worden:') }}

@foreach ($subscriptions as $subscription)
<x-mail::panel>
**{{ $subscription->product->name }}**

{{ __('Klant') }}: {{ $subscription->client->name }}<br>
{{ __('Prijs') }}: € {{ number_format((float) $subscription->price, 2, ',', '.') }}<br>
{{ __('Verlengdatum') }}: {{ $subscription->start?->format('d-m') }}
</x-mail::panel>
@endforeach

{{ __('Maak de volgende factuur vóór de verlengdatum aan.') }}

<x-mail::button :url="url('/subscriptions')">
{{ __('Bekijk abonnementen') }}
</x-mail::button>

{{ __('Met vriendelijke groet,') }}<br>
Qubed Group
</x-mail::message>
