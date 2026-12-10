<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\User;
use App\Http\Resources\UserResource;
use App\Models\Task;
use App\Models\User as ModelsUser;
use Cose\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\Hash as FacadesHash;
use Ramsey\Collection\Collection;
use Workbench\App\Models\User as AppModelsUser;
 

class UserController extends Controller
{
    //
public function register(Request $request)
{
$request->validate([
'name'=>'required |string|max:100',
'email'=>'required |string|email|max:200|unique:users,email',
'password'=>'required|string|min:8|confirmed',
'phone'=>'nullable|string|max:15|unique:users,phone',
]);

$user =ModelsUser::create([
'name'=>$request->name,
'email'=>$request->email,
'password'=>FacadesHash::make($request->password)

]);
Mail::to($user->email)->send(new WelcomeMail($user));

return response()->json(['message'=>'User Registered Successflly ',
'User'=>$user
],201);
}

public function login(Request $request)
{
$request->validate([
'email'=>'required |string|email',
'password'=>'required|string'
]);

if(!FacadesAuth::attempt($request->only('email','password')) )
return response()->json('the password or email not correct ',401);

$user =ModelsUser::where('email',$request->email)->firstorfail();
$token=$user->createToken('auth_Token')->plainTextToken;
return response()->json(['message'=>'Login  Successflly ',
'User'=>$user,
'Token'=>$token
],200);
}

public function logout(Request $request)
{
$request->user()->currentAccessToken()->delete();    

return response()->json(['message'=>'Logout  Successflly ']);


}


















    public function getProfile($id)
    {
        $profile=ModelsUser::find($id)->profile;
        return response()->json($profile,200);
    }
        public function getUserProfile($id)
    {
        $tasks=ModelsUser::findorfail($id)->tasks;
        return response()->json($tasks,200);
    }


    public function getUserTask($id)
    {

    $user=Task::findorfail($id)->user;
        return response()->json($user,200);
    }

    public function GetUser()
    {
    $userId=Auth::user()->id;
   $userData= ModelsUser::with('profile')->findorfail($userId);
return new UserResource($userData);
    }
        public function GetAllUsers()
    {

   $userData= ModelsUser::with('profile')->get();
return  UserResource::Collection($userData);
    }
}
