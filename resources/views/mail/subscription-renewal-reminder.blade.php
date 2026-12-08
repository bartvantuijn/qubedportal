<p>{{ __('The following yearly subscriptions should be invoiced next week:') }}</p>

<ul>
    @foreach ($subscriptions as $subscription)
        <li>
            {{ $subscription->client->name }} — {{ $subscription->product->name }} —
            € {{ number_format((float) $subscription->price, 2, ',', '.') }} —
            {{ $subscription->start?->format('d-m-Y') }}
        </li>
    @endforeach
</ul>
