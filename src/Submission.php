<?php
declare(strict_types=1);

namespace App;

final readonly class Submission
{
    public function __construct(
        public string $recipient,
        public int $distance,
        public string $urgency,
        public string $date,
        public ?string $note,
        public int $cost,
    ) {}

    public function toArray(): array
    {
        return [
            'recipient' => $this->recipient,
            'distance'  => $this->distance,
            'urgency'   => $this->urgency,
            'date'      => $this->date,
            'note'      => $this->note,
            'cost'      => $this->cost,
        ];
    }
}