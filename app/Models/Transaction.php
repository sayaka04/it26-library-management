<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $primaryKey = 'Transaction_ID';
    protected $table = 'Transaction'; // Adjusted table name to match MySQL table name

    protected $fillable = [
        'User_ID',
        'Book_ID',
        'Borrow_Date',
        'Return_Date',
        'Approved',
        'Returned',
        'created_at',
        'updated_at'
    ];
}
