<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class HoldStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $email_body;

    /**
     * Create a new message instance.
     *
     * @param array $data
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
        $this->email_body = $data['email_body'];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->data['subject'])
                    ->view('emails.hold_status')
                    ->with([
                        'email_body' => $this->email_body,
                    ]);
    }
}
