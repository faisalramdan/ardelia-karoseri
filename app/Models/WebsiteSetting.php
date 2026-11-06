<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\HasUserTracking;

class WebsiteSetting extends Model
{
    use HasUserTracking;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'description',
        'address',
        'website_logo',
        'footer_logo',
        'favicon',
        'created_by',
        'updated_by',
    ];
}