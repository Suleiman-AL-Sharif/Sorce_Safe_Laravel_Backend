<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Log;
use App\Mail\CodeMail;
use App\Mail\TestMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Laravel\Passport\RefreshToken;


class UserController extends Controller
{



   public function register(Request $request){

    $request->validate([
     "name"=>"required",
     "email"=>"required|email|unique:users",
     "password"=>"required|confirmed",
     "phone_n"=>"required"
    ]);


    $user = new User();

    $user->name = $request->name;
    $user->email = $request->email;
    $user->password =bcrypt($request->password);
    $user->phone_n = $request->phone_n;

    $user->save();
    return response()->json([
    "message"=>"user created"
    ],201);
   }


   public function userProfil(){

    $user =User::where('id', auth()->user()->id)->select('email','name','phone_n')->first();
    return response()->json([
        "user"=> $user,
    ],200);
 }


 public function login(Request $request)
 {
     try {
         $login_data = $request->validate([
             "email" => "required|email",
             "password" => "required",
         ]);
 
         if (!auth()->attempt($login_data)) {
             return response()->json([
                 "status" => false,
                 "message" => "Invalid credentials"
             ], 401); // استخدم 401 Unauthorized
         }
 
         $token = auth()->user()->createToken("auth_token")->accessToken;
         $email = auth()->user()->email;
         Mail::to($email)->send(new TestMail(auth()->user()->name));
         $id = auth()->user()->id;
 
         return response()->json([
             "id" => $id,
             "token" => $token
         ], 200);
     } catch (Exception $e) {
         // يمكنك تسجيل الخطأ هنا إذا كنت بحاجة إلى ذلك
         Log::error('Login error: ' . $e->getMessage());
 
         return response()->json([
             "status" => false,
             "message" => "An error occurred while trying to log in."
         ], 500); // استخدم 500 Internal Server Error
     }
 }
 


   public function logout(Request $request){


      $token = $request->user()->token();

      $token->revoke();

      return response()->json([
         "status"=>true,
         "message"=>"logged out successfully ",

        ]);
   }

   protected function respondWithToken($token){
    return response()->json([
        "status" => true,
        "token" => $token,
        "token_type" => 'Bearer',
        "expires_in" => config('auth.passport.tokens.expiration') * 60, // تأكد من إعداد هذا في config/auth.php
    ]);

   }

   public function refreshToken(){

    if(auth()->user()){

        $newToken = auth()->user()->createToken('auth_token')->accessToken;

        return $this->respondWithToken($newToken);

    }else{
        return response()->json([
            "status"=>false,
            "message"=>"user is not Authenticated",
           ]);

    }
   }


   public function forget(Request $request){

   $email = $request->email;
    $randomCod = rand(100000,999999);

    $user = User::where('email',$email)->first();
    if($user != null){
    $user['code']= $randomCod ;
    $user->save();

    Mail::to($email)->send(new CodeMail( $randomCod));

    return response()->json([
        "message"=>$randomCod,
    ],200);

    }else{

    return response()->json([
        "message"=>"the accaunt is not true",
    ],201);

     }
   }

public function interCode(Request $request){

    $email = $request->email;
    $intercode = $request->intercode;
    $user = User::where('email',$email)->first();
    $code= $user->code;

    if( $intercode == $code){
        $user->iscode = true;
        $user->save();

        return response()->json([
            "message"=>"Now You Can Change Password",
        ],200);
    }else{
        return response()->json([
            "message"=>"Please Inter The Right Code",
        ],201);

    }
}

public function changPassword(Request $request){

      $email = $request->email;
   $user = User::where('email',$email)->first();
   if($user->iscode==true){
    $user->password =bcrypt($request->password);
    $user->iscode= false;
    $user->save();

    return response()->json([
        "message"=>"the password changed successfully",
    ],200);
   }else{
    return response()->json([
        "message"=>"you cant change the password",
    ],201);

   }

}





 }

