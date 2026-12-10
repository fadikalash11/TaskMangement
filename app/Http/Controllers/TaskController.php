<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TaskController extends Controller
{
  private function authenticatedUser(): User
  {
    $user = Auth::user();

    abort_unless($user instanceof User, 401);

    return $user;
  }

    // CRUD operations for Task model
// C Create
    public function store (StoreTaskRequest $request)
    {

    // this is mass assignment way to create,
    // for that we need to add fillable property in model 
    
    // $user=Auth::user(); to give me user data 

$user_id=$this->authenticatedUser()->id;
  $validatedData=$request->validated();
  $validatedData['user_id']=$user_id;  
$task=Task::create($validatedData);
return response()->json($task,201);

        
// this is direct way to create 
        // $task=new Task();
        // $task->title=$requset->title;
        // $task->description=$requset->description;
        // $task->priority=$requset->priority;
        // $task->save();
        // return response()->json($task,201);
    }

    // R Read 
    public function index()
    {
    //    Task::all();// not good 
    $tasks=$this->authenticatedUser()->tasks;
    return response()->json($tasks);
    }

    public function getAllTasks()
    {
      $tasks=Task::all();
          return response()->json($tasks);

    }
    public function getTasksByPriority()
    {
      $tasks=Auth::user()->tasks()->orderByRaw("FIELD(priority,'high','medium','low')")->get();
          return response()->json($tasks);

    }
        public function getAscendingTasks()
    {
      $tasks=Auth::user()->tasks()->orderByRaw("FIELD(priority,'low','medium','high')")->get();
          return response()->json($tasks);
        }


        public function getDescendingTasks()
    {
  
              $tasks=Auth::user()->tasks()->orderByRaw("FIELD(priority,'high','medium','low')")->get();
          return response()->json($tasks);
        }

    
    // U Update
       public function update (UpdateTaskRequest $request,$id)
    {
        $task=Task::findorFail($id);
        abort_unless((int) $task->user_id === (int) Auth::id(), 404);


        $validatedData=$request->validated();
        $task->update($validatedData);
        
        return response()->json($task,200);
    }

    public function show($id)
    {
        $task=$this->authenticatedUser()->tasks()->findOrFail($id);
return response()->json($task,200);
    }

    // D Delete
    public function destroy($id)
    {
try{
      $task=$this->authenticatedUser()->tasks()->findOrFail($id);
      $task->delete();
return response()->json(null,204);
    }
    catch(ModelNotFoundException $e){
        return response()->json(['error' => 'Task not found'], 404);
    }
    catch(Exception $e){
        return response()->json(['error' => 'something went wrong while deleting the task',
        'details' => $e->getMessage()], 404);
    }}

    public function addCategoryToTask(Request $request,$taskid)
    {
        $task=$this->authenticatedUser()->tasks()->findOrFail($taskid);
        $request->validate(['category_id' => 'required|exists:categories,id']);
        $task->categories()->syncWithoutDetaching([$request->category_id]);
return response()->json('category attach seccuuy ',200);
    }
  public function   getTaskCategories($taskid)
  {
$categories=$this->authenticatedUser()->tasks()->findOrFail($taskid)->categories;

return response()->json($categories,200);
  }

  public function getCategoriesTask($category_id)
  {
$task=Category::findOrFail($category_id)->tasks()
    ->where('user_id', Auth::id())->get();
return response()->json($task,200);



  }


  public function addToFavorites($taskid)
  {
  Task::findorfail($taskid);
$user_id=Auth::user()->favoriteTasks()->syncWithoutDetaching($taskid);
return response()->json('Task  added  to  favorites ',200);
  }
  public function RemoveFromFavorite($taskid)
  {
      Task::findorfail($taskid);
$user_id=Auth::user()->favoriteTasks()->detach($taskid);
return response()->json('Task has removed from favorites ',200);

  }
    public function getFavoriteTasks(Request $request)
  {
    $user=$request->user();

$favoritesTasks=$user->favoriteTasks()->get();
return response()->json($favoritesTasks,200);

  }
    
}
