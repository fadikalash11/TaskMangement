<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Task extends Model
{
use HasFactory;
    //
    protected $guarded = [];
    protected $primarykey='id';


    public function user() 
    {
return $this->belongsTo(User::class);
    }        
       public function categories() 
    {
return $this->belongsToMany(Category::class,'categort_task');
    }  
      public function favoriteByUser()
    {
        return $this->belongsToMany(User::class,'favorites')->get();
    }
}
