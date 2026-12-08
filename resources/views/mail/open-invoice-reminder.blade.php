<p>{{ __('The following invoices are still marked as sent and unpaid:') }}</p>

<ul>
    @foreach ($invoices as $invoice)
        <li>
            {{ $invoice->invoice_number }} — {{ $invoice->client->name }} —
            {{ $invoice->due_date?->format('d-m-Y') }} —
            € {{ number_format((float) $invoice->total, 2, ',', '.') }}
        </li>
    @endforeach
</ul>
