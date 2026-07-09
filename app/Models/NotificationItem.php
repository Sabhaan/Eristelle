<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationItem extends Model
{
    protected $table = 'notification_items';

    protected $fillable = ['type', 'text', 'date', 'read'];

    protected function casts(): array
    {
        return ['date' => 'date', 'read' => 'boolean'];
    }
}
