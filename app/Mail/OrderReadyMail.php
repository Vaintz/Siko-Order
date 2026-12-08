<?php

namespace App\\Mail;

use App\\Models\\Order;
use Illuminate\\Bus\\Queueable;
use Illuminate\\Mail\\Mailable;
use Illuminate\\Mail\\Mailables\\Content;
use Illuminate\\Mail\\Mailables\\Envelope;
use Illuminate\\Queue\\SerializesModels;

class OrderReadyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
        $this->order->loadMissing(['items.variant', 'items.level']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pesanan '.$this->order->queue_number.' Siap Diambil - Mie Siko',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-ready',
        );
    }
}
