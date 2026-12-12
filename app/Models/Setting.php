<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public const STATUSES = [
        'True',
        'False',
    ];

    protected $fillable = [
        'title',
        'keywords',
        'description',
        'company',
        'address',
        'phone',
        'email',
        'smtpserver',
        'smtpemail',
        'smtppassword',
        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'aboutus',
        'contact',
        'references',
        'status',
    ];

    protected $hidden = [
        'smtppassword',
    ];
}
