<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WeclomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeekDayController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;





    // manual CRUD 
    // Route::post('/tasks',[TaskController::class,'store']);
    // Route::get('gettasks',[TaskController::class,'index']);
    //  Route::put('/tasks/{id}',[TaskController::class,'update']);
    //  Route::get('/tasks/{id}',[TaskController::class,'show']);
    //  Route::delete('/tasks/{id}',[TaskController::class,'destroy']);

    /// repleced to auto CRUD with apiREcourse 
    
         Route::post('/register',[UserController::class ,'register']);
        Route::post('/login',[UserController::class ,'login']);
        Route::post('/logout',[UserController::class ,'logout'])->middleware('auth:sanctum');


     Route::middleware('auth:sanctum')->group(function(){
       


     Route::prefix('profile')->group(function(){
     
     Route::post('',[ProfileController::class,'store']);
     //Route::get('/getprofiles',[ProfileController::class,'index']);
     Route::get('/{id}',[ProfileController::class,'show']);
     Route::put('/{id}',[ProfileController::class,'update']);
     Route::delete('/{id}',[ProfileController::class,'destroy']);
     
     });

     Route::get('/user/{id}/profile',[UserController::class,'getProfile']);
     Route::get('/user/{id}/tasks',[UserController::class,'getUserProfile']);
     Route::get('userdata',[UserController::class,'GetUser']);
          Route::get('users',[UserController::class,'GetAllUsers']);



     
     
     
     Route::apiResource('tasks',TaskController::class);
      Route::get('task/all',[TaskController::class,'getAllTasks'])->middleware('CheckUser');
      Route::get('task/ordered',[TaskController::class,'getTasksByPriority']);
      Route::get('task/Ascending',[TaskController::class,'getAscendingTasks']);
     Route::get('task/Descending',[TaskController::class,'getDescendingTasks']);


      
      Route::post('task/{id}/favorite',[TaskController::class,'addToFavorites']);
      Route::delete('task/{id}/favorite',[TaskController::class,'RemoveFromFavorite']);
      Route::get('task/favorites',[TaskController::class,'getFavoriteTasks']);
 


     Route::get('/task/{id}/user',[UserController::class,'getUserTask']);
     Route::post('tasks/{taskid}/categories',[TaskController::class,'addCategoryToTask']);
     Route::get('category/{categoryid}/tasks',[TaskController::class,'getCategoriesTask']);
     


     });


     // Auth
     
