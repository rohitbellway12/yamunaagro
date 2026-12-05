<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PurchaseStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    // Define a data property
    public $data;
    public $email_body; 
    public $parameters;
    public $descriptions;

    /**
     * Create a new message instance.
     *
     * @param array $data
     * @return void
     */
    public function __construct($data)
    {
        // Assign the data to the class property
        $this->data = $data;
        $this->email_body = $data['email_body']; 
        $this->parameters = $data['parameters'];
        $this->descriptions = $data['descriptions'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        // Use the 'purchase_status' view and pass the data
        return $this->subject($this->data['subject'])
                    ->view('emails.purchase_status')
                    ->with([
                        'invoice_number' => $this->data['invoice_number'],
                        'rebate_amount' => $this->data['rebate_amount'],
                        'date' => $this->data['hold_date'],
                        'vehicle_number' => $this->data['vehicle_number'],
                        // 'parameters' => json_decode($this->data['parameters']),
                        // 'descriptions' => json_decode($this->data['descriptions']),
                        'parameters' => $this->parameters,
                        'descriptions' => $this->descriptions,
                        'email_body' => $this->email_body, 
                        'sender_email' => $this->data['sender_email'],
                        'to_email' => $this->data['to_email'],
                    ]);
    }
}

