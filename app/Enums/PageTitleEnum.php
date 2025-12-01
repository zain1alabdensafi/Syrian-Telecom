<?php

namespace App\Enums;

enum PageTitleEnum: string
{
    case SYRIAN_TELECOM = 'SyrianTelecom';
    case PERSONAL = 'Personal';
    case BUSINESS = 'Business';
    case CITIZEN_SERVICE_CENTER = 'CitizenServiceCenter';

    case ABOUT = 'about';
    case CONTACT = 'contact';
    case TERMS = 'terms';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

