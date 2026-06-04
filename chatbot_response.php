

<?php

$question = $_GET['question'] ?? '';

if (empty($question)) {
    die("Question vide !");
}

/*
🔑 API KEY تاع OpenRouter
*/
$apiKey = "API KEY ";

/*
🤖 Endpoint
*/
$url = "https://openrouter.ai/api/v1/chat/completions";

/*
🧠 Prompt ذكي متعدد اللغات
*/
$data = [
    "model" => "openai/gpt-3.5-turbo",
    "messages" => [
        [
            "role" => "system",
            "content" => "You are a medical assistant for a laboratory website. 
You understand and respond in French and Arabic (including Algerian Darija). 
Always reply in the same language used by the user. 
Be clear, simple, and medically safe."
        ],
        [
            "role" => "user",
            "content" => $question
        ]
    ]
];

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $apiKey
]);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    die("CURL Error: " . curl_error($ch));
}

curl_close($ch);

$result = json_decode($response, true);

/*
💬 Output
*/
if (isset($result['choices'][0]['message']['content'])) {
    echo nl2br($result['choices'][0]['message']['content']);
} else {
    echo "<pre>";
    print_r($result);
    echo "</pre>";
}

?>