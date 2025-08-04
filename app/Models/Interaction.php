<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use OwenIt\Auditing\Contracts\Auditable;

class Interaction extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;

    use SoftDeletes;
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'category_id',
        'customer_id',
        'subject',
        'notes',
        'interaction_date',
        'is_followup',
        'pdf_path',
    ];

    protected $casts = [
        'notes' => 'array',
        'interaction_date' => 'datetime',
        'is_followup' => 'boolean',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    protected static function booted()
    {
        static::creating(function ($interaction) {
            if (!$interaction->id) {
                $interaction->id = (string) Str::uuid();
            }
        });
    }
}
