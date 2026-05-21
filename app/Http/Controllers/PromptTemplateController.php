<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePromptTemplateRequest;
use App\Models\AiProfile;
use App\Models\PromptTemplate;

class PromptTemplateController extends Controller
{
    public function index()
    {
        return view('prompt_templates.index', [
            'templates' => PromptTemplate::with('aiProfile')->orderBy('prompt_type')->get(),
        ]);
    }

    public function create()
    {
        return view('prompt_templates.create', [
            'template' => new PromptTemplate(['is_active' => true]),
            'profiles' => AiProfile::orderBy('sort_order')->get(),
        ]);
    }

    public function store(StorePromptTemplateRequest $request)
    {
        PromptTemplate::create($this->validatedTemplate($request));

        return redirect()->route('prompt-templates.index')->with('status', 'สร้าง template เรียบร้อยแล้ว');
    }

    public function edit(PromptTemplate $promptTemplate)
    {
        return view('prompt_templates.edit', [
            'template' => $promptTemplate,
            'profiles' => AiProfile::orderBy('sort_order')->get(),
        ]);
    }

    public function update(StorePromptTemplateRequest $request, PromptTemplate $promptTemplate)
    {
        $promptTemplate->update($this->validatedTemplate($request));

        return redirect()->route('prompt-templates.index')->with('status', 'อัปเดต template เรียบร้อยแล้ว');
    }

    public function destroy(PromptTemplate $promptTemplate)
    {
        $promptTemplate->update(['is_active' => false]);

        return redirect()->route('prompt-templates.index')->with('status', 'ปิด template แล้ว');
    }

    private function validatedTemplate(StorePromptTemplateRequest $request): array
    {
        return [
            ...$request->validated(),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
