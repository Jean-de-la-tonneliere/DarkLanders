
<?php

header('Content-Type: application/json; charset=utf-8');

$datasetPath = __DIR__ . '/../../assets/dataset.json';
$timezone = new DateTimeZone('Europe/Paris');

try {
    // Lock the file to prevent simultaneous updates
    $lockHandle = fopen($datasetPath . '.lock', 'c');
    if (!$lockHandle || !flock($lockHandle, LOCK_EX)) {
        throw new RuntimeException('Unable to lock dataset.');
    }

    // Read JSON file
    $json = file_get_contents($datasetPath);
    if ($json === false) {
        throw new RuntimeException('Unable to read dataset.');
    }

    $data = json_decode($json, true);
    if (!is_array($data) || !isset($data['concerts'])) {
        throw new RuntimeException('Invalid dataset JSON.');
    }

    // Initialize categories if necessary
    $data['concerts']['past'] ??= [];
    $data['concerts']['tocome'] ??= [];

    $today = new DateTimeImmutable('today', $timezone);

    foreach ($data['concerts']['tocome'] as $date => $details) {

        $concertDate = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $date,
            $timezone
        );

        if (
            !$concertDate ||
            $concertDate->format('Y-m-d') !== $date
        ) {
            continue;
        }

        // Move concerts whose date has passed
        if ($concertDate < $today) {
            $data['concerts']['past'][$date] = $details;
            unset($data['concerts']['tocome'][$date]);
        }
    }

    // Save updated JSON
    $updatedJson = json_encode(
        $data,
        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    if ($updatedJson === false ||
        file_put_contents($datasetPath, $updatedJson) === false) {
        throw new RuntimeException('Unable to save dataset.');
    }

    flock($lockHandle, LOCK_UN);
    fclose($lockHandle);

    echo $updatedJson;

} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode([
        'error' => 'Unable to update concert dataset.'
    ]);
}
