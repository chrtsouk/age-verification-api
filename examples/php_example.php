<?php
/**
 * Age Verification API — PHP example (cURL extension, no dependencies).
 *
 * Get a key from RapidAPI or api.market (both have a free tier), then:
 *   API_KEY="your_key_here" php php_example.php https://example.com/selfie.jpg
 */

$apiKey = getenv('API_KEY') ?: exit("set API_KEY first\n");
$base = 'https://prod.api.market/api/v1/northgate-ai/age-verification-ai';
$arg = $argv[1] ?? 'selfie.jpg';

$ch = curl_init("$base/v1/estimate");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);

if (str_starts_with($arg, 'http')) {
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "x-api-market-key: $apiKey",
        'Content-Type: application/json',
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['image_url' => $arg]));
} else {
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["x-api-market-key: $apiKey"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, ['image' => new CURLFile($arg)]);
}

$response = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status !== 200) {
    exit("HTTP $status: $response\n");
}

$r = json_decode($response, true);
if (empty($r['face_detected'])) {
    echo "No face detected in the image.\n";
} else {
    echo "Estimated age: {$r['estimated_age']} ({$r['age_range']})\n";
    echo "Confidence:    {$r['confidence']}\n";
    echo 'Over 18:       ' . ($r['over_18'] ? 'true' : 'false') . "\n";
    echo 'Over 21:       ' . ($r['over_21'] ? 'true' : 'false') . "\n";
}
