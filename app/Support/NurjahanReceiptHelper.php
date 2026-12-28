<?php

namespace App\Support;

use Carbon\Carbon;

class NurjahanReceiptHelper
{
    public const DEFAULT_NAME = 'মেসার্স নুরজাহান এন্টারপ্রাইজ';
    public const DEFAULT_PROPRIETOR = 'প্রোঃ আলহাজ্ব আবুল কাশেম';
    public const DEFAULT_PHONES = '01831-766350, 01815-182161, 01748-289424';
    public const DEFAULT_ADDRESS = 'হারিছ চৌধুরী বাজার, সুবর্ণচর, নোয়াখালী।';
    public const DEFAULT_DISTRIBUTORS = [
        'এ.সি.আই ক্রপ কেয়ার লিঃ',
        'বায়ার ক্রপ সায়েন্স লিঃ',
        'পেট্রোকেম বাংলাদেশ লিঃ',
        'সেতু কর্পোরেশন লিঃ',
        'ইস্পাহানী এগ্রো লিঃ',
        'একমি পেস্টিসাইড লিঃ',
    ];

    /**
     * Extract normalized business, customer, date, and totals metadata from $receipt_details.
     */
    public static function meta(object $r): array
    {
        $title = self::dedupeShopName($r);
        $proprietor = trim((string) ($r->sub_heading_line1 ?? '')) ?: self::DEFAULT_PROPRIETOR;

        $phonesRaw = trim((string) ($r->sub_heading_line2 ?? ''));
        if ($phonesRaw === '') {
            $contactText = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', (string) ($r->contact ?? ''))));
            $contactText = preg_replace('/^(মোবাইল|Mobile)\s*:\s*/iu', '', $contactText);
            $contactText = trim((string) $contactText);
            // If business location stores the 2 primary numbers, include all 3 printed numbers unless customized
            if ($contactText === '' || str_contains($contactText, '01831-766350')) {
                $phonesRaw = self::DEFAULT_PHONES;
            } else {
                $phonesRaw = $contactText;
            }
        }

        $addressRaw = trim(strip_tags((string) ($r->address ?? '')));
        if (
            $addressRaw === '' ||
            stripos($addressRaw, 'Harish Chowdhury') !== false ||
            stripos($addressRaw, 'Subarnachar') !== false
        ) {
            $address = self::DEFAULT_ADDRESS;
        } else {
            $address = $addressRaw;
        }

        $distLine = trim((string) ($r->sub_heading_line3 ?? ''));
        if ($distLine !== '') {
            $distributors = array_values(array_filter(array_map('trim', preg_split('/[|,]+/', $distLine))));
        } else {
            $distributors = self::DEFAULT_DISTRIBUTORS;
        }

        $customerName = trim((string) ($r->customer_name ?? ''));
        if ($customerName === '') {
            $customerName = 'Walk-in Customer';
        }

        $customerAddress = self::extractCustomerAddress($r);
        $dateParts = self::parseDateParts($r);
        $inWords = trim((string) ($r->total_in_words ?? ''));
        if ($inWords === '' && isset($r->total_unformatted)) {
            $inWords = self::banglaTakaWords((float) $r->total_unformatted);
        }

        return [
            'title' => $title,
            'proprietor' => $proprietor,
            'phones' => $phonesRaw,
            'address' => $address,
            'distributors' => $distributors,
            'date_parts' => $dateParts,
            'customer_name' => $customerName,
            'customer_address' => $customerAddress,
            'in_words' => $inWords,
            'heading' => trim(strip_tags((string) ($r->invoice_heading ?? ''))) ?: 'ক্যাশ মেমো',
        ];
    }

    protected static function dedupeShopName(object $r): string
    {
        $b = trim((string) ($r->business_name ?? ''));
        $l = trim((string) ($r->location_name ?? ''));
        if ($b !== '' && $l !== '' && mb_strtolower($b) === mb_strtolower($l)) {
            return $b;
        }
        $display = trim((string) ($r->display_name ?? ''));
        if ($display !== '') {
            $parts = array_values(array_unique(array_filter(array_map('trim', explode(',', $display)))));
            if (! empty($parts)) {
                return implode(', ', $parts);
            }
        }
        return self::DEFAULT_NAME;
    }

    protected static function extractCustomerAddress(object $r): string
    {
        $raw = (string) ($r->customer_info_address ?? $r->customer_info ?? '');
        $plain = trim(strip_tags(str_replace(['<br>', '<br/>', '<br />'], ', ', $raw)));
        $plain = preg_replace('/\s*,\s*,+/', ', ', $plain);
        $plain = trim((string) $plain, " \t\n\r\0\x0B,");
        $mobile = trim((string) ($r->customer_mobile ?? ''));
        if ($plain === '' && $mobile !== '') {
            return 'মোবাইল: '.$mobile;
        }
        if ($mobile !== '' && ! str_contains($plain, $mobile)) {
            return $plain.' · '.$mobile;
        }
        return $plain;
    }

    protected static function parseDateParts(object $r): array
    {
        $rawDate = trim((string) ($r->transaction_date ?? ''));
        if ($rawDate !== '') {
            try {
                $dt = Carbon::parse($rawDate);
                return [
                    'day' => $dt->format('d'),
                    'month' => $dt->format('m'),
                    'year' => $dt->format('Y'),
                    'formatted' => $dt->format('d/m/Y'),
                ];
            } catch (\Throwable $e) {
                // fallback below
            }
        }
        $invDate = trim((string) ($r->invoice_date ?? ''));
        return [
            'day' => '',
            'month' => '',
            'year' => '',
            'formatted' => $invDate,
        ];
    }

