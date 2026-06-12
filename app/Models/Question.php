<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['name', 'email', 'question', 'status', 'answer', 'answered_by', 'answered_at'];
}
