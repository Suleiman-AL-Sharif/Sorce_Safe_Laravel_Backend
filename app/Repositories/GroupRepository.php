<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\File;
use App\Models\Group;
use App\Models\GroupUser;
use App\Models\Invite;
use App\Models\Report;
use App\Models\WaitFile;
use App\Notifications\Invit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;




class GroupRepository
{

    public function createGroup(Request $request)
    {

        $group = new Group();
        $group->name = $request->name;
        $group->description = $request->description;
        $group->save();

        $groupUser = new GroupUser();
        $groupUser->user_id = auth()->user()->id;
        $groupUser->group_id = $group->id;
        $groupUser->permission = 'Admin';
        $groupUser->save();

        return  "group created successfully";
    }

    public function requestCreatFile(Request $request,$group_id)
    {
        $group = $this->getOneGroup($group_id);
        $groupName = $group->name;

       $myUser= $this->getOneUser(auth()->user()->id);
       $file_owner = $myUser->name;
        $file = new WaitFile();
        $file->name = $request->name;
        $file->reason = $request->reason;
        $file->group_id = $group_id;
        $file->groupName =$groupName;
        $file->file_owner = $file_owner;
        $file->save();


        return  "You sent request to creat file";
    }



    public function getAllUsers()
    {
        return User::all();
    }

    public function getAllGroups()
    {
        return Group::all();
    }

    public function getOneUser($id)
    {
        return  User::where('id', $id)->first();
    }

    public function getOneFile($id)
    {
        return  File::where('id', $id)->first();
    }

    public function getOneGroup($id)
    {
        return  Group::where('id', $id)->first();
    }

    public function getOneWaitFile($id)
    {
        return WaitFile::where('id', $id)->first();
    }

    public function fileList($id)
    {
        return File::where('group_id', $id)->get();
    }

    public function getFilesByIds(array $ids)
    {
        return File::whereIn('id', $ids)->get();
    }


    public function getAllUsersGroup($group_id)
{
    $myList = collect();
    
    // احصل على معرفات المستخدمين في المجموعة المحددة
    $usersIdsInGroup = GroupUser::where('group_id', $group_id)->pluck('user_id');

    // احصل على المستخدمين الذين ليسوا في المجموعة وليس اسمهم "Admin"
    $users = User::whereIn('id', $usersIdsInGroup)
                 ->where('type', '!=', 'SuperAdmin') // استبعاد المستخدمين الذين اسمهم "Admin"
                 ->get();

    return $users;
}


    public function getAllUsersExceptCurrent($group_id)
{
    $myList = collect();
    
    // احصل على معرفات المستخدمين في المجموعة المحددة
    $usersIdsInGroup = GroupUser::where('group_id', $group_id)->pluck('user_id');

    // احصل على المستخدمين الذين ليسوا في المجموعة وليس اسمهم "Admin"
    $users = User::whereNotIn('id', $usersIdsInGroup)
                 ->where('id', '!=', auth()->user()->id)
                 ->where('type', '!=', 'SuperAdmin') // استبعاد المستخدمين الذين اسمهم "Admin"
                 ->get();

    foreach ($users as $user) {
        $chek1 = $this->IsUsereInvited($user->id, $group_id);

        $invite = $chek1; // إذا كانت الدعوة صحيحة، سيكون invite = true، وإلا false

        $myObject = (object) [
            'id' => $user->id,
            'name' => $user->name,
            'invite' => $invite,
        ];
        
        $myList->push($myObject);
    }

    return $myList;
}

public function getAllUsersForMyAdmin()
{
    $users = User::where('type', '!=', 'SuperAdmin')->get();

    return $users;
}

