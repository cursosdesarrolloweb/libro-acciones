<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Mail\OrderToPrepareMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class NotifyWarehouse implements ShouldQueue
{
    public function handle(OrderPlaced $event): void
    {
        Mail::to('almacen@example.com')
            ->send(new OrderToPrepareMail($event->order));
    }
}
