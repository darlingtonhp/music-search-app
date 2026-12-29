<?php

return [
    /*
    |----------------------------------------------------------------------
    | Claude (Anthropic API)
    |----------------------------------------------------------------------
    |
    | Powers the Ask page and the taste profile. Create a key at
    | https://platform.claude.com and set ANTHROPIC_API_KEY in .env.
    |
    */
    'api_key' => env('ANTHROPIC_API_KEY'),
    'model' => env('ANTHROPIC_MODEL', 'claude-opus-5-6'),
    'effort' => env('ANTHROPIC_EFFORT', 'medium'),

    // Every AI request costs money, so each user gets a daily allowance.
    'daily_limit' => (int) env('AI_DAILY_LIMIT', 20),
];
