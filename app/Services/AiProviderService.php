<?php

namespace App\Services;

use App\Models\AiProvider;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiProviderService
{
    private const LOCAL_PROVIDER_TYPES = ['ollama_native', 'openai_compatible_local'];

    public function send(AiProvider $provider, string $prompt): string
    {
        if (! $provider->is_active) {
            throw new RuntimeException('AI provider is inactive.');
        }

        if ($provider->provider_type === 'ollama_native') {
            return $this->sendOllamaNative($provider, $prompt);
        }

        if ($provider->provider_type === 'openai_compatible_local') {
            return $this->sendOpenAiCompatible($provider, $prompt, false);
        }

        $apiKey = $provider->api_key_env_name ? env($provider->api_key_env_name) : null;
        if (! $apiKey) {
            throw new RuntimeException('AI provider API key is not configured in .env.');
        }

        $endpoint = rtrim((string) $provider->api_base_url, '/').'/chat/completions';
        $response = Http::timeout($provider->timeout_seconds)
            ->withToken($apiKey)
            ->post($endpoint, [
                'model' => $provider->default_model,
                'temperature' => $provider->default_temperature,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('AI provider request failed with status '.$response->status().'.');
        }

        return data_get($response->json(), 'choices.0.message.content') ?: '[Empty AI response]';
    }

    public function sendLocal(AiProvider $provider, string $prompt): string
    {
        $this->ensureLocalProvider($provider);

        return $this->send($provider, $prompt);
    }

    public function testLocalConnection(AiProvider $provider): string
    {
        $this->ensureLocalProvider($provider);

        $models = $this->listLocalModels($provider);

        return count($models) > 0 ? 'Local provider connected. Models: '.implode(', ', array_slice($models, 0, 5)) : 'Local provider connected. No models returned.';
    }

    /**
     * @return array<int, string>
     */
    public function listLocalModels(AiProvider $provider): array
    {
        $this->ensureLocalProvider($provider);

        $baseUrl = rtrim((string) $provider->api_base_url, '/');
        if ($provider->provider_type === 'ollama_native') {
            $response = Http::timeout($provider->timeout_seconds)->get($baseUrl.'/api/tags');

            if (! $response->successful()) {
                throw new RuntimeException('Local model list failed with status '.$response->status().'.');
            }

            return collect($response->json('models', []))->pluck('name')->filter()->values()->all();
        }

        $response = Http::timeout($provider->timeout_seconds)->get($baseUrl.'/models');

        if (! $response->successful()) {
            throw new RuntimeException('Local model list failed with status '.$response->status().'.');
        }

        return collect($response->json('data', []))->pluck('id')->filter()->values()->all();
    }

    private function sendOllamaNative(AiProvider $provider, string $prompt): string
    {
        $response = Http::timeout($provider->timeout_seconds)
            ->post(rtrim((string) $provider->api_base_url, '/').'/api/chat', [
                'model' => $provider->default_model,
                'stream' => false,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
                'options' => [
                    'temperature' => $provider->default_temperature,
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Local AI request failed with status '.$response->status().'.');
        }

        return data_get($response->json(), 'message.content') ?: '[Empty local AI response]';
    }

    private function sendOpenAiCompatible(AiProvider $provider, string $prompt, bool $requiresApiKey = true): string
    {
        $request = Http::timeout($provider->timeout_seconds);
        $apiKey = $provider->api_key_env_name ? env($provider->api_key_env_name) : null;

        if ($requiresApiKey) {
            if (! $apiKey) {
                throw new RuntimeException('AI provider API key is not configured in .env.');
            }
            $request = $request->withToken($apiKey);
        } elseif ($apiKey) {
            $request = $request->withToken($apiKey);
        }

        $response = $request->post(rtrim((string) $provider->api_base_url, '/').'/chat/completions', [
            'model' => $provider->default_model,
            'temperature' => $provider->default_temperature,
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('AI provider request failed with status '.$response->status().'.');
        }

        return data_get($response->json(), 'choices.0.message.content') ?: '[Empty AI response]';
    }

    private function ensureLocalProvider(AiProvider $provider): void
    {
        if (! in_array($provider->provider_type, self::LOCAL_PROVIDER_TYPES, true)) {
            throw new RuntimeException('Only local AI providers are allowed in Phase 4C.');
        }

        if (! $provider->is_active) {
            throw new RuntimeException('Local AI provider is inactive.');
        }

        if (! $provider->api_base_url) {
            throw new RuntimeException('Local AI provider base URL is not configured.');
        }

        if (! $provider->default_model) {
            throw new RuntimeException('Local AI provider model is not configured.');
        }
    }
}
