<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use OwenIt\Auditing\Contracts\Auditable;

class Category extends Model implements Auditable
{
    use SoftDeletes, \OwenIt\Auditing\Auditable;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'name',
    ];

    public function interactions()
    {
        return $this->hasMany(Interaction::class);
    }

    protected static function booted()
    {
        static::creating(function ($category) {
            if (!$category->id) {
                $category->id = (string) Str::uuid();
            }
        });
    }
}
