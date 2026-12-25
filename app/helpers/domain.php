<?php
/**
 * Предметная область: фитнес-клуб (расчёт дней до окончания абонемента).
 */

/** Виды абонементов: код => [название, срок в днях, цена, ₽] */
const MEMBERSHIP_PLANS = [
    'month'   => ['Месяц',        30,  3000],
    'quarter' => ['3 месяца',     90,  7500],
    'half'    => ['Полгода',      180, 13000],
    'year'    => ['Год',          365, 22000],
];

/** Сколько дней до конца абонемента считается "скоро закончится" */
const EXPIRING_DAYS = 7;

/** Разбор даты формата Y-m-d; при ошибке возвращает null */
function parse_date(string $value): ?DateTimeImmutable
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if ($date === false || ($errors && ($errors['warning_count'] || $errors['error_count']))) {
        return null;
    }
    return $date;
}

function plan_label(string $plan): string
{
    return MEMBERSHIP_PLANS[$plan][0] ?? $plan;
}

/** Дата окончания абонемента: дата начала + срок (включительно последний день) */
function calc_end_date(DateTimeImmutable $start, string $plan): DateTimeImmutable
{
    $days = MEMBERSHIP_PLANS[$plan][1] ?? 30;
    return $start->modify('+' . ($days - 1) . ' days');
}

/**
 * Сколько дней осталось до окончания абонемента (включая сегодняшний день).
 * Если абонемент закончился - 0.
 */
function days_left(?string $endDate, ?string $today = null): int
{
    if ($endDate === null || $endDate === '') {
        return 0;
    }
    $end = new DateTimeImmutable($endDate);
    $now = new DateTimeImmutable($today ?? 'today');
    return $end >= $now ? (int)$now->diff($end)->days + 1 : 0;
}

/** Статус абонемента: active (идёт), upcoming (ещё не начался), expired (закончился) */
function membership_status(string $startDate, string $endDate, ?string $today = null): string
{
    $today ??= date('Y-m-d');
    if ($endDate < $today) {
        return 'expired';
    }
    return $startDate > $today ? 'upcoming' : 'active';
}

function money(float|int|string $value): string
{
    return number_format((float)$value, 0, ',', ' ') . ' ₽';
}
