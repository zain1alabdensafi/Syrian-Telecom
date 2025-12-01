<?php

namespace App\Enums;

enum SectionTitleEnum: string
{
    case ABOUT_US = 'AboutUs';
    case ADVERTISEMENTS = 'Advertisments';
    case CUSTOMER_SERVICES = 'CustomerServices';
    case MEDIA_CENTER = 'MediaCenter';
    case ELECTRONIC_SERVICES = 'ElectronicServices';
    case FIXED_PHONE_SERVICES = 'FixedPhoneServices';
    case FIXED_PHONE_MINUTE_FEES = 'FixedPhoneMinuteFees';
    case LANDLINE_FEATURES = 'LandlineFeatures';
    case INTERNET_SERVICE = 'InternetService';
    case IT_SERVICES = 'ITServices';
    case BUSINESS_FEATURES = 'BusinessFeatures';
    case LEASED_CIRCUITS = 'LeasedCircuits';
    case OTHER_SERVICES = 'OtherServices';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
