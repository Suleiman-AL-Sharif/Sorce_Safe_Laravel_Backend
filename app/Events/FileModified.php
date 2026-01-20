<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FileModified
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $file_id;
    public $fileName;
    public $users;
    public $previousContent;
    public $newContent;
    public $name;
    public $group;
    public $user_id;


    public function __construct($file_id, $previousContent, $newContent,$name,$users,$fileName,$group,$user_id)
    {
        $this->file_id = $file_id;
        $this->user_id = $user_id;
        $this->previousContent = $previousContent;
        $this->newContent = $newContent;
        $this->name = $name;
        $this->fileName = $fileName;
        $this->group = $group;
        $this->users = $users;

    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
