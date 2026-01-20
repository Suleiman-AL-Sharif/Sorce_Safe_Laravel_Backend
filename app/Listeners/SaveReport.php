<?php

namespace App\Listeners;

use App\Events\FileModified;
use App\Models\Report;
use App\Notifications\Invit;
use Illuminate\Support\Facades\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SaveReport
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  \App\Events\FileModified  $event
     * @return void
     */
    public function handle(FileModified $event)
    {
        Report::create([
            'file_id' => $event->file_id,
            'user_id'=> $event->user_id,
            'name'=> $event->name,
            'fileName'=> $event->fileName,
            'group'=> $event->group,
            'previous_content' => $event->previousContent,
            'new_content' => $event->newContent,
            'modified_at' => now(),
        ]);
         Notification::send($event->users, new Invit($event->file_id, $event->fileName, $event->name, 'File: '.$event->fileName.' edited by '.$event->name));

    }
}
