<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

try {
    $pdo = new PDO('sqlite:/var/lib/louisesalsbury/pharmacy_quiz.sqlite', null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $rows = $pdo->query("SELECT id,generic_name,drug_class FROM drugs WHERE active=1 AND is_top_100=1 ORDER BY random() LIMIT 10")->fetchAll();
    $classes = $pdo->query("SELECT DISTINCT drug_class FROM drugs WHERE active=1 AND drug_class<>''")->fetchAll(PDO::FETCH_COLUMN);
    if (count($rows) !== 10 || count($classes) < 4) throw new RuntimeException('Not enough quiz data');

    $questions = [];
    foreach ($rows as $row) {
        $wrong = array_values(array_filter($classes, fn($c) => strcasecmp((string)$c, (string)$row['drug_class']) !== 0));
        shuffle($wrong);
        $options = array_slice($wrong, 0, 3);
        $options[] = $row['drug_class'];
        shuffle($options);
        $questions[] = [
            'id' => (int)$row['id'],
            'drug' => $row['generic_name'],
            'answer' => $row['drug_class'],
            'options' => $options,
        ];
    }
    echo json_encode(['ok'=>true, 'questions'=>$questions], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok'=>false, 'error'=>'Quiz unavailable']);
}
