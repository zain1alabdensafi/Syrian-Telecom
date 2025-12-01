<?php

namespace App\Enums;

enum SubSectionTitleEnum: string
{
    case VISION_MISSION = 'VisionMission';
    case HR = 'HR';
    case ACTIVITIES = 'Activities';
    case SOCIAL_RESPONSIBILITY = 'SocialResponsibility';
    case FAQS = 'FAQS';
    case CUSTOMER_SERVICE_CENTERS = 'CustomerServiceCenters';
    case IMPORTANT_NUMBERS = 'ImportantNumbers';
    case PRESS_RELEASES = 'PressReleases';
    case MEDIA_INTERVIEWS = 'MediaInterviews';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
//قشم 1
