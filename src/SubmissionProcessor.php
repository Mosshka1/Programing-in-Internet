<?php
declare(strict_types=1);

namespace App;

final class SubmissionProcessor
{
    private const RATES = [
        'standard' => ['base' => 70,  'perKm' => 8],
        'same_day' => ['base' => 120, 'perKm' => 11],
        'urgent'   => ['base' => 180, 'perKm' => 15],
    ];

    public function __construct(
        private readonly array $allowedUrgencies,
        private readonly int $coefficientPercent,
    ) {}

    public function process(array $input): array
    {
        $errors = [];

        $old = [
            'recipient' => trim((string) ($input['recipient'] ?? '')),
            'distance'  => trim((string) ($input['distance'] ?? '')),
            'urgency'   => trim((string) ($input['urgency'] ?? '')),
            'date'      => trim((string) ($input['date'] ?? '')),
            'note'      => trim((string) ($input['note'] ?? '')),
        ];

        // одержувач
        if ($old['recipient'] === '') {
            $errors['recipient'] = 'Поле є обов’язковим.';
        } elseif (mb_strlen($old['recipient']) < 3 || mb_strlen($old['recipient']) > 80) {
            $errors['recipient'] = 'Довжина має бути від 3 до 80 символів.';
        }

        // відстань
        $rawDistance = $input['distance'] ?? null;
        $distance = filter_var($rawDistance, FILTER_VALIDATE_INT);
        if ($distance === false || $distance === null) {
            $errors['distance'] = 'Введіть ціле число.';
        } elseif ($distance < 1 || $distance > 80) {
            $errors['distance'] = 'Значення поза допустимими межами (1–80).';
        }

        // терміновість
        if (!in_array($old['urgency'], $this->allowedUrgencies, true)) {
            $errors['urgency'] = 'Оберіть допустиму терміновість.';
        }

        // дата
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $old['date']);
        if ($date === false || $date->format('Y-m-d') !== $old['date']) {
            $errors['date'] = 'Введіть коректну дату.';
        } else {
            $today = new \DateTimeImmutable('today');
            if ($date < $today) {
                $errors['date'] = 'Дата не може бути в минулому.';
            } elseif ($old['urgency'] === 'urgent') {
                $tomorrow = $today->modify('+1 day');
                if ($date > $tomorrow) {
                    $errors['date'] = 'Для urgent дозволена лише сьогоднішня або завтрашня дата.';
                }
            }
        }

        $note = $old['note'] !== '' ? $old['note'] : null;

        if ($errors !== []) {
            return ['submission' => null, 'errors' => $errors, 'old' => $old];
        }

        $rate = self::RATES[$old['urgency']];
        $cost = $rate['base'] + $distance * $rate['perKm'];

        if ($distance > 40) {
            $cost *= 0.95;
        }

        $cost *= $this->coefficientPercent / 100;
        $cost = (int) round($cost);

        $submission = new Submission(
            recipient: $old['recipient'],
            distance: $distance,
            urgency: $old['urgency'],
            date: $old['date'],
            note: $note,
            cost: $cost,
        );

        return ['submission' => $submission, 'errors' => [], 'old' => $old];
    }
}