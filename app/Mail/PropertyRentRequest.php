<?php

namespace App\Mail;
use App\Http\Requests\PropertyBuyRequest;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PropertyRentRequest extends Mailable
{
    use Queueable, SerializesModels;

    public $property;
    public $data;

    public function __construct($property, $data)
    {
        $this->property = $property;
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('Nouvelle demande de location - ' . $this->property->titre)
                    ->view('emails.property_rent_request');
    }
}