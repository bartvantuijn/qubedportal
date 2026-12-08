<?php

namespace App\Console\Commands;

use App\Mail\OpenInvoiceReminderMail;
use App\Models\Invoice;
use App\Models\ReminderDelivery;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendOpenInvoiceReminder extends Command
{
    protected $signature = 'invoices:remind-open {--to=}';

    protected $description = 'Send the monthly reminder for invoices that are still sent and unpaid';

    public function handle(): int
    {
        $key = 'open-invoices:' . now()->format('Y-m');

        if (ReminderDelivery::query()->where('key', $key)->exists()) {
            return self::SUCCESS;
        }

        $invoices = Invoice::query()
            ->where('status', 'sent')
            ->whereNull('paid_at')
            ->with('client')
            ->orderBy('due_date')
            ->get();

        if ($invoices->isEmpty()) {
            return self::SUCCESS;
        }

        $recipient = $this->option('to') ?: (Setting::singleton()->get('invoice', config('invoice'))['email'] ?? null);

        if (blank($recipient)) {
            $this->warn('No invoice reminder recipient is configured.');

            return self::FAILURE;
        }

        Mail::to($recipient)->send(new OpenInvoiceReminderMail($invoices));

        ReminderDelivery::create([
            'key' => $key,
            'sent_at' => now(),
        ]);

        return self::SUCCESS;
    }
}
