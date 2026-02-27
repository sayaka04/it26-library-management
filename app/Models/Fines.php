<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fines extends Model
{
    use HasFactory;

    protected $primaryKey = 'Fine_ID'; // Changed primary key name
    protected $table = 'Fines'; // Adjusted table name to match MySQL table name

    protected $fillable = [
        'Transaction_ID',
        'Reason',
        'Amount',
        'Paid',
        'created_at',
        'updated_at'
    ];
}
