<x-mail::message>
# {{ __('Subscription renewals') }}

{{ __('The following yearly subscriptions should be invoiced next week:') }}

<x-mail::table>
| {{ __('Client') }} | {{ __('Product') }} | {{ __('Price') }} | {{ __('Renewal date') }} |
| :--- | :--- | ---: | :--- |
@foreach ($subscriptions as $subscription)
| {{ $subscription->client->name }} | {{ $subscription->product->name }} | € {{ number_format((float) $subscription->price, 2, ',', '.') }} | {{ $subscription->start?->format('d-m') }} |
@endforeach
</x-mail::table>

{{ __('Create the next invoice before the renewal date.') }}

{{ config('app.name') }}
</x-mail::message>
