<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MeterReaderJoined extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The receiver_data object instance.
     *
     * @var receiver_data
     */
    public $receiver_data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($receiver_data)
    {
        $this->receiver_data = $receiver_data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $address = 'admin@sujanix.com';
        $name = 'Sujanix IT';
        $subject = 'Meter Reader Joined';
        return $this->view('emails.meter_reader_mail')
                    ->from($address, $name)
                    ->subject($subject);
    }
}
