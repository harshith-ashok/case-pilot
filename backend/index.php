<?php

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input["prompt"])) {
    echo json_encode(["error" => "Prompt required"]);
    exit;
}

$data = [
    "model" => "phi3:mini",
    "prompt" => $input["prompt"],
    "stream" => false
];

$ch = curl_init("http://localhost:11434/api/generate");

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);

if ($response === false) {
    echo json_encode([
        "error" => curl_error($ch)
    ]);
    exit;
}

$result = json_decode($response, true);

echo json_encode([
    "reply" => $result["response"] ?? null
]);
