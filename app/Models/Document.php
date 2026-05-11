<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'original_name',
        'file_path',
        'mime_type',
        'type',
        'notes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
