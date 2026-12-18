<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CompanyAccountCreated extends Mailable
{
    use Queueable, SerializesModels;

  public $company;
    public $password;
    /**
     * Create a new message instance.
     */
    public function __construct($company, $password)
    {
        $this->company = $company;
        $this->password = $password;
    }

  
      public function build()
    {
        return $this->subject('Welcome to Medigo – Your Company Account Is Ready')
            ->view('emails.company-created');
    }
}
