<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'category',
        'icon',
        'default_filters',
        'status',
    ];

    protected $casts = [
        'default_filters' => 'array',
    ];

    public function exports()
    {
        return $this->hasMany(ReportExport::class, 'report_slug', 'slug');
    }
}
