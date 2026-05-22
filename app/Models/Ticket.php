<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_id',
        'title_mm',
        'body_mm',
        'status',
        'webhook_response',
    ];
}
