<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;

    protected $primaryKey = 'Archive_ID';
    protected $table = 'Archive'; // Adjusted table name to match MySQL table name

    protected $fillable = [
        'Book_ID',
        'created_at',
        'updated_at'
    ];
}
