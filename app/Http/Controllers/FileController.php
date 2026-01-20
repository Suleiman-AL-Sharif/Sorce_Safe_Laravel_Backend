<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Notifications\Invit;
use Illuminate\Support\Facades\Notification;
use App\Models\Group;
use App\Models\User;
use App\Models\File;
use App\Models\GroupUser;
use Carbon\Carbon;
use App\Services\GroupService;
use Stichoza\GoogleTranslate\GoogleTranslate;
use App\Http\Controllers\NotificationsController;
use App\Models\Invite;

class FileController extends Controller
{
   protected $groupService;

    public function __construct(GroupService $groupService)
    {
        $this->groupService = $groupService;
    }

    public function getAllGroups()
    {
        $result = $this->groupService->getAllGroups();
        return response()->json([
            "myGroup" =>  $result,
        ], 200);

    }


    public function creatGroup(Request $request)
    {
        $result = $this->groupService->createGroup($request);

        return response()->json([
            "message" =>  $result,
        ], 200);
    }

    public function gruopList()
    {

        $myGroups = $this->groupService->getGroupList();

        return response()->json([
            "myGroup" => $myGroups

        ], 200);
    }

    public function fileList($id)
    {

        $myFile =$this->groupService->fileList($id);

        return response()->json([
            "myFile" => $myFile

        ], 200);
    }

    public function fileDetails($id)
    {

        $file =  $this->groupService->fileDetailsAsObject($id);

        return response()->json([
            'file' => $file
        ],200);
    }

    public function requestCreatFile(Request $request,$group_id){

        $result = $this->groupService->requestCreatFile( $request,$group_id);
        return response()->json([
            "message" => $result
        ], 200);
    }

    public function send( $userId, $invitId)
    {

        $chek = $this->groupService->send($userId,$invitId);

        if ($chek == 2){
            return response()->json([
                "message" => "the invitation has been sent"
            ], 200);
        }elseif($chek == 3){
            return response()->json([
                "message" => "you cant invit this user"
            ], 201);
        }elseif($chek == 1){
            return response()->json([
                "message" => "you cansel the invite"
            ], 202);
        }
        }


    public function accept($groupId,Request $request)
    {
        $result = $this->groupService->accept($groupId,$request);
        $this->groupService->readNotification($groupId);
        return response()->json([
            "message" =>  $result
        ], 200);

    }


    public function createTextFile($id,Request $request)
    {

    $file= $this->groupService->createTextFile($id,$request);
    if($file == true){
    return response()->json([
        "message" =>   "you accept this file"
    ], 200);
     }else{
        return response()->json([
            "message" =>   "you did not accept this file"
        ], 201);
     }
    }



    public function updateFile(Request $request, $file_id)
    {
        $result = $this->groupService->updateFile($request,$file_id);
        return $result;
    }


    public function downloadFile($type,$id)
    {
        $file = File::findOrFail($id);
        $filePath = public_path($file->path);
        $fileNameDocx = $file->name;
        $fileNamePdf = $file->name;
        $fileNameText = $file->name;
        switch ($type) {
            case 'pdf':
                return response()->download($file->path, $fileNamePdf, ['Content-Type' => 'application/pdf']);
            case 'docx':
                return response()->download($file->path, $fileNameDocx, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']);
            case 'txt':
                return response()->download($file->path, $fileNameText, ['Content-Type' => 'text/plain']);
        }    
    }
    
    public function checkIn(Request $request )
    {

        $result = $this->groupService->checkIn($request);

        return $result;

    }

    public function check_out($id)
    {

        $result = $this->groupService->check_out($id);

        return $result;

    }

    public function getAllUsersGroup($group_id)
    {
        $users = $this->groupService->getAllUsersGroup($group_id);

        return response()->json([
            "users" => $users,
        ], 200);
    }

    public function getAllUsersExceptCurrent($group_id)
    {
        $users = $this->groupService->getAllUsersExceptCurrent($group_id);

        return response()->json([
            "users" => $users,
        ], 200);
    }

    public function getAllUsers()
    {
        $users = $this->groupService->getAllUsersForMyAdmin();

        return response()->json([
            "users" => $users,
        ], 200);
    }


    public function delete($file_id,$group_id)
    {
        $result = $this->groupService->delete($file_id);

        if ( $result==true) {
            return response()->json([
                "message" => "file has been deleted",
            ], 200);
        } else {
            return response()->json([
                "message" => "not exists",
            ], 201);
        }
    }


    public function showDelete()
    {
        // جلب جميع معرفات الغروبات التي ينتمي إليها المستخدم
        $result = $this->groupService->showDelete();

        return response()->json([
            "Delete" => $result,
        ],200);

    }


    public function restoreDelete($file_id)
    {
        $result = $this->groupService->restoreDelete($file_id);
        return response()->json([
            "message" => "files has restored",
        ],200);
    }

    public function forceDelete($file_id)
    {
        $result = $this->groupService->forceDelete($file_id);

        if ($result == true) {
            return response()->json([
                "message" => "File has been permanently deleted",
            ], 200);
        } else {
            return response()->json([
                "message" => "File not found in soft deleted items",
            ], 404);
        }
    }

    public function getReportes($group_id){

        $result = $this->groupService->getReportes($group_id);

        return response()->json([
            "reporte" =>  $result,
        ], 200);

    }

    public function getFileReportes($file_id){

        $result = $this->groupService->getFileReportes($file_id);

        return response()->json([
            "reporte" =>  $result,
        ], 200);

    }

    public function getReportesByUser($user_id){

        $result = $this->groupService->getReportesByUser($user_id);

        return response()->json([
            "reporte" =>  $result,
        ], 200);

    }

    public function getNotificationInvite(){

      $invit=  $this->groupService->getNotificationInvite();

        return response()->json([
            "Invitation" => $invit
        ], 200);

    }



    public function getRequestFile(){

        $result = $this->groupService->getRequestFile();
        return response()->json([
            "request" =>  $result,
        ], 200);

    }



}
