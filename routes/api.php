<?php

use App\Http\Controllers\FileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\NotificationsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('login', [UserController::class, 'login']);//done
Route::post('register',[UserController::class,'register']); //done
Route::post('forget',[UserController::class,'forget']); //done
Route::post('interCode',[UserController::class,'interCode']); //done
Route::post('changPassword',[UserController::class,'changPassword']); //done

Route::group(['middleware'=>['auth:api','checkReserve']],function(){
   Route::get('downloadFile/{type}/{file_id}',[FileController::class,'downloadFile']); // done
   Route::post('updateFile/{file_id}',[FileController::class,'updateFile']); // done
});

Route::group(['middleware'=>['auth:api','checkAdmin']],function(){
    Route::get('getAllGroups',[FileController::class,'getAllGroups']); // done
    Route::get('getAllUsers',[FileController::class,'getAllUsers']); // done
 });

 Route::group(['middleware'=>['auth:api','checkAdminGroup']],function(){
   Route::get('delete/{file_id}/{group_id}',[FileController::class,'delete']); // done
 });

 Route::group(['middleware'=>['auth:api']],function(){
    Route::get('userProfil/{user_id}',[UserController::class,'userProfil']); // done
    Route::get('userProfil',[UserController::class,'userProfil']); // done
    Route::post('logout',[UserController::class,'logout']); // done
    Route::post('creatGroup',[FileController::class,'creatGroup']); // done
    Route::get('fileDetails/{id}',[FileController::class,'fileDetails']); // done
    Route::get('gruopList',[FileController::class,'gruopList']); //done
    Route::get('fileList/{id}',[FileController::class,'fileList']); // done
    Route::get('getNotificationInvite',[FileController::class,'getNotificatio nInvite']);
    Route::get('getNotification',[NotificationsController::class,'getNotification']);
    Route::get('getNotificationCount',[UserController::class,'getNotificationCount']);
    Route::get('readNotification/{id}',[NotificationsController::class,'readNotification']);
    Route::get('send/{userId}/{invitId}',[FileController::class,'send']); // done
    Route::post('accept/{groupId}',[FileController::class,'accept']); // done
    Route::post('checkIn',[FileController::class,'checkIn']); // done
    Route::get('check_out/{id}',[FileController::class,'check_out']); // done
    Route::get('showDelete',[FileController::class,'showDelete']); // done
    Route::get('getusers/{group_id}',[FileController::class,'getAllUsersExceptCurrent']); // done
    Route::get('getusersGroup/{group_id}',[FileController::class,'getAllUsersGroup']);
    Route::get('restoreDelete/{book_id}',[FileController::class,'restoreDelete']); // done
    Route::get('forceDelete/{book_id}',[FileController::class,'forceDelete']); // done
    Route::post('createTextFile/{id}',[FileController::class,'createTextFile']); // done
    Route::post('requestCreatFile/{group_id}',[FileController::class,'requestCreatFile']); // done
    Route::get('getRequestFile',[FileController::class,'getRequestFile']); // done
    Route::get('getFileReportes/{file_id}',[FileController::class,'getFileReportes']);
    Route::get('getReportes/{group_id}',[FileController::class,'getReportes']);
    Route::get('getReportesByUser/{user_id}',[FileController::class,'getReportesByUser']);
    Route::get('refreshToken',[UserController::class,'refreshToken']); // done
});
