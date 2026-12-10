<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProfileRequest;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
  
    public function index()
{
$profiles=Auth::user()->profile;
return response()->json($profiles,200);
}

public function store(StoreProfileRequest $request)
{
    $userId=Auth::user()->id;
    $validated=$request->validated();
    $validated['user_id']=$userId;
    if($request->hasFile('image'))
        {
            $path=$request->file('image')->store('my photo','public');
            $validated['image']=$path;
        }
    $profile=Profile::create($validated);
    return response()->json([
    'massage'=>' Profile created sussusy'    
    ,
    'profile'=>$profile],201);



}

public function show($id)
{
    $profile=Auth::user()->profile;
    abort_unless($profile && (int) $profile->id === (int) $id, 404);


return response()->json($profile,200);

}

public function update(StoreProfileRequest $request,$id)
{
    $profile=Auth::user()->profile;
    abort_unless($profile && (int) $profile->id === (int) $id, 404);

    $validatedData=$request->validated();
    $profile->update($validatedData);
    return response()->json($profile,200);




}


public function destroy($id)
{
$profile=Auth::user()->profile;
abort_unless($profile && (int) $profile->id === (int) $id, 404);

$profile->delete();
return response()->json(null,204);


}




}
