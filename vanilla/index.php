<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use Twilio\TwiML\VoiceResponse;

Dotenv::createImmutable(__DIR__ . '/')->load();

$openAIClient  = OpenAI::client($_ENV['OPENAI_API_KEY']);

$method = $_SERVER['REQUEST_METHOD'];
$path   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($method === 'GET' && $path === '/phan') {
    echo '<div style="display:flex;align-items:center;justify-content:center;height:100vh;">
        <p style="font-size:2rem;font-weight:bold;color:#3eaf7c;">
            Call ' . $_ENV['TWILIO_PHONE_NUMBER'] . ' for a reason to love or hate PHP.
        </p>
    </div>';
    exit;
}
else if ($method === 'POST' && $path === '/phan') {


    $isLove = rand(0, 1) === 0;

    $prompt = $isLove
        ? "Give me a funny reason to love PHP."
        : "Give me a funny reason to hate PHP.";

    $result = $openAIClient->responses()->create([
        'model' => 'gpt-5-mini',
        'input' => $prompt,
        'reasoning' => ['effort' => 'minimal'],
        'text' => ['verbosity' => 'low'],
    ]);


    $responseText = trim($result->outputText ?? 'PHP: The language everyone loves to debate.');


    $twiml = new VoiceResponse();

    $twiml->say(
        "Here is another reason to " . ($isLove ? "love" : "hate") . " PHP: $responseText"
    );

    header('Content-Type: application/xml');
    echo (string)$twiml;

    exit;
}
