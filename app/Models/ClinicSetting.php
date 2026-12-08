<?php

namespace App\Models;

use App\Support\CountryProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicSetting extends Model
{
    use HasFactory;
    protected $guarded = [];

    public static function getMasterSettings()
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'clinic_name' => config('branding.name', 'Fertility Clinic Suite'),
                'art_reg_no' => 'ART-' . CountryProfile::code() . '-2026-0894',
                'director_name' => 'Dr. Elena Vance, MD (Reprod. Endo)',
                'incubator_temp' => '37.0°C (6% CO2, 5% O2)',
                'ln2_alarm' => 'Liquid Level < 15 cm',
                'contact_phone' => CountryProfile::phone(),
                'contact_email' => CountryProfile::brandEmail(),
                'clinic_address' => CountryProfile::fullAddress(),
            ]
        );
    }
}

