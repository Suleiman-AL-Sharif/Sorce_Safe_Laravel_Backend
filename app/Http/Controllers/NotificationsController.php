<?php

namespace App\Http\Controllers;

use App\Notifications\Invit;
use Illuminate\Support\Facades\DB;
use App\Services\GroupService;

use Illuminate\Http\Request;

class NotificationsController extends Controller
{

    protected $groupService;

    public function __construct(GroupService $groupService)
    {
        $this->groupService = $groupService;
    }


    public function getNotificationCount(){

        $notiCount = auth()->user()->unreadNotifications->count();
        return response()->json([
            "notiCount" => $notiCount
        ], 200);

    }

    public function getNotification(){
        $myList = collect();
        foreach( auth()->user()->unreadNotifications as $Notifications){
         $name =  $Notifications->data['name'];
         $fileName = $Notifications->data['fileName'];
         $file_id = $Notifications->data['file_id'];
         $text = $Notifications->data['text'];
         $id = $Notifications->data['id'];

         $myObject = (object) [
            'name' => $name,
            'fileName' => $fileName,
            'file_id' => $file_id,
            'text' => $text,
            'id' => $id,
        ];
        $myList->push($myObject);
        }

        return response()->json([
            "Notification" => $myList
        ], 200);

    }


    public function readNotification($id){


       $result = $this->groupService->readNotification($id);

        return response()->json([
            "message" => $result
        ], 200);

    }

}
