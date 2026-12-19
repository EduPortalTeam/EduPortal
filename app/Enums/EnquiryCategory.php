<?php

namespace App\Enums;

enum EnquiryCategory: string
{
    case SchoolEnquiry = 'school_enquiry';
    case ListSchool = 'list_school';
    case Admission = 'admission';
    case General = 'general';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::SchoolEnquiry => 'School Enquiry',
            self::ListSchool => 'List My School',
            self::Admission => 'Admission Enquiry',
            self::General => 'General Question',
            self::Other => 'Other',
        };
    }

    /**
     * @return array<string, string> value => label
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
