<?php

function responder(int $code, string $message, array $data = []): void
{
    http_response_code($code);

    $response = [
        'success' => $code >= 200 && $code < 300,
        'message' => $message,
    ];

    if (!empty($data)) {
        $response = array_merge($response, $data);
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}