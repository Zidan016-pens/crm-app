<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use OwenIt\Auditing\Contracts\Auditable;


class Customer extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    use SoftDeletes;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'name',
        'number',
        'email',
        'address',
        'company',
        'extra_info',
        'is_active',
    ];

    protected $casts = [
        'extra_info' => 'array',
        'is_active' => 'boolean',
    ];

    public function interactions()
    {
        return $this->hasMany(Interaction::class);
    }

    protected static function booted()
    {
        static::creating(function ($customer) {
            if (!$customer->id) {
                $customer->id = (string) Str::uuid();
            }
        });
    }
}
