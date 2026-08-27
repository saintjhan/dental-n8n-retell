<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;
use libphonenumber\NumberParseException;
use libphonenumber\PhoneNumberFormat;
use libphonenumber\PhoneNumberUtil;

class PhoneNormalizer
{
    /**
     * Parses a phone number as entered by a patient (any local format:
     * "09774072532", "(0977) 407-2532", "+63 977 407 2532", "07911 123456"
     * for a UK patient, etc.) using the given ISO 3166-1 alpha-2 country
     * code as a hint, and returns it in E.164 format ("+639774072532").
     *
     * Storing everything in E.164 means every downstream consumer (n8n's
     * Vonage node, any future SMS/voice provider) never has to guess a
     * country from digit patterns — the number is already unambiguous.
     */
    public static function toE164(string $rawPhone, string $countryCode): string
    {
        $countryCode = strtoupper($countryCode);
        $util = PhoneNumberUtil::getInstance();

        try {
            $parsed = $util->parse($rawPhone, $countryCode);
        } catch (NumberParseException $e) {
            throw ValidationException::withMessages([
                'phone' => "Couldn't parse \"{$rawPhone}\" as a valid phone number for country {$countryCode}.",
            ]);
        }

        if (!$util->isValidNumber($parsed)) {
            throw ValidationException::withMessages([
                'phone' => "\"{$rawPhone}\" isn't a valid phone number for country {$countryCode}.",
            ]);
        }

        return $util->format($parsed, PhoneNumberFormat::E164);
    }
}
