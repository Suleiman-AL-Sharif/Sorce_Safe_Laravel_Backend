<?php

namespace App\Services;

use App\Models\GroupUser;
use Illuminate\Http\Request;
use App\Events\FileModified;
use App\Notifications\Invit;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Stichoza\GoogleTranslate\GoogleTranslate;
use App\Models\Group;
use App\Models\User;
use Exception;
use App\Models\File;
use Carbon\Carbon;
use App\Repositories\GroupRepository;
use App\Http\Controllers\NotificationsController;



class GroupService
{

    protected $groupRepository;

    public function __construct(GroupRepository $groupRepository)
    {
        $this->groupRepository = $groupRepository;
    }

    public function getAllGroups()
    {
        $result = $this->groupRepository->getAllGroups();
        return $result;

    }


    public function createGroup(Request $request)
    {

        $request->validate([
            "name" => "required",
        ]);

        $result = $this->groupRepository->createGroup($request);

        return  $result;
    }

    public function getGroupList()
    {
        $myGroupIds = $this->groupRepository->getMyGroups1IDs();
        return Group::whereIn('id', $myGroupIds)->get();
    }

    public function fileList($id)
    {
        $file = $this->groupRepository->fileList($id);
         return $file;
    }


    public function send( $userId, $invitId)
    {
        $chek1 = $this->groupRepository->IsUsereInvited($userId,$invitId);
        $chek = $this->groupRepository->IsUsereInGroup($userId,$invitId);

        if($chek1 == false && $chek == true){
            // إلغاء الدعوة
            $this->groupRepository->deleteInvite($userId,$invitId);
            return 1;
        } else if($chek1 == true && $chek == true) {
            //إرسال الدعوة

            $users = $this->groupRepository->getOneUser($userId);
            $myUser = $this->groupRepository->getOneUser(auth()->user()->id);
            $name = $myUser->name;
            $invitText = "You received this invitation from .$name, to join the group .$invitId";
            $group=   $this->groupRepository->getOneGroup($invitId);
            $groupName= $group->name;
           // Notification::send($users, new Invit($invitId, $invitText, $name));
            $this->groupRepository->creatInvite($userId,$invitId,$name,$groupName);

            return 2;
        } else if ($chek == false){
            // لا يمكن إرسال دعوة لأنه بالغروب
            return 3;
        }
    }

    public function requestCreatFile(Request $request,$group_id){
        $request->validate([
            "name" => "required",
        ]);
        $group = GroupUser::where([
            'group_id' =>  $group_id,
            'user_id'=>auth()->user()->id
        ])->first();

        if($group->permission=='Admin'){

            $fileName = $request->name . time() . '.txt';
            $filePath = storage_path('app/public/' . $fileName);

            $content = 'There is no content in the file yet';

            file_put_contents($filePath, $content);

            $sourceLanguage = $this->detectLanguage($content);
            $targetLanguage = ($sourceLanguage == 'en') ? 'ar' : 'en';

            $translateClient = new GoogleTranslate();
            $translateClient->setSource($sourceLanguage);
            $translateClient->setTarget($targetLanguage);
            $translatedText = $translateClient->translate($content);

           $myUser =  $this->groupRepository->getOneUser(auth()->user()->id);
            $owner_name = $myUser->name;

            $newFile = File::create([
                'name' => $request->name,
                'content' => $content,
                'path' => $filePath,
                'group_id' => $group_id,
                'file_owner' => $owner_name,
                'translatedText' => $translatedText
            ]);

        }else{
            $result = $this->groupRepository->requestCreatFile( $request,$group_id);
            return  $result;
        }

    }

    public function showDelete()
    {
        // جلب جميع معرفات الغروبات التي ينتمي إليها المستخدم
        $result = $this->groupRepository->getMyGroupsIDs();

        $files = File::whereIn('group_id', $result)->onlyTrashed()->get();

       return $files;
    }

    public function restoreDelete($file_id)
    {

        $result = $this->groupRepository->getMyGroupsIDs();
        $file = File::whereIn('group_id', $result)->where( 'id' , $file_id)->onlyTrashed()->first();
        $file->restore();
    }