    /*
    public function getAllUsersExceptCurrent($group_id)
    {
        $myList = collect();
        $usersIds = GroupUser::where( 'group_id','!=',$group_id)->pluck('user_id');

        $users = User::whereIn('id', $usersIds)->where('id', '!=',auth()->user()->id)->get();
        foreach($users as $user){

            $chek1 = $this->IsUsereInvited($user->id,$group_id);


            if($chek1 == false){
                $invite = false;
            }else{
                $invite = true;
            }

            $myObject = (object) [
                'id'=>$user->id,
                'name' => $user->name,
                'invite' => $invite,

            ];
            $myList->push($myObject);
        }

        return $myList;
    }
        */


    public function createUser(array $data)
    {
        return User::create($data);
    }

    public function updateUser($id, array $data)
    {
        $user = User::find($id);
        if ($user) {
            $user->update($data);
        }
        return $user;
    }

    public function deleteUser($id)
    {
        return User::destroy($id);
    }

    public function IsUsereInGroup($userId, $invitId)
    {
        $chek = GroupUser::where([
            'user_id' => $userId,
            'group_id' => $invitId,
        ])->first();

        //بالغروب
        if ($chek != null) {
            return false;
        } else {
            // مالو بالغروب
            return true;
        }
    }

    public function getUsersFromGroup($group_id){
        $usersIds = GroupUser::where([
            'group_id'=>$group_id,
        ])->pluck('user_id');

        $users = User::whereIn('id', $usersIds)->where('id', '!=',auth()->user()->id)->get();
        return $users;
    }

    public function IsUsereInvited($userId, $invitId)
    {
        $chek = Invite::where([
            'user_id' => $userId,
            'group_id' => $invitId,
        ])->first();

        // باعتله دعوة
        if ($chek != null) {
            return false;
        } else {
            // مو باعتله دعوة مو بالجدول
            return true;
        }
    }



    public function getMyGroupsIDs(){

        $groupIds = GroupUser::where([
            'user_id'=>auth()->user()->id,
            'permission'=>'Admin',

        ])->pluck('group_id');

        return $groupIds;

    }

    public function getMyGroups1IDs(){

        $groupIds = GroupUser::where([
            'user_id'=>auth()->user()->id,
            
        ])->pluck('group_id');

        return $groupIds;

    }

    public function getMyGroupInvite(){


        $invite = Invite::where('user_id',auth()->user()->id)->get();
        return $invite;

    }

    public function creatGroupUser($userID,$groupId,$permission){

        $GroupUser = new GroupUser();
        $GroupUser->user_id = $userID;
        $GroupUser->group_id = $groupId;
        $GroupUser->permission = $permission;
        $GroupUser->save();
        $group = $this->getOneGroup($groupId);

        $Gname = $group->name;

        $user = $this->getOneUser($userID);
        
        $name = $user->name;
          
        $users = $this->getUsersFromGroup($groupId);

        Notification::send($users, new Invit($groupId, $Gname, $name, 'New user: '.$name.' join to our Group: '.$Gname));
    }

    public function creatInvite($user_id,$group_id,$name,$groupName){

        $Invite = new Invite();
        $Invite->user_id = $user_id;
        $Invite->group_id = $group_id;
        $Invite->groupName = $groupName;
        $Invite->name = $name;
        $Invite->save();
    }

    public function deleteInvite($user_id,$group_id)
    {
        $Invite = Invite::where([
            'user_id' => $user_id,
            'group_id' => $group_id,
        ])->first();
        $Invite->delete();
    }

    public function getReportes($group_id){

        $fileIds = File::where([
            'group_id'=>$group_id
        ])->pluck('id');


        $result = Report::whereIn('file_id', $fileIds)->get();

        return $result;

    }

    public function getFileReportes($file_id){

        $result = Report::where([
            'file_id'=>$file_id
        ])->get();

        return $result;

    }

    public function getRequestFile(){

        $myGroupsIDs = $this->getMyGroups1IDs();

        $result = WaitFile::whereIn('group_id', $myGroupsIDs)->get();

        return $result;

    }

    public function getReportesByUser($user_id){

        $result = Report::where('user_id', $user_id)->get();

        return $result;

    }






}

