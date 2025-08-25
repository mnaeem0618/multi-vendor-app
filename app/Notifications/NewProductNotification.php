<?php

namespace App\Notifications;

use App\Models\Products_model;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewProductNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $product;

    public function __construct(Products_model $product)
    {
        $this->product = $product;
    }

    public function via($notifiable)
    {
        return ['mail']; // you can also add 'database'
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Product Pending Approval')
            ->line("A new product has been added by vendor: {$this->product->vendor->name}")
            ->line("Title: {$this->product->title}")
            ->line("Price: {$this->product->price}")
            ->action('Review Products', url(route('admin.products.index')))
            ->line('Please log in and approve or reject this product.');
    }
}
