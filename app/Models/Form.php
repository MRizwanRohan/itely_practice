<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'service_id',
        'status',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function fields()
    {
        return $this->hasMany(FormField::class)->orderBy('order_index');
    }

    public function submissions()
    {
        return $this->hasMany(FormSubmission::class);
    }
}
