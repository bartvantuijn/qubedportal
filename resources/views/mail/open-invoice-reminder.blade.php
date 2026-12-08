<x-mail::message>
# {{ __('Herinnering: openstaande facturen') }}

{{ __('De volgende facturen staan nog als verzonden en onbetaald in Portal:') }}

<x-mail::table>
| {{ __('Factuurnummer') }} | {{ __('Klant') }} | {{ __('Vervaldatum') }} | {{ __('Totaal') }} |
| :--- | :--- | :--- | ---: |
@foreach ($invoices as $invoice)
| {{ $invoice->invoice_number }} | {{ $invoice->client->name }} | {{ $invoice->due_date?->format('d-m-Y') }} | € {{ number_format((float) $invoice->total, 2, ',', '.') }} |
@endforeach
</x-mail::table>

{{ __('Werk een factuur bij zodra de betaling is ontvangen.') }}

{{ config('app.name') }}
</x-mail::message>
