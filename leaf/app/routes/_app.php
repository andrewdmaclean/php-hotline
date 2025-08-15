<?php

use Twilio\TwiML\VoiceResponse;

$openAIClient = OpenAI::client(_env('OPENAI_API_KEY'));

app()->view('/', 'index');

app()->match('GET|POST', '/php', function () use ($openAIClient) {

    if (request()->typeIs('GET')) {
        response()->markup('<div style="display:flex;align-items:center;justify-content:center;height:100vh;text-align:center;">
            <p style="font-size:2rem;font-weight:bold;color:#3eaf7c;line-height:1.4;">
                📞 Call the PHP Hot Takes Hotline at: ' . _env('TWILIO_PHONE_NUMBER') . '<br>
                <span style="font-size:1.3rem;font-weight:normal;color:#555;">
                    The only hotline that flips a coin on your feelings
                </span>
            </p>
        </div>');
    } else if (request()->typeIs('POST')) {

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

        return response()->xml($twiml);
    }
});
