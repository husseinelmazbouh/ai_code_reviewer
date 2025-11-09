<?php
header('Content-Type: application/json');

function ai_service_text($code, $filename = 'text_input') {

$apiKey = '';
$apiUrl = 'https://api.openai.com/v1/chat/completions';


$prompt = "You are a code reviewer. Return ONLY a JSON array of objects with:
- severity: 'High', 'Medium', or 'Low'
- file: $filename
- issue: problem identified
- line: line number (or 'N/A')
- suggestion: concrete remediation step
Code:
$code";


$data = json_encode([
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'system', 'content' => 'You are a professional code reviewer.'],
        ['role' => 'user', 'content' => $prompt]
    ],
    'max_tokens' => 500
]);

$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: ' . 'Bearer ' . $apiKey
]);
$response = curl_exec($ch);
curl_close($ch);

if (!$response) {
    return [[
        "file" => $filename,
        "severity" => "Unknown",
        "issue" => "there is no response",
        "line" => "N/A",
        "suggestion" => ""
    ]];
}
$responseData = json_decode($response, true);

if (isset($responseData['choices'][0]['message']['content'])) {
    $aiText = $responseData['choices'][0]['message']['content'];
} else {
    $aiText = '';
}

if ($aiText) {
    $aiText = str_replace(['```json', '```'], '', $aiText);
    $aiText = trim($aiText);
} else {
    $aiText = '';
}


$reviews = json_decode($aiText, true);

if (!$reviews || !is_array($reviews)) {
    $reviews = [[
        "file" => $filename,
        "severity" => "Unknown",
        "issue" => "response is not in json",
        "line" => "N/A",
        "suggestion" => $aiText
    ]];
}

return $reviews;
}
//get text from frontend

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['code'])) {
        $code = $_POST['code'];
    } else {
        $code = '';
    }

$response = ai_service_text($code);

echo json_encode(["message" => "success", "response" => $response]);
exit;
} else {
    echo json_encode(["message" => "invalid request", "response" => []]);
    exit;
}

?>