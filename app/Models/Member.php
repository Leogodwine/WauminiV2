<?php
// File: app/Models/Member.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'full_name',
        'email',
        'phone_number',
        'date_of_birth',
        'gender',
        'nida_number',
        'tribe',
        'other_tribe',
        'region',
        'district',
        'ward',
        'street',
        'address',
        'living_with_family',
        'family_relationship',
        'profile_picture',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Generate a unique member ID
     * Format: YYYY + random alphanumeric (5 chars) + -WL
     * Example: 2025A3B7C-WL
     */
    public static function generateMemberId()
    {
        do {
            $year = date('Y');
            $randomPart = '';
            
            // Generate 5 random alphanumeric characters
            $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            for ($i = 0; $i < 5; $i++) {
                $randomPart .= $characters[rand(0, strlen($characters) - 1)];
            }
            
            $memberId = $year . $randomPart . '-WL';
            
        } while (self::where('member_id', $memberId)->exists());
        
        return $memberId;
    }
}