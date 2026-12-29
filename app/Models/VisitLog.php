<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VisitLog extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code', 'metadata', 'user_id', 'visit_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
