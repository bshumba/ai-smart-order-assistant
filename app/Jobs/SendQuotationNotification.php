<?php

namespace App\Jobs;

use App\Models\Quotation;
use App\Mail\QuotationCreatedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendQuotationNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Quotation $quotation
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->quotation->loadMissing('items');

        Mail::to(config('services.quotation.notification_email'))
            ->send(new QuotationCreatedMail($this->quotation));
    }
}
