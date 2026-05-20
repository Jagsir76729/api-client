<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApiRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
       'method',
       'url',
       'headers',
       'body',
       'response',
       'status_code',
       'response_time',
       'success',
       'message'
    ];

    protected $casts = [
    'headers' => 'array',
    'body' => 'array',
    'response' => 'array',
    'success' => 'boolean',
];
}
