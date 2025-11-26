<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Property;

class PropertyBuyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $property;
    public $buyerData;

    /**
     * Create a new message instance.
     */
    public function __construct(Property $property, array $buyerData)
    {
        $this->property = $property;
        $this->buyerData = $buyerData;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle demande d\'achat - ' . $this->property->titre,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.property_buy_request',
            with: [
                'property' => $this->property,
                'buyer' => $this->buyerData
            ]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}