    /**
     * Convert numeric amount cleanly into Bangla Taka words (South Asian grouping).
     */
    public static function banglaTakaWords(float $amount): string
    {
        $whole = (int) floor(abs($amount));
        $poisha = (int) round((abs($amount) - $whole) * 100);
        if ($whole === 0 && $poisha === 0) {
            return 'শূন্য টাকা মাত্র';
        }

        $words = [
            0 => 'শূন্য', 1 => 'এক', 2 => 'দুই', 3 => 'তিন', 4 => 'চার', 5 => 'পাঁচ', 6 => 'ছয়', 7 => 'সাত', 8 => 'আট', 9 => 'নয়',
            10 => 'দশ', 11 => 'এগারো', 12 => 'বারো', 13 => 'তেরো', 14 => 'চৌদ্দ', 15 => 'পনেরো', 16 => 'ষোল', 17 => 'সতেরো', 18 => 'আঠারো', 19 => 'উনিশ',
            20 => 'বিশ', 21 => 'একুশ', 22 => 'বাইশ', 23 => 'তেইশ', 24 => 'চব্বিশ', 25 => 'পঁচিশ', 26 => 'ছাব্বিশ', 27 => 'সাতাশ', 28 => 'আটাশ', 29 => 'উনত্রিশ',
            30 => 'ত্রিশ', 31 => 'একত্রিশ', 32 => 'বত্রিশ', 33 => 'তেত্রিশ', 34 => 'চৌত্রিশ', 35 => 'পঁয়ত্রিশ', 36 => 'ছত্রিশ', 37 => 'সাঁইত্রিশ', 38 => 'আটত্রিশ', 39 => 'উনচল্লিশ',
            40 => 'চল্লিশ', 41 => 'একচল্লিশ', 42 => 'বিয়াল্লিশ', 43 => 'তেতাল্লিশ', 44 => 'চুয়াল্লিশ', 45 => 'পঁয়তাল্লিশ', 46 => 'ছেচল্লিশ', 47 => 'সাতচল্লিশ', 48 => 'আটচল্লিশ', 49 => 'উনপঞ্চাশ',
            50 => 'পঞ্চাশ', 51 => 'একান্ন', 52 => 'বায়ান্ন', 53 => 'তিপ্পান্ন', 54 => 'চুয়ান্ন', 55 => 'পঞ্চান্ন', 56 => 'ছাপ্পান্ন', 57 => 'সাতান্ন', 58 => 'আটান্ন', 59 => 'উনষাট',
            60 => 'ষাট', 61 => 'একষট্টি', 62 => 'বাষট্টি', 63 => 'তেষট্টি', 64 => 'চৌষট্টি', 65 => 'পঁয়ষট্টি', 66 => 'ছেষট্টি', 67 => 'সাতষট্টি', 68 => 'আটষট্টি', 69 => 'উনসত্তর',
            70 => 'সত্তর', 71 => 'একাত্তর', 72 => 'বাহাত্তর', 73 => 'তিয়াত্তর', 74 => 'চুয়াত্তর', 75 => 'পঁচাত্তর', 76 => 'ছিয়াত্তর', 77 => 'সাতাত্তর', 78 => 'আটাত্তর', 79 => 'উনআশি',
            80 => 'আশি', 81 => 'একাশি', 82 => 'বিরাশি', 83 => 'তিরাশি', 84 => 'চুরাশি', 85 => 'পঁচাশি', 86 => 'ছিয়াশি', 87 => 'সাতাশি', 88 => 'আটাশি', 89 => 'উননব্বই',
            90 => 'নব্বই', 91 => 'একানব্বই', 92 => 'বিরানব্বই', 93 => 'তিরানব্বই', 94 => 'চুরানব্বই', 95 => 'পঁচানব্বই', 96 => 'ছিয়ানব্বই', 97 => 'সাতানব্বই', 98 => 'আটানব্বই', 99 => 'নিরানব্বই',
        ];

        $convert = function (int $n) use (&$convert, $words): string {
            if ($n === 0) {
                return '';
            }
            $parts = [];
            if ($n >= 10000000) {
                $parts[] = $convert((int) intdiv($n, 10000000)).' কোটি';
                $n %= 10000000;
            }
            if ($n >= 100000) {
                $parts[] = ($words[(int) intdiv($n, 100000)] ?? $convert((int) intdiv($n, 100000))).' লক্ষ';
                $n %= 100000;
            }
            if ($n >= 1000) {
                $parts[] = ($words[(int) intdiv($n, 1000)] ?? $convert((int) intdiv($n, 1000))).' হাজার';
                $n %= 1000;
            }
            if ($n >= 100) {
                $parts[] = ($words[(int) intdiv($n, 100)] ?? $convert((int) intdiv($n, 100))).' শত';
                $n %= 100;
            }
            if ($n > 0) {
                $parts[] = $words[$n] ?? (string) $n;
            }
            return implode(' ', array_filter($parts));
        };

        $text = $whole > 0 ? $convert($whole).' টাকা' : '';
        if ($poisha > 0) {
            $text .= ($text !== '' ? ' ' : '').($words[$poisha] ?? (string) $poisha).' পয়সা';
        }
        return trim($text).' মাত্র';
    }
}
