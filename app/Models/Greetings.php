<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


    class Greetings extends Model
    {
        protected $fillable = ['title', 'message', 'from'];
    }

