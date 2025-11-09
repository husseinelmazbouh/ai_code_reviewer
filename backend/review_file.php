<?php
header('Content-Type: application/json');
function ai_service_file($file, $filename = 'unknown_file') {

$apiKey = '';
$apiUrl = 'https://api.openai.com/v1/chat/completions';

$code = file_get_contents($file['tmp_name']);
//check if file exist
if (isset($file['name'])) {
    $filename = $file['name'];
} else {
    $filename = $filename; 
}
//message to send to gpt model
$prompt = "You are a code reviewer. Return ONLY a JSON array of objects with:
- severity: choose one of these ONLY: 'high', 'medium', or 'low'
- file: $filename
- issue: problem identified
- line: line number (or 'N/A')
- suggestion: concrete remediation step
Code:
$code";

//rules
$data = json_encode([
    'model' => 'gpt-3.5-turbo',
    'messages' => [
        ['role' => 'system', 'content' => 'You are a professional code reviewer.'],
        ['role' => 'user', 'content' => $prompt]
    ],
    'max_tokens' => 500
]);
//curl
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

//if there is no response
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

//check the structure
if (isset($responseData['choices'][0]['message']['content'])) {
    $aiText = $responseData['choices'][0]['message']['content'];
} else {
    $aiText = '';
}

//fix the structure of theresponse
if ($aiText) {
    $aiText = str_replace(['```json', '```'], '', $aiText);
    $aiText = trim($aiText);
} else {
    $aiText = '';
}

$reviews = json_decode($aiText, true);


//if response not valid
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

//get the file
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['file'])) {
        echo json_encode(["message" => "there is no file uploaded", "response" => []]);
        exit;
    }
    $response = ai_service_file($_FILES['file']);
    //send response to frontend
    echo json_encode(["message" => "Success", "response" => $response]);
    exit;
} else {
    echo json_encode(["message" => "invalid request", "response" => []]);
    exit;
}

?>