<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\Hasfactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use Hasfactory;
    protected $fillable  = ['title', 'description'];
}
