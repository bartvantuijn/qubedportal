<x-mail::message>
# {{ __('Herinnering: abonnementen verlengen') }}

{{ __('De volgende jaarlijkse abonnementen moeten volgende week opnieuw gefactureerd worden:') }}

<x-mail::table>
| {{ __('Klant') }} | {{ __('Product') }} | {{ __('Prijs') }} | {{ __('Verlengdatum') }} |
| :--- | :--- | ---: | :--- |
@foreach ($subscriptions as $subscription)
| {{ $subscription->client->name }} | {{ $subscription->product->name }} | € {{ number_format((float) $subscription->price, 2, ',', '.') }} | {{ $subscription->start?->format('d-m') }} |
@endforeach
</x-mail::table>

{{ __('Maak de volgende factuur vóór de verlengdatum aan.') }}

{{ config('app.name') }}
</x-mail::message>
