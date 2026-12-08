<?php

namespace App\Console\Commands;

use App\Mail\SubscriptionRenewalReminderMail;
use App\Models\ReminderDelivery;
use App\Models\Setting;
use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendSubscriptionRenewalReminder extends Command
{
    protected $signature = 'subscriptions:remind-renewals {--to=}';

    protected $description = 'Send reminders for yearly subscriptions that renew in one week';

    public function handle(): int
    {
        $isTestRecipient = filled($this->option('to'));

        $renewalDate = now()->addWeek();

        $subscriptions = Subscription::query()
            ->where('frequency', 'yearly')
            ->whereNull('end')
            ->whereNotNull('start')
            ->with(['client', 'product'])
            ->get()
            ->filter(fn (Subscription $subscription): bool => $subscription->start->format('m-d') === $renewalDate->format('m-d'))
            ->when(! $isTestRecipient, fn ($subscriptions) => $subscriptions->filter(fn (Subscription $subscription): bool => ! ReminderDelivery::query()
                ->where('key', $this->deliveryKey($subscription, $renewalDate->year))
                ->exists()))
            ->values();

        if ($subscriptions->isEmpty()) {
            return self::SUCCESS;
        }

        $recipient = $this->option('to') ?: (Setting::singleton()->get('invoice', config('invoice'))['email'] ?? null);

        if (blank($recipient)) {
            $this->warn('Geen e-mailadres voor abonnementsherinneringen ingesteld.');

            return self::FAILURE;
        }

        Mail::to($recipient)->send(new SubscriptionRenewalReminderMail($subscriptions));

        if (! $isTestRecipient) {
            $subscriptions->each(fn (Subscription $subscription) => ReminderDelivery::create([
                'key' => $this->deliveryKey($subscription, $renewalDate->year),
                'sent_at' => now(),
            ]));
        }

        return self::SUCCESS;
    }

    private function deliveryKey(Subscription $subscription, int $year): string
    {
        return "subscription-renewal:{$subscription->id}:{$year}";
    }
}
