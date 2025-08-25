<?php

namespace App\Listeners;

use App\Events\ProductCreated;
use App\Models\User;
use App\Notifications\NewProductNotification;

class SendNewProductNotification
{
    public function handle(ProductCreated $event): void
    {
        // Notify all admins
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(new NewProductNotification($event->product));
        }
    }
}