    public function forceDelete($file_id)
    {
        $result = $this->groupRepository->getMyGroupsIDs();
        $file = File::whereIn('group_id', $result)->where( 'id' , $file_id)->onlyTrashed()->first();

        if ($file) {
            $file->forceDelete();
          return true;
        } else {
           return false;
        }
    }

    public function readNotification($id){

        $GetId = DB::table('notifications')->where('data->id',$id)->pluck('id');
        DB::table('notifications')->whereIn('id',$GetId)->update(['read_at'=>now()]);
        return  "notification read successfully";

    }

    public function accept($groupId , Request $request)
    {
        $request->validate([
            "isAccept" => "required",
        ]);

        if($request->isAccept== 'true'){
         $permission ='User';
         $this->groupRepository->creatGroupUser(auth()->user()->id,$groupId,$permission);
         $this->groupRepository->deleteInvite(auth()->user()->id,$groupId);
         
         
        return  "you accept the invit";
        }else{
            $this->groupRepository->deleteInvite(auth()->user()->id,$groupId);
            return  "you didnt accept the invit";
        }
    }

    public function createTextFile($id, Request $request)
    {
        $file = $this->groupRepository->getOneWaitFile($id);
        $group = $this->groupRepository->getUsersFromGroup($file->group_id);

        $check = $request->check;
        if ($check == 'true') {
            $fileName = $file->name . time() . '.txt';
            $filePath = storage_path('app/public/' . $fileName);

            $content = 'There is no content in the file yet';

            file_put_contents($filePath, $content);

            $sourceLanguage = $this->detectLanguage($content);
            $targetLanguage = ($sourceLanguage == 'en') ? 'ar' : 'en';

            $translateClient = new GoogleTranslate();
            $translateClient->setSource($sourceLanguage);
            $translateClient->setTarget($targetLanguage);
            $translatedText = $translateClient->translate($content);

            $owner_name = $file->file_owner;

            $newFile = File::create([
                'name' => $file->name,
                'content' => $content,
                'path' => $filePath,
                'group_id' => $file->group_id,
                'file_owner' => $owner_name,
                'translatedText' => $translatedText
            ]);

            Notification::send($group, new Invit($newFile->id, $file->name,  $owner_name,'Create new file '.$file->name.' by ' .$owner_name));

            $file->delete();

            return true;
        } else {
            $file->delete();
            return false;
        }
    }


    private function detectLanguage($text)
    {
        // قم بتنفيذ أي خوارزمية للكشف عن لغة النص هنا
        // يمكنك استخدام مكتبة أخرى مثل "php-ml" لهذا الغرض

        // في هذا المثال، سنفترض أن النص باللغة الإنجليزية إذا احتوى على أحرف إنجليزية
        return preg_match('/[a-zA-Z]/', $text) ? 'en' : 'ar';
    }

    public function getAllUsersGroup($group_id)
    {
        $users = $this->groupRepository->getAllUsersGroup($group_id);

        return $users;
    }
    
    
    public function getAllUsersExceptCurrent($group_id)
    {
        $users = $this->groupRepository->getAllUsersExceptCurrent($group_id);

        return $users;
    }

    public function getAllUsersForMyAdmin()
    {
        $users = $this->groupRepository->getAllUsersForMyAdmin();

        return $users;
    }

    public function fileDetailsAsObject($id)
    {
        $details =  $this->groupRepository->getOneFile($id);
        if( $details['reserve']==0){
            $reserve= false;
        }else{
            $reserve= true;
        }
        $details["reserve"] = $details["reserve"] == 0? True : False;
        $file = (object) [
            'id' => $details['id'],
            'group_id' => $details['group_id'],
           'name' => $details['name'],
           'file_owner' => $details['file_owner'],
           'translatedText' => $details['translatedText'],
           'user_id' => $details['user_id'],
           'path'=> $details['path'],
           'content'=>$details['content'],
           'translatedText'=>$details['translatedText'],
           'reserve'=>  $reserve
       ];
       return $file;
    }


