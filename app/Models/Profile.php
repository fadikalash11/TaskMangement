<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Profile extends Model
{
    use HasFactory;
    //
//protected $fillable=['user_id','phone','address','date_of_birth','bio'];
// replced to guraded 
protected $guarded=['id'];

public function user()
{
    return $this->BelongsTo(User::class);
}

}


