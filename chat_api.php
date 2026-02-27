<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$input = json_decode(file_get_contents("php://input"), true);
$userMessage = $input["message"] ?? "";

/* 🔑 حط مفتاح OpenAI هون */
$apiKey = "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";

$data = [
    "model" => "gpt-4o-mini",
    "messages" => [
        [
            "role" => "system",
            "content" => "أنت مساعد طبي. تعطي معلومات عامة فقط ولا تعطي تشخيص نهائي. دائماً انصح بمراجعة طبيب."
        ],
        [
            "role" => "user",
            "content" => $userMessage
        ]
    ]
];

$ch = curl_init("https://api.openai.com/v1/chat/completions");
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer $apiKey"
    ],
    CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$reply = $result["choices"][0]["message"]["content"] ?? "صار خطأ، حاول مرة ثانية.";

echo json_encode(["reply" => $reply]);