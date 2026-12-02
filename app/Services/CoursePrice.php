<?php

namespace App\Services;

/**
 * Цена конструктора — одна, без ранних мест. .env: KONSTRUKTOR_PRICE (по умолчанию 9990),
 * ссылка Kaspi — COURSE_PAY_URL_PRESALE (на 9 990, если задана) или COURSE_PAY_URL.
 */
class CoursePrice
{
    public static function amount(): int
    {
        return (int) config('course.konstruktor_price');
    }

    public static function text(): string
    {
        return number_format(self::amount(), 0, '', ' ').' ₸';
    }

    public static function line(): string
    {
        return self::text();
    }

    public static function payUrl(): string
    {
        return (string) (config('course.pay_url_presale') ?: config('telegram.pay_url'));
    }
}
