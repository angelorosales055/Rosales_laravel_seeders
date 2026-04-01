<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // <-- Add this import at the top
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory; // <-- Add this inside the class

    // If you plan on inserting data like we are, it's good practice to add this too:
    protected $fillable = ['name', 'email', 'age']; 
}