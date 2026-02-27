<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookmark extends Model
{
    use HasFactory;

    protected $primaryKey = 'Bookmark_ID';
    protected $table = 'Bookmark'; // Adjusted table name to match MySQL table name

    protected $fillable = [
        'User_ID',
        'Book_ID',
        'created_at',
        'updated_at'
    ];

}
