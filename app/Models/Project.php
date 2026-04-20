<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'owner_id'])]
class Project extends Model
{
    use HasFactory;

    public $timestamps = false;

    // Project owner (user)
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // All tasks in project
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
