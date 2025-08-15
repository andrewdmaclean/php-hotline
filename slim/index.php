<?php
require __DIR__ . '/vendor/autoload.php';

use Slim\Factory\AppFactory;
use Dotenv\Dotenv;
use Twilio\TwiML\VoiceResponse;

Dotenv::createImmutable(__DIR__ . '/')->load();

$app = AppFactory::create();
$openAIClient = OpenAI::client($_ENV['OPENAI_API_KEY']);

$app->map(['GET', 'POST'], '/phan', function ($request, $response) use ($openAIClient) {

    if ($request->getMethod() === 'GET') {
        
        $html = '<div style="display:flex;align-items:center;justify-content:center;height:100vh;">
            <p style="font-size:2rem;font-weight:bold;color:#3eaf7c;">
                Call ' . $_ENV['TWILIO_PHONE_NUMBER'] . ' for a reason to love or hate PHP.
            </p>
        </div>';
        $response->getBody()->write($html);
        return $response->withHeader('Content-Type', 'text/html');

    } else if ($request->getMethod() === 'POST') {

        $isLove = rand(0, 1) === 0;

        $prompt = $isLove
            ? "Give me a funny reason to love PHP."
            : "Give me a funny reason to hate PHP.";

        $result = $openAIClient->responses()->create([
            'model' => 'gpt-5-nano',
            'input' => $prompt,
            'reasoning' => ['effort' => 'minimal'],
            'text' => ['verbosity' => 'low'],
        ]);


        $responseText = trim($result->outputText ?? 'PHP: The language everyone loves to debate.');


        $twiml = new VoiceResponse();

        $twiml->say(
            "Here is another reason to " . ($isLove ? "love" : "hate") . " PHP: $responseText"
        );

        $response->getBody()->write((string)$twiml);
        return $response->withHeader('Content-Type', 'application/xml');
    };
});


$app->run();
