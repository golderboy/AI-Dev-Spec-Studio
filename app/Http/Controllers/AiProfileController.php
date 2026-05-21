<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateAiProfileRequest;
use App\Models\AiProfile;

class AiProfileController extends Controller
{
    public function index()
    {
        return view('ai_profiles.index', [
            'profiles' => AiProfile::orderBy('sort_order')->get(),
        ]);
    }

    public function edit(AiProfile $aiProfile)
    {
        return view('ai_profiles.edit', ['profile' => $aiProfile]);
    }

    public function update(UpdateAiProfileRequest $request, AiProfile $aiProfile)
    {
        $aiProfile->update([
            ...$request->validated(),
            'supports_long_context' => $request->boolean('supports_long_context'),
            'supports_code_execution' => $request->boolean('supports_code_execution'),
            'supports_file_context' => $request->boolean('supports_file_context'),
            'requires_short_instruction' => $request->boolean('requires_short_instruction'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('ai-profiles.index')->with('status', 'อัปเดต AI profile เรียบร้อยแล้ว');
    }
}