    public function updateFile(Request $request, $file_id)
    {


        DB::beginTransaction();

       try {

        $file =$this->groupRepository->getOneFile($file_id);
        $user =$this->groupRepository->getOneUser(auth()->user()->id);
        $users =$this->groupRepository->getUsersFromGroup($file->group_id);
        $group =$this->groupRepository->getOneGroup($file->group_id);

        $previousContent =  $file->content;
        $newContent = $request->input('content');
        file_put_contents($file->path, $newContent);

        //abd

        $sourceLanguage = $this->detectLanguage($newContent);

        // تحديد لغة الهدف بناءً على لغة النص المدخل
        $targetLanguage = ($sourceLanguage == 'en') ? 'ar' : 'en';

        // إنشاء كائن من مكتبة الترجمة
        $translateClient = new GoogleTranslate();

        // تعيين لغة المصدر والهدف
        $translateClient->setSource($sourceLanguage);
        $translateClient->setTarget($targetLanguage);

        // ترجمة النص
        $translatedText = $translateClient->translate($newContent);

        $file->content = $newContent;
        $file->translatedText = $translatedText;
        $file->save();

        event(new FileModified( $file_id, $previousContent, $newContent,$user->name,$users,$file->name,$group->name,auth()->user()->id));
        // إذا تمت العمليتان بنجاح، قم بعمل commit للمعاملة
        DB::commit();

        return response()->json(['message' => 'File updated successfully!', 'file' => $file]);
    } catch (Exception $e) {
        // في حال حدوث خطأ، قم بالتراجع عن المعاملة
        DB::rollBack();

        // يمكنك أيضًا تسجيل الخطأ أو إعادته كاستجابة
        return response()->json(['error' => 'File update failed: ' . $e->getMessage()], 500);
    }

       }


       public function checkIn(Request $request )
       {
        $ids = $request->input('ids');
           // استرجاع الملفات بناءً على قائمة المعرفات
           $files = $this->groupRepository->getFilesByIds($ids);

           //befor
           DB::beginTransaction();

           try {
               foreach ($files as $file) {
                   // تحقق إذا كان الملف محجوزًا بالفعل
                   if ($file->reserve ==true) {
                       // إذا كان الملف محجوزًا، قم بإلقاء استثناء للتراجع عن العملية
                       throw new Exception('File with ID ' . $file->id . ' is already reserved.');
                   }

                   // إذا لم يكن محجوزًا، قم بحجزه
                   $file->reserve = true;
                   $file->user_id = auth()->user()->id;
                   $file->reserved_at = Carbon::now();
                   $file->save();
               }

               // after
               DB::commit();
               return response()->json(['message' => 'Files reserved successfully'], 200);
           } catch (Exception $e) {
               // في حال حدوث خطأ، قم بالتراجع عن المعاملة
               DB::rollBack();

               // يمكنك أيضًا تسجيل الخطأ أو إعادته كاستجابة
               return response()->json(['error' => 'File reserve failed: ' . $e->getMessage()], 500);
           }
       }


       public function check_out($id)
       {
        $file = $this->groupRepository->getOneFile($id);

           if($file->reserve == true  && $file->user_id != auth()->user()->id){

               return response()->json(['message' => 'The file was reserved by other person'],202);

           }elseif($file->reserve == true  && $file->user_id == auth()->user()->id){

            $file->reserve = false;
            $file->user_id =  null;
            $file->save();


            return response()->json(['message' => 'Release File Done Successfully'],200);


        }elseif($file->reserve == false  && $file->user_id == null){
               return response()->json(['message' => 'you can not release this file'],201);
           }

       }

       public function getNotificationInvite(){

          $invit=  $this->groupRepository->getMyGroupInvite();


          return $invit;


      }

       public function delete($file_id)
       {
           $file = $this->groupRepository->getOneFile($file_id);


           $GroupUser = GroupUser::where([
               "user_id" => auth()->user()->id,
               "group_id" => $file->group_id
           ])->first();

           $check = $GroupUser->permission;

           if ( $check=='Admin') {
               $file->delete();
             return true ;
           } else {
               return false;
           }
       }

       public function getReportes($group_id){

        $result = $this->groupRepository->getReportes($group_id);
        return $result;

    }

    public function getFileReportes($file_id){

        $result = $this->groupRepository->getFileReportes($file_id);
        return $result;

    }

    public function getRequestFile(){

        $result = $this->groupRepository->getRequestFile();
        return $result;


    }

    public function getReportesByUser($user_id){

        $result = $this->groupRepository->getReportesByUser($user_id);

        return $result;

    }









}
