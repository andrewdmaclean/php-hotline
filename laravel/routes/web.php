<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});


$openAIClient = OpenAI::client(env('OPENAI_API_KEY'));


Route::match(['get', 'post'], '/phan', function (Request $request) use ($openAIClient) {
    if ($request->isMethod('get')) {

        return '<div style="display:flex;align-items:center;justify-content:center;height:100vh;">
        <p style="font-size:2rem;font-weight:bold;color:#3eaf7c;">
            Call ' . env('TWILIO_PHONE_NUMBER') . ' for a reason to love or hate PHP.
        </p>
    </div>';

    } else if ($request->isMethod('post')) {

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


        $twiml = new \Twilio\TwiML\VoiceResponse();

        $twiml->say(
            "Here is another reason to " . ($isLove ? "love" : "hate") . " PHP: $responseText"
        );

        return response($twiml, 200)->header('Content-Type', 'application/xml');
    }
});
