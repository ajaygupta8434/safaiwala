<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestModel extends Model
{
    use HasFactory;
      // Apne table ka naam specify karo
    protected $table = 'request';

    // Mass assignment ke liye fields allow karo
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
    ];
}
