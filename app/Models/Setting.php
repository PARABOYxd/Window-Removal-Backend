<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_phone',
        'contact_email',
        'contact_address',
        'whatsapp_number',
    ];

    public static function getSettings()
    {
        return self::first() ?? self::create([
            'contact_phone' => '',
            'contact_email' => '',
            'contact_address' => '',
            'whatsapp_number' => '',
        ]);
    }
}