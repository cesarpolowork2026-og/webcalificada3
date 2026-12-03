<?php
// API: devuelve en JSON el factorial de un número
// Ejemplo: /api?n=5

$n = isset($_GET['n']) ? (int) $_GET['n'] : 5;

header('Content-Type: application/json');

if ($n < 0) {
    echo json_encode(['numero' => $n, 'factorial' => 'indefinido']);
    exit;
}

if ($n > 20) {
    http_response_code(400);
    echo json_encode(['error' => 'El número debe ser menor o igual a 20']);
    exit;
}

$factorial = 1;
for ($i = 2; $i <= $n; $i++) {
    $factorial *= $i;
}

echo json_encode([
    'numero'    => $n,
    'factorial' => $factorial,
]);
