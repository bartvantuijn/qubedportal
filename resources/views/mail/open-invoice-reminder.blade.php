<x-mail::message>
# {{ __('Herinnering: openstaande facturen') }}

{{ __('Hallo,') }}

{{ __('De volgende facturen staan nog als verzonden en onbetaald in Portal:') }}

@foreach ($invoices as $invoice)
<x-mail::panel>
**{{ __('Factuur :number', ['number' => $invoice->invoice_number]) }}**

{{ __('Klant') }}: {{ $invoice->client->name }}<br>
{{ __('Vervaldatum') }}: {{ $invoice->due_date?->format('d-m-Y') }}<br>
{{ __('Totaal') }}: € {{ number_format((float) $invoice->total, 2, ',', '.') }}
</x-mail::panel>
@endforeach

{{ __('Werk een factuur bij zodra de betaling is ontvangen.') }}

<x-mail::button :url="url('/invoices')">
{{ __('Bekijk facturen') }}
</x-mail::button>

{{ __('Met vriendelijke groet,') }}<br>
Qubed Group
</x-mail::message>
