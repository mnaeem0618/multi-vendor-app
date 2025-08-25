<?php

namespace App\Events;

use App\Models\Products_model;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductCreated
{
    use Dispatchable, SerializesModels;

    public $product;

    public function __construct(Products_model $product)
    {
        $this->product = $product;
    }
}
