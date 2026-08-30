<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\SubmissionProcessor;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$studentNumber = 23; // твій N
$variantNumber = 23; // твій варіант
$coefficientPercent = 100 + 5 * ($studentNumber % 5); // K = 115
$historyLimit = 3 + ($studentNumber % 4); // L = 6

session_start();
header("X-Student-Variant: {$studentNumber}-{$variantNumber}");

$allowedUrgencies = ['standard', 'same_day', 'urgent'];

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$errors = [];
$old = [
    'recipient' => '',
    'distance'  => '',
    'urgency'   => '',
    'date'      => '',
    'note'      => '',
];

$processor = new SubmissionProcessor($allowedUrgencies, $coefficientPercent);

if ($method === 'POST') {
    $result = $processor->process($_POST);
    $errors = $result['errors'];
    $old = $result['old'];

    if ($result['submission'] !== null) {
        $history = $_SESSION['submissions'] ?? [];
        $history[] = $result['submission']->toArray();
        $_SESSION['submissions'] = array_slice($history, -$historyLimit);

        header('Location: /?created=1', true, 303);
        exit;
    }
}

$history = $_SESSION['submissions'] ?? [];
$urgencyFilter = trim((string) ($_GET['urgency'] ?? ''));
if ($urgencyFilter !== '' && in_array($urgencyFilter, $allowedUrgencies, true)) {
    $history = array_values(array_filter(
        $history,
        static fn (array $row): bool => $row['urgency'] === $urgencyFilter,
    ));
}

require dirname(__DIR__) . '/views/form.php';
require dirname(__DIR__) . '/views/history.php';