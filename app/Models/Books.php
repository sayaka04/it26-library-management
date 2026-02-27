<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    use HasFactory;

    protected $primaryKey = 'Book_ID';
    protected $table = 'Books';
    
    protected $fillable = [
        'Book_Title',
        'Author',
        'ISBN',
        'Published_Date',
        'DDC_Class',
        'Class_Number',
        'Available',
        'Copies',
        'Value',
        'created_at',
        'updated_at'
    ];
    
}
