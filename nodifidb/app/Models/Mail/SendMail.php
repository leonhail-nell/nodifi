<?php

namespace App\Models\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
       $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $data = $this->data;

        if (isset($data->attachment) && !empty($data->attachment)) {
            foreach ($data->attachment as $filePath) {
                $this->attach(storage_path($filePath));
            }
        }

        //NOTE: We cannot use "from" property because its being used in Mailable
        ((isset($data->sender)) ? $data->cc($data->sender) : "");
        ((isset($data->cc)) ? $data->cc($data->cc) : "");

        return $this->view($data->template, compact("body"))
        ->subject($data->subject);
        
    }
    
}

?>