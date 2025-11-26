<?php

namespace App\Mail;

use App\Models\PropertyRequest;
use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClientConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $request;
    public $property;

    public function __construct(PropertyRequest $request, Property $property)
    {
        $this->request = $request;
        $this->property = $property;
    }

    public function build()
    {
        return $this->subject('Confirmation de votre demande')
                    ->view('emails.client_confirmation');
    }
}
