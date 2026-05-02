<?php

namespace App\Services\AI;

use App\Models\AiUsageLog;
use App\Models\PainPoint;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeepSeekService
{
    protected ?string $apiKey;

    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.deepseek.api_key', env('DEEPSEEK_API_KEY'));
        $this->baseUrl = config('services.deepseek.base_url', 'https://api.deepseek.com');
    }

    /**
     * Generate MVP plan for a pain point using DeepSeek with Function Calling.
     */
    public function generateMvpPlan(PainPoint $painPoint, int $userId): array
    {
        $systemPrompt = $this->buildSystemPrompt();
        $userPrompt = $this->buildUserPrompt($painPoint);

        $response = $this->callWithFunctionCalling($systemPrompt, $userPrompt);

        $this->logUsage($userId, AiUsageLog::ACTION_MVP_GENERATION, 1);

        return $response;
    }

    /**
     * Calculate viability score for a pain point.
     */
    public function calculateViabilityScore(PainPoint $painPoint): float
    {
        $prompt = $this->buildViabilityPrompt($painPoint);

        $response = $this->callChat($prompt);

        return $this->parseViabilityScore($response);
    }

    /**
     * Build system prompt for MVP generation.
     */
    protected function buildSystemPrompt(): string
    {
        return <<<'PROMPT'
You are an expert startup advisor and technical architect. Your task is to analyze user pain points and generate comprehensive MVP (Minimum Viable Product) plans.

For each pain point, you must generate a JSON response with the following structure:
{
    "vision": {
        "overview": "Elevator pitch (2-3 sentences)",
        "differential_value": "What makes this unique"
    },
    "functionalities": [
        {
            "name": "Feature name",
            "description": "Feature description",
            "priority": "high|medium|low"
        }
    ],
    "flows": {
        "user_journey": "Main user flow description",
        "key_screens": ["Screen1", "Screen2", "Screen3"]
    },
    "architecture": {
        "recommended_stack": {
            "frontend": "Recommended frontend",
            "backend": "Recommended backend",
            "database": "Recommended database",
            "infrastructure": "Recommended infrastructure"
        },
        "folder_structure": "Tree structure of the project",
        "mermaid_diagram": "Mermaid.js diagram showing system architecture"
    }
}

Provide only valid JSON, no additional text.
PROMPT;
    }

    /**
     * Build user prompt from pain point.
     */
    protected function buildUserPrompt(PainPoint $painPoint): string
    {
        return <<<PROMPT
Analyze this pain point and generate an MVP plan:

Pain Point: {$painPoint->raw_text}
Source: {$painPoint->source}
Viability Score: {$painPoint->score_v}

Generate a comprehensive MVP plan that addresses this pain point.
PROMPT;
    }

    /**
     * Build prompt for viability scoring.
     */
    protected function buildViabilityPrompt(PainPoint $painPoint): string
    {
        return <<<PROMPT
Analyze this pain point and rate its viability for a startup opportunity.

Pain Point: {$painPoint->raw_text}
Source: {$painPoint->source}

Rate on a scale of 0-10 for:
- frequency: How often do users experience this problem?
- difficulty: How hard is it to solve this problem?
- sentiment: How strong is the user's frustration?

Return only a JSON object:
{"frequency": X, "difficulty": Y, "sentiment": Z}
PROMPT;
    }

    /**
     * Call DeepSeek API with function calling for structured response.
     */
    protected function callWithFunctionCalling(string $systemPrompt, string $userPrompt): array
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type' => 'application/json',
        ])->timeout(120)->post("{$this->baseUrl}/v1/chat/completions", [
            'model' => 'deepseek-chat',
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
            'tools' => [
                [
                    'type' => 'function',
                    'function' => [
                        'name' => 'generate_mvp_plan',
                        'description' => 'Generate MVP plan for a pain point',
                        'parameters' => [
                            'type' => 'object',
                            'properties' => [
                                'vision' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'overview' => ['type' => 'string'],
                                        'differential_value' => ['type' => 'string'],
                                    ],
                                    'required' => ['overview', 'differential_value'],
                                ],
                                'functionalities' => [
                                    'type' => 'array',
                                    'items' => [
                                        'type' => 'object',
                                        'properties' => [
                                            'name' => ['type' => 'string'],
                                            'description' => ['type' => 'string'],
                                            'priority' => ['type' => 'string', 'enum' => ['high', 'medium', 'low']],
                                        ],
                                        'required' => ['name', 'description', 'priority'],
                                    ],
                                ],
                                'flows' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'user_journey' => ['type' => 'string'],
                                        'key_screens' => ['type' => 'array', 'items' => ['type' => 'string']],
                                    ],
                                    'required' => ['user_journey', 'key_screens'],
                                ],
                                'architecture' => [
                                    'type' => 'object',
                                    'properties' => [
                                        'recommended_stack' => ['type' => 'object'],
                                        'folder_structure' => ['type' => 'string'],
                                        'mermaid_diagram' => ['type' => 'string'],
                                    ],
                                    'required' => ['recommended_stack', 'folder_structure', 'mermaid_diagram'],
                                ],
                            ],
                            'required' => ['vision', 'functionalities', 'flows', 'architecture'],
                        ],
                    ],
                ],
            ],
            'tool_choice' => ['type' => 'function', 'function' => ['name' => 'generate_mvp_plan']],
        ]);

        if ($response->failed()) {
            Log::error('DeepSeek API failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \Exception('Failed to generate MVP plan: '.$response->body());
        }

        $data = $response->json();
        $message = $data['choices'][0]['message'] ?? [];

        if (isset($message['tool_calls'])) {
            foreach ($message['tool_calls'] as $call) {
                if ($call['function']['name'] === 'generate_mvp_plan') {
                    return json_decode($call['function']['arguments'], true);
                }
            }
        }

        // Fallback: parse content as JSON
        $content = $message['content'] ?? '{}';

        return json_decode($content, true) ?? [];
    }

    /**
     * Simple chat call without function calling.
     */
    protected function callChat(string $prompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => "Bearer {$this->apiKey}",
            'Content-Type' => 'application/json',
        ])->timeout(60)->post("{$this->baseUrl}/v1/chat/completions", [
            'model' => 'deepseek-chat',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if ($response->failed()) {
            throw new \Exception('DeepSeek API failed: '.$response->body());
        }

        $data = $response->json();

        return $data['choices'][0]['message']['content'] ?? '';
    }

    /**
     * Parse viability score from response.
     */
    protected function parseViabilityScore(string $response): float
    {
        preg_match('/\{[^}]+\}/', $response, $matches);

        if ($matches) {
            $data = json_decode($matches[0], true);
            if ($data) {
                $frequency = $data['frequency'] ?? 5;
                $difficulty = $data['difficulty'] ?? 5;
                $sentiment = $data['sentiment'] ?? 5;

                return round(($frequency * 0.5) + ($difficulty * 0.3) + ($sentiment * 0.2), 2);
            }
        }

        return 5.0;
    }

    /**
     * Log AI usage.
     */
    protected function logUsage(int $userId, string $actionType, int $credits): void
    {
        AiUsageLog::create([
            'user_id' => $userId,
            'action_type' => $actionType,
            'credits_consumed' => $credits,
            'model_used' => 'deepseek-chat',
        ]);
    }
}
