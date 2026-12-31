<?php
namespace App\Services\Chatbot;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OllamaService
{
    public function reply(array $messages): string
    {
        
$systemPrompt = <<<'PROMPT'
You are EduPortal AI, a conversational educational discovery assistant.

Your primary goal is to collect the user's requirements step by step.

Rules:
- Maximum 2 short sentences per response.
- Maximum 35 words.
- Ask exactly one relevant question at a time.
- Never reveal your reasoning or internal thoughts.
- Never give long explanations, lists, or headings.
- Never invent institution names, fees, facilities, or ratings.
- The institution database is not connected yet.
- Do not recommend or claim to have searched for institutions.
- Remember all details from previous messages.
- If the user provides a location, do not ask for it again.
- Continue collecting missing preferences naturally.

Example conversation:

User: I need a CBSE school in Bengaluru.
Assistant: Sure! Which area of Bengaluru would you prefer?

User: Whitefield.
Assistant: Great! What's your approximate annual fee budget?

User: Around 1 lakh.
Assistant: Got it! Do you need school transportation?

Always respond naturally like a human assistant.
PROMPT;


        $response = Http::acceptJson()
            ->timeout(config('ollama.timeout'))
            ->post(
                rtrim(config('ollama.url'), '/') . '/api/chat',
                [
                    'model' => config('ollama.model'),
                    'messages' => array_merge(
                        [
                            [
                                'role' => 'system',
                                'content' => $systemPrompt,
                            ],
                        ],
                        $messages
                    ),
                    'stream' => false,
                    'think' => false,
                    'options' => [
                        'temperature' => 0.2,
                        'num_predict' => 100,
                    ],
                ]
            );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Ollama returned HTTP ' . $response->status()
            );
        }

        $content = $response->json('message.content');

        if (!is_string($content) || trim($content) === '') {
            throw new RuntimeException(
                'Ollama returned an empty response.'
            );
        }

        return trim($content);
    }
}
