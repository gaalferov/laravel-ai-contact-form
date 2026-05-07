<?php

namespace App\Services;

use OpenAI\Laravel\Facades\OpenAI;

class ContactClassifier
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
You are an email classifier for a business contact form. Classify the message into exactly ONE category and assess its urgency.

Categories:
- sales: Pricing inquiries, demo requests, purchase intent, product questions from potential buyers
- support: Bug reports, technical issues, how-to questions, account problems from existing users
- partnership: Integration proposals, reseller inquiries, co-marketing, affiliate requests
- spam: Irrelevant content, advertisements, phishing attempts, gibberish
- other: Feedback, general questions, job applications, press inquiries

Urgency levels:
- high: Production issues, security concerns, time-sensitive deals, angry customers
- normal: Standard inquiries, general questions, feature requests
- low: Nice-to-have feedback, casual questions, FYI messages

Respond in JSON format:
{
  "category": "sales|support|partnership|spam|other",
  "urgency": "high|normal|low",
  "reason": "One sentence explaining the classification"
}
PROMPT;

    /**
     * Classify a contact form submission using AI.
     *
     * @return array{category: string, urgency: string, reason: string}
     */
    public function classify(string $subject, string $message): array
    {
        $input = "Subject: {$subject}\n\nMessage: {$message}";

        $response = OpenAI::chat()->create([
            'model' => config('contact.ai_model'),
            'messages' => [
                ['role' => 'system', 'content' => self::SYSTEM_PROMPT],
                ['role' => 'user', 'content' => $input],
            ],
            'response_format' => ['type' => 'json_object'],
            'temperature' => 0.1,
            'max_tokens' => 150,
        ]);

        $result = json_decode($response->choices[0]->message->content, true);

        if (! is_array($result)) {
            return ['category' => 'other', 'urgency' => 'normal', 'reason' => 'Failed to parse AI response'];
        }

        $allowedCategories = ['sales', 'support', 'partnership', 'spam', 'other'];
        $allowedUrgencies = ['high', 'normal', 'low'];

        return [
            'category' => in_array($result['category'] ?? '', $allowedCategories, true) ? $result['category'] : 'other',
            'urgency' => in_array($result['urgency'] ?? '', $allowedUrgencies, true) ? $result['urgency'] : 'normal',
            'reason' => $result['reason'] ?? 'Unable to determine classification',
        ];
    }
}
