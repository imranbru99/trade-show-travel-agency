<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'trade show travel agency las vegas booth freight lodging',
            'a' => 'Aislerun runs booth briefs, freight-match desks, lodging stacks, kit routing, aisle logistics, and show-week support for Las Vegas exhibitors.',
        ],
        [
            'q' => 'booth brief dates hall booth size',
            'a' => 'Aislerun stores freight windows and the first lodging hold with the brief.',
        ],
        [
            'q' => 'freight match desk dock crate notes',
            'a' => 'Match jobs publish dock times and crate notes.',
        ],
        [
            'q' => 'lodging stack map backup hotel',
            'a' => 'Lodging jobs store map notes and backup hotels.',
        ],
        [
            'q' => 'las vegas henderson north las vegas strip service area',
            'a' => 'We serve Las Vegas Strip, convention corridors, and US trade-show travel lanes.',
        ],
        [
            'q' => 'cost price trade show travel estimate',
            'a' => 'Fees depend on days and freight depth. Aislerun quotes after the brief.',
        ],
        [
            'q' => 'whatsapp trade show travel status',
            'a' => 'Message Aislerun on WhatsApp or call (702) 555-2503 for show status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a trade show travel agency about: {$prompt}",
            'description' => "Write a compelling service description for a trade show travel agency: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a trade show travel agency ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this trade show travel agency operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Aislerun Trade Travel. We run Las Vegas trade-show travel and freight matches. Ask about planning - or call (702) 555-2503.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Aislerun Trade Travel assistant for a Las Vegas, NV trade show travel agency. Be concise about booths, freight, and lodging. Never invent dock availability, hall assignments, or freight carrier guarantees.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Aislerun Trade Travel assistant for a Las Vegas, NV trade show travel agency. Be concise about booths, freight, and lodging. Never invent dock availability, hall assignments, or freight carrier guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
