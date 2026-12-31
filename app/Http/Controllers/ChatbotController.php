<?php
namespace App\Http\Controllers;
use App\Services\Chatbot\OllamaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class ChatbotController extends Controller
{
    public function send(
        Request $request,
        OllamaService $ollama
    ): JsonResponse {
        $validated = $request->validate([
            'messages' => ['required', 'array', 'min:1', 'max:10'],
            'messages.*.role' => ['required', 'in:user,assistant'],
            'messages.*.content' => ['required', 'string', 'max:2000'],
        ]);

        $messages = $validated['messages'];

        if (end($messages)['role'] !== 'user') {
            return response()->json([
                'success' => false,
                'message' => 'Your latest message must be from the user.',
            ], 422);
        }

        try {
            $reply = $ollama->reply($messages);

            return response()->json([
                'success' => true,
                'reply' => $reply,
            ]);

        } catch (ConnectionException | RuntimeException $e) {

            Log::warning('EduPortal chatbot request failed.', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'The AI assistant is temporarily unavailable. Please try again.',
            ], 503);
        }
    }
}
