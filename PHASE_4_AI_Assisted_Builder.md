# PHASE 4 - AI Assisted Builder

## Current Scope

Phase 4 is split into three tracks:

```text
PHASE 4A - Manual AI Assisted Builder
PHASE 4B - API AI Assisted Builder
PHASE 4C - Local AI / Open-source Model Provider
```

Current implementation target:

```text
Do PHASE 4A and PHASE 4C only.
Do not call OpenAI API.
Do not use API credit.
Do not automatically fall back to OpenAI.
Do not implement Phase 5+ features.
```

---

## PHASE 4A - Manual AI Assisted Builder

### Goal

The system builds a prompt from project context. The user copies that prompt into any external AI tool manually, then pastes the AI response back into the system. The response is stored as a draft until the user applies it.

### Workflow

```text
Project Context
+ Intake Data
+ Documents
+ Generated Prompts
+ Quality Gate Result
-> AI Mode Selector
-> Prompt Preview
-> Sensitive Data Warning
-> User Copy Prompt
-> User manually runs prompt in external AI tool
-> User Paste AI Response back into system
-> System stores manual session/message/run log
-> User applies response manually
```

### Required Features

```text
- AI Workspace per project
- AI Mode selector
- Context selector
- Prompt Preview
- Sensitive data warning
- Copy Prompt
- Paste AI Response
- Save Manual AI Response
- Store ai_sessions
- Store ai_messages
- Store ai_runs with model = manual and ai_provider_id = null
- Conversation history
- Save response as Project Note
- Save response as New Document Draft
- Append response to existing document
- No real AI provider call
```

### AI Modes

```text
interview
critic
blueprint
generate
rewrite
```

Each mode must have its own system instruction/template.

### Safety Rules

```text
1. No OpenAI API call in Phase 4A.
2. No API credit usage.
3. No Send to cloud AI provider.
4. Prompt must be previewed before user uses it.
5. Sensitive data warning must be shown when detected.
6. AI response is draft until the user applies it.
7. No auto-apply.
```

---

## PHASE 4B - API AI Assisted Builder

### Status

Not implemented now.

Implement this only when API credit is available.

### Scope

```text
- AI Provider Settings for cloud/API providers
- Read API key from .env only
- Send prompt to OpenAI-compatible API
- Store API response
- Store ai_runs with ai_provider_id
- Provider error handling without leaking secrets
```

### Rules

```text
- API key must be read from .env only.
- Do not store real API keys in database.
- Do not display API keys in the UI.
- Do not log API keys.
- Require preview and user confirmation before sending.
- Use only when API credit is ready.
```

---

## PHASE 4C - Local AI / Open-source Model Provider

### Goal

Add local AI provider support so the AI Workspace can call open-source models running locally or on LAN, such as Ollama, without using OpenAI credit.

Phase 4C may send prompts only to local providers.

### Supported Provider Types

```text
ollama_native
openai_compatible_local
```

Provider behavior:

```text
ollama_native
- Base URL example: http://127.0.0.1:11434
- Chat endpoint: /api/chat
- Model list endpoint: /api/tags
- API key is not required

openai_compatible_local
- Base URL example: http://127.0.0.1:11434/v1
- Chat endpoint: /chat/completions
- Model list endpoint: /models
- API key is not required by default
```

### .env.example

Must include:

```env
AI_OLLAMA_BASE_URL=http://127.0.0.1:11434
AI_OLLAMA_OPENAI_BASE_URL=http://127.0.0.1:11434/v1
AI_OLLAMA_MODEL=llama3.2
```

### Seed Providers

Must seed:

```text
Ollama Local Native
- slug: ollama-local-native
- provider_type: ollama_native
- api_base_url: env('AI_OLLAMA_BASE_URL', 'http://127.0.0.1:11434')
- default_model: env('AI_OLLAMA_MODEL', 'llama3.2')
- is_active: true

Ollama OpenAI Compatible
- slug: ollama-openai-compatible
- provider_type: openai_compatible_local
- api_base_url: env('AI_OLLAMA_OPENAI_BASE_URL', 'http://127.0.0.1:11434/v1')
- default_model: env('AI_OLLAMA_MODEL', 'llama3.2')
- is_active: true
```

### Provider Page Requirements

The `/ai-providers` page must support local providers:

```text
- Show local provider type
- Test Connection button for local providers
- List Local Models button for local providers
- Reject connection tests for non-local providers during Phase 4C
```

Connection behavior:

```text
ollama_native
- Test/List uses /api/tags

openai_compatible_local
- Test/List uses /models
```

No provider action may fall back to OpenAI.

### AI Workspace Requirements

The `/projects/{project}/ai` page must:

```text
- Keep Phase 4A manual workflow
- Show active local providers
- Let user send previewed prompt to local provider
- Store local response as AI draft
- Store ai_sessions
- Store ai_messages
- Store ai_runs
- Set ai_runs.ai_provider_id to the selected local provider
- Set ai_runs.model to the local provider model
```

Local send workflow:

```text
Prompt Preview
-> User selects local provider
-> User confirms Send to Local AI
-> System sends prompt to local model
-> System stores ai_run
-> System stores user and assistant ai_messages
-> User manually applies response
```

### Routes

```php
Route::post('/ai-providers/{aiProvider}/test', [AiProviderController::class, 'test']);
Route::post('/ai-providers/{aiProvider}/models', [AiProviderController::class, 'models']);
Route::post('/projects/{project}/ai/local-send', [AiWorkspaceController::class, 'sendLocal']);
```

### Safety Rules

```text
1. No automatic fallback to OpenAI.
2. Phase 4C must not send prompt to cloud provider.
3. local-send accepts only provider_type ollama_native or openai_compatible_local.
4. Test Connection accepts only local providers.
5. List Local Models accepts only local providers.
6. If local provider fails, show error and stop.
7. Local AI response is draft until user applies it.
```

### Definition of Done

Phase 4C is done when:

```text
- provider_type ollama_native exists
- provider_type openai_compatible_local exists
- .env.example has Ollama config
- Seeder creates Ollama Local Native
- Seeder creates Ollama OpenAI Compatible
- /ai-providers has Test Connection for local provider
- /ai-providers has List Local Models for local provider
- AI Workspace can select local AI
- AI Workspace can send prompt to local model
- ai_sessions / ai_messages / ai_runs are stored
- No automatic OpenAI fallback exists
- Automated tests assert no request is sent to api.openai.com
```

Manual test:

```text
1. Install and start Ollama.
2. Run: ollama pull llama3.2
3. Open /ai-providers.
4. Click Test Connection for Ollama Local Native.
5. Click List Local Models.
6. Open /projects/{project}/ai.
7. Click Preview Prompt.
8. Select Ollama Local Native.
9. Click Send to Local AI.
10. Check AI Response Draft.
11. Check ai_runs.ai_provider_id and ai_messages.
12. Save as Note / Save as New Document Draft / Append to Document.
```

---

## Verification Commands

```bash
php artisan migrate
php artisan db:seed
php artisan route:list
php artisan test
npm run build
```

---

## Out of Scope

Do not implement:

```text
Healthcare Preset
HOSxP Preset
GitHub Integration
Repo Context Reader
Direct Codex Execution
Direct command execution
Team Permission
Multi-user Role System
Realtime Collaboration
Cloud backup
Template marketplace
OpenAI API call
Cloud provider API connection test
Automatic OpenAI fallback
```
