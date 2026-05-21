<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAiProviderRequest;
use App\Models\AiProvider;
use App\Services\AiProviderService;
use Illuminate\Support\Str;
use Throwable;

class AiProviderController extends Controller
{
    public function index()
    {
        return view('ai_providers.index', ['providers' => AiProvider::orderBy('provider_name')->get()]);
    }

    public function edit(AiProvider $aiProvider)
    {
        return view('ai_providers.edit', ['provider' => $aiProvider]);
    }

    public function update(UpdateAiProviderRequest $request, AiProvider $aiProvider)
    {
        $aiProvider->update([...$request->validated(), 'is_active' => $request->boolean('is_active')]);

        return redirect()->route('ai-providers.index')->with('status', 'Provider settings saved.');
    }

    public function test(AiProvider $aiProvider, AiProviderService $providerService)
    {
        try {
            $message = $providerService->testLocalConnection($aiProvider);
        } catch (Throwable $e) {
            return back()->withErrors(['provider' => $this->safeError($e->getMessage())]);
        }

        return back()->with('status', $message);
    }

    public function models(AiProvider $aiProvider, AiProviderService $providerService)
    {
        try {
            $models = $providerService->listLocalModels($aiProvider);
        } catch (Throwable $e) {
            return back()->withErrors(['provider' => $this->safeError($e->getMessage())]);
        }

        return back()->with('local_models', [
            'provider' => $aiProvider->provider_name,
            'models' => $models,
        ]);
    }

    private function safeError(string $message): string
    {
        return Str::limit(preg_replace('/Bearer\s+[A-Za-z0-9._\-]+/', 'Bearer [hidden]', $message), 240);
    }
}
