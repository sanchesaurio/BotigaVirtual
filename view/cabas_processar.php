<?php
header('Content-Type: application/json');

echo json_encode([
    'ok' => $ok,
    'missatge' => $missatge,
    'quantitat' => $resum['quantitat'],
    'total' => number_format($resum['total'], 2, ',', '.') . ' €',
]);