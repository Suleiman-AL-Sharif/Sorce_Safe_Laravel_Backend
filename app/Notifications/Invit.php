<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class Invit extends Notification
{
    use Queueable;

    private $file_id;
    private $fileName;
    private $name;
    private $text;


    public function __construct($file_id,$fileName,$name,$text)
    {
        $this->file_id = $file_id ;
        $this->fileName = $fileName ;
        $this->name = $name ;
        $this->text = $text ;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }


    public function toArray($notifiable)
    {
        return [
            'id' => Str::uuid(),
           'file_id' => $this->file_id,
           'fileName' => $this->fileName,
           'name'=> $this->name,
            'text'=> $this->text,
        ];
    }
}
