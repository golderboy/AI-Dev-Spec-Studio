<?php

namespace Database\Seeders;

use App\Models\AiProvider;
use Illuminate\Database\Seeder;

class AiProviderSeeder extends Seeder
{
    public function run(): void
    {
        AiProvider::updateOrCreate(['slug' => 'openai-compatible'], [
            'provider_name' => 'OpenAI Compatible',
            'provider_type' => 'openai_compatible',
            'api_base_url' => env('AI_OPENAI_BASE_URL', 'https://api.openai.com/v1'),
            'api_key_env_name' => 'AI_OPENAI_API_KEY',
            'default_model' => env('AI_OPENAI_MODEL', 'gpt-4.1-mini'),
            'default_temperature' => 0.2,
            'timeout_seconds' => 30,
            'is_active' => false,
            'notes' => 'API key is read from .env only. The key is never stored in the database.',
        ]);

        AiProvider::updateOrCreate(['slug' => 'generic-http'], [
            'provider_name' => 'Generic HTTP Chat Completion',
            'provider_type' => 'generic_http',
            'api_base_url' => env('AI_GENERIC_BASE_URL'),
            'api_key_env_name' => 'AI_GENERIC_API_KEY',
            'default_model' => env('AI_GENERIC_MODEL', 'default'),
            'default_temperature' => 0.2,
            'timeout_seconds' => 30,
            'is_active' => false,
            'notes' => 'Configurable HTTP provider. API key must stay in .env.',
        ]);

        AiProvider::updateOrCreate(['slug' => 'ollama-local-native'], [
            'provider_name' => 'Ollama Local Native',
            'provider_type' => 'ollama_native',
            'api_base_url' => env('AI_OLLAMA_BASE_URL', 'http://127.0.0.1:11434'),
            'api_key_env_name' => null,
            'default_model' => env('AI_OLLAMA_MODEL', 'llama3.2'),
            'default_temperature' => 0.2,
            'timeout_seconds' => 120,
            'is_active' => true,
            'notes' => 'Phase 4C local-only provider. Uses Ollama native /api/chat and never falls back to OpenAI.',
        ]);

        AiProvider::updateOrCreate(['slug' => 'ollama-openai-compatible'], [
            'provider_name' => 'Ollama OpenAI Compatible',
            'provider_type' => 'openai_compatible_local',
            'api_base_url' => env('AI_OLLAMA_OPENAI_BASE_URL', 'http://127.0.0.1:11434/v1'),
            'api_key_env_name' => null,
            'default_model' => env('AI_OLLAMA_MODEL', 'llama3.2'),
            'default_temperature' => 0.2,
            'timeout_seconds' => 120,
            'is_active' => true,
            'notes' => 'Phase 4C local OpenAI-compatible provider. No automatic fallback to OpenAI.',
        ]);
    }
}
