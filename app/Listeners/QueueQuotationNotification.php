<?php

namespace App\Listeners;

use App\Events\QuotationCreated;
use App\Jobs\SendQuotationNotification;

class QueueQuotationNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(QuotationCreated $event): void
    {
        SendQuotationNotification::dispatch($event->quotation);
    }
}
