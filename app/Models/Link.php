<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    use HasFactory;

    protected $fillable = ['token',
    'phone',
    'otp',
    'expires_at',
    'is_used',
    'user_id'
];

protected $casts = [
    'is_used' => 'boolean',
    'expires_at' => 'datetime',
    'used_at' => 'datetime',
];


public function beneficiary()
{
    return $this->hasOne(Beneficiary::class);
}

}
