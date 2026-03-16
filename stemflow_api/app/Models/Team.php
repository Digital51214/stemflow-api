<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

   protected $fillable = [
    'name', 
    'year', 
    'description', 
    'icon', 
    'invite_code', 
    'creator_id',
    'total_budget',  
    'materials_spent'  
];
}