<?php

namespace App\Services;

use Anthropic\Client;
use RuntimeException;

/**
 * The only place that talks to the Anthropic API.
 */
class Claude
{
    /**
     * Ask for a reply that matches a JSON schema.
     */
    public function json(string $system, string $prompt, array $schema): array
    {
        set_time_limit(180);

        $client = new Client(apiKey: config('ai.api_key'));

        // "fallbacks" reruns a declined request on another model instead of failing.
        $message = $client->beta->messages->create(
            model: config('ai.model'),
            maxTokens: 16000,
            system: $system,
            messages: [['role' => 'user', 'content' => $prompt]],
            outputConfig: [
                'effort' => config('ai.effort'),
                'format' => ['type' => 'json_schema', 'schema' => $schema],
            ],
            fallbacks: 'default',
            betas: ['server-side-fallback-2026-07-01'],
        );

        if ($message->stopReason !== 'end_turn') {
            throw new RuntimeException("Claude returned no usable reply: {$message->stopReason}");
        }

        foreach (array_reverse($message->content) as $block) {
            if ($block->type === 'text') {
                return json_decode($block->text, true, flags: JSON_THROW_ON_ERROR);
            }
        }

        throw new RuntimeException('Claude returned no text.');
    }
}
