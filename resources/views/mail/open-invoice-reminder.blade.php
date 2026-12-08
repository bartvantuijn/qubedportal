<x-mail::message>
# {{ __('Open invoices') }}

{{ __('The following invoices are still marked as sent and unpaid:') }}

<x-mail::table>
| {{ __('Invoice') }} | {{ __('Client') }} | {{ __('Due date') }} | {{ __('Total') }} |
| :--- | :--- | :--- | ---: |
@foreach ($invoices as $invoice)
| {{ $invoice->invoice_number }} | {{ $invoice->client->name }} | {{ $invoice->due_date?->format('d-m-Y') }} | € {{ number_format((float) $invoice->total, 2, ',', '.') }} |
@endforeach
</x-mail::table>

{{ __('Please update an invoice once payment has been received.') }}

{{ config('app.name') }}
</x-mail::message>
