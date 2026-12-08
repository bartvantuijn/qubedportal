<?php

namespace Tests\Feature;

use App\Mail\OpenInvoiceReminderMail;
use App\Mail\SubscriptionRenewalReminderMail;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ReminderCommandsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_open_invoice_reminder_sends_once_per_month(): void
    {
        Mail::fake();
        $this->setReminderRecipient();
        $client = Client::factory()->create();

        Invoice::factory()->create([
            'client_id' => $client->id,
            'status' => 'sent',
            'paid_at' => null,
        ]);
        Invoice::factory()->create([
            'client_id' => $client->id,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        Artisan::call('invoices:remind-open', [
            '--to' => 'development@qubedgroup.com',
        ]);

        Mail::assertSent(OpenInvoiceReminderMail::class, function (OpenInvoiceReminderMail $mail): bool {
            return $mail->hasTo('development@qubedgroup.com');
        });
        $this->assertDatabaseCount('reminder_deliveries', 0);

        Artisan::call('invoices:remind-open');
        Artisan::call('invoices:remind-open');

        Mail::assertSent(OpenInvoiceReminderMail::class, 2);
        $this->assertDatabaseCount('reminder_deliveries', 1);
    }

    public function test_the_subscription_reminder_only_includes_yearly_open_ended_renewals(): void
    {
        Mail::fake();
        $this->setReminderRecipient();
        $client = Client::factory()->create();
        $product = Product::factory()->create();
        $renewalDate = now()->addWeek();

        $included = Subscription::factory()->create([
            'client_id' => $client->id,
            'product_id' => $product->id,
            'frequency' => 'yearly',
            'start' => $renewalDate->copy()->subYear(),
            'end' => null,
        ]);
        Subscription::factory()->create([
            'client_id' => $client->id,
            'product_id' => $product->id,
            'frequency' => 'monthly',
            'start' => $renewalDate->copy()->subYear(),
            'end' => null,
        ]);
        Subscription::factory()->create([
            'client_id' => $client->id,
            'product_id' => $product->id,
            'frequency' => 'yearly',
            'start' => $renewalDate->copy()->subYear(),
            'end' => $renewalDate,
        ]);

        Artisan::call('subscriptions:remind-renewals');
        Artisan::call('subscriptions:remind-renewals');
        Artisan::call('subscriptions:remind-renewals', [
            '--to' => 'development@qubedgroup.com',
        ]);

        Mail::assertSent(SubscriptionRenewalReminderMail::class, function (SubscriptionRenewalReminderMail $mail) use ($included): bool {
            return $mail->subscriptions->pluck('id')->all() === [$included->id];
        });
        Mail::assertSent(SubscriptionRenewalReminderMail::class, function (SubscriptionRenewalReminderMail $mail): bool {
            return $mail->hasTo('development@qubedgroup.com');
        });
        Mail::assertSent(SubscriptionRenewalReminderMail::class, 2);
        $this->assertDatabaseHas('reminder_deliveries', [
            'key' => "subscription-renewal:{$included->id}:{$renewalDate->year}",
        ]);
        $this->assertDatabaseCount('reminder_deliveries', 1);
    }

    private function setReminderRecipient(): void
    {
        Setting::singleton()->set('invoice', [
            'email' => 'finance@example.com',
        ]);
    }
}
