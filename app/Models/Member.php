<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Borrowing;

class Member extends Model
{
    protected $fillable = ['name']; 
    public function borrowings()
    {
    return $this->hasMany(Borrowing::class);
    }
}