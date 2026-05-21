# PHASE 3 — Prompt Factory

## ใช้ไฟล์นี้เพื่ออะไร

ไฟล์นี้เป็น requirement เฉพาะเฟสสำหรับให้ Codex ทำงานต่อจาก:

```text
PHASE 1 — Project Foundation & Manual Spec Builder
PHASE 2 — Document Builder & Quality Gate
```

**Codex ต้องทำเฉพาะ PHASE 3 — Prompt Factory เท่านั้น**

ห้ามข้ามไปทำ AI Assisted Builder, AI Provider, AI Chat, Healthcare Preset, Repo Integration หรือ Direct Codex Execution เพราะเป็น Phase ถัดไป

---

## 1. Phase Goal

เพิ่มระบบสร้าง prompt สำหรับ AI แต่ละประเภทจาก requirement/documents ชุดเดียวกัน โดยปรับรูปแบบคำสั่งให้เหมาะกับ AI เป้าหมาย

Phase 3 ต้องทำให้ระบบสามารถ:

```text
1. สร้าง prompt สำหรับ GPT
2. สร้าง prompt สำหรับ Codex
3. สร้าง prompt สำหรับ BMS AI แบบสั้น
4. สร้าง prompt สำหรับ Figma AI
5. สร้าง prompt สำหรับ AI Dev ทั่วไป
6. จัดการ AI target profile
7. จัดการ prompt template
8. บันทึก prompt history/version
9. copy prompt ได้
10. download prompt เป็น .md ได้
11. export ZIP รวม prompt ล่าสุดได้
```

---

## 2. Important Scope Boundary

Phase 3 คือ **Prompt Factory แบบ Manual/Template-Based**

ยังไม่ต้องเชื่อม AI API จริง

ห้ามทำ:

```text
- OpenAI API
- Claude API
- AI Provider Settings
- AI Chat
- AI Interview
- AI Critic
- AI Generate Document
- Sensitive data masking แบบส่งเข้า AI
- GitHub integration
- อ่าน repo จริง
- สั่ง Codex ทำงานจากระบบโดยตรง
```

Phase 3 ทำแค่:

```text
Project + Intake + Documents
↓
Prompt Template
↓
Generated Prompt
↓
Copy / Download / Export
```

---

## 3. Assumption

ก่อนเริ่ม Phase 3 ให้ถือว่ามีระบบจาก Phase 1-2 แล้ว:

```text
- มี projects
- มี project_intakes
- มี documents
- มี document_versions
- มี document builder
- มี quality gate
- มี export ZIP
- มี template generator พื้นฐาน
```

ถ้ายังไม่มีบางส่วน ให้แก้เฉพาะส่วนที่จำเป็นเพื่อให้ Phase 3 ทำงานได้  
ห้ามขยาย scope ไปทำ feature ของ Phase 4-8

---

## 4. Main Features

# 4.1 Prompt Builder Dashboard

## Requirement

ต้องมีหน้าหลักสำหรับ prompt ของแต่ละโปรเจค

URL แนะนำ:

```text
/projects/{project}/prompts
```

ต้องแสดง:

```text
- Project name
- Project type
- Target AI tools จาก intake
- Quality Gate status
- รายการ prompt ที่ generate แล้ว
- Prompt type
- Target AI
- Version ล่าสุด
- Last generated time
- ปุ่ม Generate
- ปุ่ม View/Edit
- ปุ่ม Copy
- ปุ่ม Download .md
```

เอกสาร prompt ที่ต้องรองรับอย่างน้อย:

```text
GPT_ANALYSIS_PROMPT.md
CODEX_BUILD_PROMPT.md
CODEX_REVIEW_PROMPT.md
BMS_AI_SHORT_PROMPT.md
FIGMA_UI_PROMPT.md
GENERAL_AI_DEV_PROMPT.md
```

---

# 4.2 Target AI Profiles

## Requirement

ระบบต้องมี AI target profile สำหรับกำหนดรูปแบบ prompt ของแต่ละ AI

Profile ขั้นต่ำ:

```text
GPT
Codex
BMS AI
Figma AI
Claude Code
Kimi
General AI Dev
Other
```

แต่ละ profile ต้องมี field:

```text
name
slug
description
prompt_style
max_prompt_length
supports_long_context
supports_code_execution
supports_file_context
requires_short_instruction
default_output_format
is_active
sort_order
```

## Profile Behavior

### GPT

ใช้สำหรับ:

```text
- วิเคราะห์ requirement
- ตรวจ logic
- หาจุดอ่อน
- ถามข้อมูลที่ขาด
- ช่วยออกแบบหน้าจอ/flow
```

Prompt ควร:

```text
- ให้ context ได้ยาว
- บอกให้ถามกลับถ้าข้อมูลไม่ครบ
- บอกให้วิเคราะห์เป็นหัวข้อ
- เน้น reasoning และ review
```

### Codex

ใช้สำหรับ:

```text
- ทำงานใน repo จริง
- แก้ code
- สร้าง migration/controller/view/service
- run test/build
```

Prompt ควร:

```text
- บอกให้อ่าน REQUIREMENTS.md, DESIGN.md, SKILL.md ก่อน
- ให้สรุป blueprint ก่อน code
- ทำเฉพาะ phase ที่กำหนด
- ระบุขอบเขตไฟล์ที่แก้ได้/ห้ามแก้
- ต้อง run verification commands
- ต้องสรุปไฟล์ที่แก้และผลทดสอบ
```

### BMS AI

ใช้สำหรับ:

```text
- สร้าง dashboard/report ในเครื่องมือที่รับ prompt ซับซ้อนไม่ดี
- คำสั่งสั้น ตรง ชัด
```

Prompt ควร:

```text
- สั้นมาก
- หนึ่ง prompt ทำงานเดียว
- ห้ามใช้คำสั่งซ้อนหลายชั้น
- ระบุข้อห้ามแบบตรง ๆ
- เหมาะกับ SELECT/report/dashboard เฉพาะหน้า
```

### Figma AI

ใช้สำหรับ:

```text
- สร้าง UI mockup
- สร้าง dashboard layout
- สร้าง component/page design
```

Prompt ควร:

```text
- ใช้ภาษาอังกฤษได้
- ระบุ user, purpose, layout, visual style
- ระบุ component ที่ต้องมี
- เน้น clean/readable/clinical ถ้าเป็นงานโรงพยาบาล
```

### Claude Code / Kimi / General AI Dev

ใช้เป็น profile ทั่วไปสำหรับ AI Dev อื่น ๆ  
Prompt ควรยืดหยุ่นตาม context แต่ต้องมี phase, scope, verification, output ชัดเจน

---

# 4.3 Prompt Types

ระบบต้องสร้าง prompt ได้อย่างน้อย 6 ประเภท

## 4.3.1 GPT Analysis Prompt

ชื่อไฟล์:

```text
GPT_ANALYSIS_PROMPT.md
```

Purpose:

```text
ให้ GPT วิเคราะห์ requirement, หาจุดอ่อน, ถามคำถามเพิ่ม, เสนอ phase, ตรวจความเสี่ยง
```

ต้องมี section:

```text
Role
Project Context
Current Documents
What I Need You To Do
Output Format
Questions To Ask If Missing Info
```

---

## 4.3.2 Codex Build Prompt

ชื่อไฟล์:

```text
CODEX_BUILD_PROMPT.md
```

Purpose:

```text
ใช้สั่ง Codex ให้ทำงานใน repo จริงตาม phase ที่กำหนด
```

ต้องมี section:

```text
Role
Read First
Current Phase
Scope
Out of Scope
Implementation Rules
Files to Inspect
Allowed Changes
Forbidden Changes
Verification Commands
Final Response Format
```

ต้องมีข้อความบังคับ:

```text
Before coding, summarize a short implementation blueprint.
Do only the current phase.
Do not implement future phases.
Run verification commands if available.
Summarize changed files and test results.
```

---

## 4.3.3 Codex Review Prompt

ชื่อไฟล์:

```text
CODEX_REVIEW_PROMPT.md
```

Purpose:

```text
ใช้สั่ง Codex ตรวจงานเดิมโดยไม่แก้เกินจำเป็น
```

ต้องมี section:

```text
Review Goal
Files to Review
Requirement Checklist
Bug Risk Checklist
Security Checklist
Performance Checklist
Do Not Refactor Unless Needed
Output Format
```

---

## 4.3.4 BMS AI Short Prompt

ชื่อไฟล์:

```text
BMS_AI_SHORT_PROMPT.md
```

Purpose:

```text
ใช้กับ AI ที่ไม่เหมาะกับ prompt ยาว เช่น BMS AI
```

ต้องมีข้อกำหนด:

```text
- สั้น
- ตรง
- ใช้ bullet น้อย
- ห้ามอธิบายยืดยาว
- เน้นสิ่งที่ต้องทำทันที
- มีข้อห้ามสำคัญ เช่น SELECT only, ห้าม temp table, ห้ามแก้ฐานข้อมูล
```

---

## 4.3.5 Figma UI Prompt

ชื่อไฟล์:

```text
FIGMA_UI_PROMPT.md
```

Purpose:

```text
ใช้สร้าง UI design/mockup ใน Figma AI
```

ต้องมี section:

```text
Product Type
User
Goal
Screens
Layout
Components
Data Display
Visual Style
Accessibility
Do Not Include
```

ถ้า project type เป็น healthcare/hospital ให้ใส่ style:

```text
clean hospital dashboard
clinical blue theme
readable data table
clear filters
accessible status badges
error prevention
```

---

## 4.3.6 General AI Dev Prompt

ชื่อไฟล์:

```text
GENERAL_AI_DEV_PROMPT.md
```

Purpose:

```text
ใช้กับ AI Dev ทั่วไป เช่น Claude Code, Kimi หรือเครื่องมืออื่น
```

ต้องมี section:

```text
Project Context
Task
Constraints
Step-by-step Workflow
Definition of Done
Verification
Expected Output
```

---

# 4.4 Prompt Template Management

## Requirement

ต้องมีหน้าจัดการ prompt templates

URL แนะนำ:

```text
/prompt-templates
```

ทำได้:

```text
- แสดงรายการ template
- สร้าง template ใหม่
- แก้ไข template
- เปิด/ปิด template
- ระบุ target_ai
- ระบุ prompt_type
- ระบุ version
```

Template ต้องรองรับ placeholder เช่น:

```text
{{ project.name }}
{{ project.project_type }}
{{ intake.problem_statement }}
{{ intake.project_goal }}
{{ intake.primary_users }}
{{ intake.data_source }}
{{ intake.read_write_mode }}
{{ intake.known_tables }}
{{ intake.known_fields }}
{{ intake.screens_required }}
{{ intake.filters_required }}
{{ intake.constraints }}
{{ documents.REQUIREMENTS }}
{{ documents.DESIGN }}
{{ documents.SKILL }}
{{ current_phase.name }}
```

ถ้า placeholder ไม่มีข้อมูล ให้แสดงเป็น:

```text
[Missing: field_name]
```

ห้าม error หน้าเว็บเพราะข้อมูลว่าง

---

# 4.5 Generate Prompt

## Requirement

จากหน้า `/projects/{project}/prompts` ผู้ใช้ต้องเลือกได้:

```text
- Prompt type
- Target AI profile
- Source documents ที่จะใช้
- Current phase
```

เมื่อกด Generate:

```text
1. ดึงข้อมูล project
2. ดึง project_intake
3. ดึง documents.content ล่าสุด
4. ดึง prompt template ที่ active
5. render placeholder
6. สร้าง generated_prompts record
7. สร้าง prompt_versions record
8. แสดงผล prompt ที่สร้าง
```

---

# 4.6 Prompt Editor

## Requirement

ต้องแก้ไข prompt ที่ generate แล้วได้

URL แนะนำ:

```text
/projects/{project}/prompts/{generatedPrompt}/edit
```

เมื่อ save:

```text
1. ห้ามลบ version เดิม
2. สร้าง prompt_versions record ใหม่
3. update generated_prompts.content เป็น content ล่าสุด
4. update status เป็น Edited
```

Prompt status:

```text
Draft
Generated
Edited
Need Review
Ready
Archived
```

---

# 4.7 Prompt History / Versions

## Requirement

ต้องมี version history ของ prompt

URL แนะนำ:

```text
/projects/{project}/prompts/{generatedPrompt}/versions
```

ต้องแสดง:

```text
- version_number
- target_ai
- prompt_type
- source_document_versions
- created_by_mode
- created_at
- ปุ่ม View
- ปุ่ม Restore
```

Restore behavior:

```text
1. ห้ามลบ version ปัจจุบัน
2. สร้าง version ใหม่จาก content ที่ restore
3. update generated_prompts.content เป็น content ที่ restore
4. status = Edited หรือ Restored
```

---

# 4.8 Copy / Download / Export

## Requirement

Prompt ต้อง copy/download ได้

แต่ละ prompt:

```text
- Copy to Clipboard
- Download .md
```

Export ZIP ของ project ต้องรวม prompt ล่าสุดด้วย:

```text
/prompts/GPT_ANALYSIS_PROMPT.md
/prompts/CODEX_BUILD_PROMPT.md
/prompts/CODEX_REVIEW_PROMPT.md
/prompts/BMS_AI_SHORT_PROMPT.md
/prompts/FIGMA_UI_PROMPT.md
/prompts/GENERAL_AI_DEV_PROMPT.md
```

ถ้ายังไม่มี prompt ให้ใส่ placeholder:

```text
This prompt has not been generated yet.
```

---

## 5. Database Requirements

# 5.1 ai_profiles

สร้าง migration:

```text
ai_profiles
- id
- name
- slug unique
- description text nullable
- prompt_style string nullable
- max_prompt_length integer nullable
- supports_long_context boolean default false
- supports_code_execution boolean default false
- supports_file_context boolean default false
- requires_short_instruction boolean default false
- default_output_format string nullable
- is_active boolean default true
- sort_order integer default 0
- created_at
- updated_at
```

Seed default profiles:

```text
GPT
Codex
BMS AI
Figma AI
Claude Code
Kimi
General AI Dev
Other
```

---

# 5.2 prompt_templates

ถ้ามีตารางนี้จาก Phase 1 ให้ปรับเพิ่ม field ที่จำเป็น  
ถ้ายังไม่มี ให้สร้างใหม่

```text
prompt_templates
- id
- name
- slug
- target_ai_profile_id nullable
- prompt_type string
- description text nullable
- content longtext
- version integer default 1
- is_active boolean default true
- created_at
- updated_at
```

Index:

```text
slug
prompt_type
target_ai_profile_id
is_active
```

---

# 5.3 generated_prompts

สร้าง migration:

```text
generated_prompts
- id
- project_id
- ai_profile_id nullable
- prompt_template_id nullable
- prompt_type string
- title string
- filename string
- content longtext
- status string default 'Generated'
- current_version integer default 1
- created_by_mode string default 'generated'
- source_document_versions json nullable
- created_at
- updated_at
```

Index:

```text
project_id
prompt_type
ai_profile_id
status
```

---

# 5.4 prompt_versions

สร้าง migration:

```text
prompt_versions
- id
- generated_prompt_id
- project_id
- version_number integer
- content longtext
- status string
- created_by_mode string
- source_document_versions json nullable
- created_at
- updated_at
```

Index:

```text
generated_prompt_id
project_id
generated_prompt_id + version_number
```

---

## 6. Model Relationships

ต้องมี relationship:

```text
Project hasMany GeneratedPrompt
GeneratedPrompt belongsTo Project
GeneratedPrompt belongsTo AiProfile
GeneratedPrompt belongsTo PromptTemplate
GeneratedPrompt hasMany PromptVersion
PromptVersion belongsTo GeneratedPrompt
PromptVersion belongsTo Project
AiProfile hasMany GeneratedPrompt
AiProfile hasMany PromptTemplate
PromptTemplate belongsTo AiProfile
PromptTemplate hasMany GeneratedPrompt
```

---

## 7. Service Requirements

# 7.1 PromptTemplateRenderService

หน้าที่:

```text
- render(templateContent, Project $project, array $options = [])
- replaceProjectPlaceholders()
- replaceIntakePlaceholders()
- replaceDocumentPlaceholders()
- replacePhasePlaceholders()
- returnMissingPlaceholders()
```

กติกา:

```text
- ถ้าข้อมูลว่าง ให้ใส่ [Missing: field_name]
- ห้าม throw error เพราะ placeholder ไม่มีข้อมูล
- ต้องรองรับ documents.REQUIREMENTS, documents.DESIGN, documents.SKILL
```

---

# 7.2 PromptGeneratorService

หน้าที่:

```text
- generate(Project $project, string $promptType, AiProfile $profile, array $options = [])
- createGeneratedPrompt()
- saveNewVersion()
- regeneratePrompt()
- getLatestPromptByType()
- buildFilename()
```

---

# 7.3 PromptVersionService

หน้าที่:

```text
- saveNewVersion(GeneratedPrompt $prompt, string $content, string $status, string $createdByMode)
- restoreVersion(GeneratedPrompt $prompt, PromptVersion $version)
- getNextVersionNumber(GeneratedPrompt $prompt)
```

---

# 7.4 PromptProfileService

หน้าที่:

```text
- getActiveProfiles()
- getDefaultProfileForPromptType()
- getPromptRulesForProfile()
```

---

# 7.5 ZipExportService

ปรับ service เดิมให้รวม prompt ล่าสุดด้วย

โครง ZIP:

```text
/documents/PROJECT_BRIEF.md
/documents/REQUIREMENTS.md
/documents/DESIGN.md
/documents/SKILL.md
/documents/CODEX_PROMPT.md
/prompts/GPT_ANALYSIS_PROMPT.md
/prompts/CODEX_BUILD_PROMPT.md
/prompts/CODEX_REVIEW_PROMPT.md
/prompts/BMS_AI_SHORT_PROMPT.md
/prompts/FIGMA_UI_PROMPT.md
/prompts/GENERAL_AI_DEV_PROMPT.md
```

---

## 8. Controller Requirements

เพิ่มหรือปรับ controller:

```text
PromptController
PromptTemplateController
PromptVersionController
AiProfileController
ExportController
```

Routes แนะนำ:

```php
Route::get('/projects/{project}/prompts', [PromptController::class, 'index']);
Route::post('/projects/{project}/prompts/generate', [PromptController::class, 'generate']);
Route::get('/projects/{project}/prompts/{generatedPrompt}', [PromptController::class, 'show']);
Route::get('/projects/{project}/prompts/{generatedPrompt}/edit', [PromptController::class, 'edit']);
Route::put('/projects/{project}/prompts/{generatedPrompt}', [PromptController::class, 'update']);
Route::patch('/projects/{project}/prompts/{generatedPrompt}/status', [PromptController::class, 'updateStatus']);
Route::get('/projects/{project}/prompts/{generatedPrompt}/download', [PromptController::class, 'download']);

Route::get('/projects/{project}/prompts/{generatedPrompt}/versions', [PromptVersionController::class, 'index']);
Route::get('/projects/{project}/prompts/{generatedPrompt}/versions/{version}', [PromptVersionController::class, 'show']);
Route::post('/projects/{project}/prompts/{generatedPrompt}/versions/{version}/restore', [PromptVersionController::class, 'restore']);

Route::resource('/prompt-templates', PromptTemplateController::class);
Route::resource('/ai-profiles', AiProfileController::class)->only(['index', 'edit', 'update']);
```

---

## 9. UI Requirements

ใช้ Bootstrap 5 ต่อจาก Phase 1-2

# 9.1 Prompt Dashboard

ต้องมี:

```text
- Header: Project name + Prompt Factory
- Alert แสดง Quality Gate status
- Generate Prompt panel
- Prompt list table/cards
- Copy/Download/Edit buttons
```

Generate panel fields:

```text
Prompt Type
Target AI
Current Phase
Source Documents
Generate button
```

# 9.2 Prompt View Page

ต้องมี:

```text
- Prompt title
- target AI badge
- prompt type badge
- status badge
- version number
- markdown content
- Copy button
- Download button
- Edit button
- Version History button
```

# 9.3 Prompt Editor Page

ต้องมี:

```text
- textarea สำหรับแก้ prompt
- Save New Version
- Preview
- Status selector
- Back button
```

# 9.4 Prompt Template Page

ต้องมี:

```text
- Template list
- target AI
- prompt type
- active/inactive status
- edit button
```

Editor ต้องมี:

```text
- name
- target AI
- prompt type
- content textarea
- active checkbox
```

# 9.5 AI Profile Page

ต้องมี:

```text
- list profiles
- edit profile
- active toggle
- prompt behavior fields
```

---

## 10. Prompt Template Seed Content

ต้อง seed default prompt templates อย่างน้อย 6 ชุด

---

# 10.1 GPT Analysis Prompt Template

```text
# GPT Analysis Prompt

## Role

You are an expert system analyst and AI development consultant.

## Project Context

Project name: {{ project.name }}
Project type: {{ project.project_type }}
Goal: {{ intake.project_goal }}
Problem: {{ intake.problem_statement }}
Users: {{ intake.primary_users }}
Data source: {{ intake.data_source }}
Read/write mode: {{ intake.read_write_mode }}

## Current Documents

### REQUIREMENTS.md

{{ documents.REQUIREMENTS }}

### DESIGN.md

{{ documents.DESIGN }}

### SKILL.md

{{ documents.SKILL }}

## Task

Analyze this project and help improve the requirement quality.

Please check:

1. Missing information
2. Ambiguous scope
3. Risky assumptions
4. Weak Definition of Done
5. Missing UI/UX requirements
6. Missing data source details
7. Missing safety constraints
8. Questions I should answer before sending this to Codex

## Output Format

Return:

1. Summary
2. Problems found
3. Missing questions
4. Suggested improvements
5. Recommended next step
```

---

# 10.2 Codex Build Prompt Template

```text
# Codex Build Prompt

You are working inside an existing code repository.

## Read First

Read these files before coding:

```text
REQUIREMENTS.md
DESIGN.md
SKILL.md
WORKFLOW.md
```

## Project Context

Project name: {{ project.name }}
Project type: {{ project.project_type }}
Current phase: {{ current_phase.name }}
Goal: {{ intake.project_goal }}

## Scope

Do only the current phase.

## Out of Scope

Do not implement future phases.
Do not add unrelated features.
Do not change production configuration.
Do not modify `.env`.

## Required Workflow

Before coding:

1. Inspect the existing project structure.
2. Summarize a short implementation blueprint.
3. List files you plan to create or edit.

During implementation:

1. Make the smallest safe changes.
2. Keep business logic out of views.
3. Use migrations for database changes.
4. Follow existing project conventions.

Verification:

Run available commands:

```bash
php artisan migrate
php artisan route:list
php artisan test
npm run build
```

If a command is unavailable, report it clearly.

## Final Response Format

Return:

1. What was implemented
2. Files changed
3. Migrations added
4. Verification results
5. Known limitations
```

---

# 10.3 Codex Review Prompt Template

```text
# Codex Review Prompt

You are reviewing the current implementation against the project requirements.

## Project Context

Project name: {{ project.name }}
Current phase: {{ current_phase.name }}

## Source Documents

### REQUIREMENTS.md

{{ documents.REQUIREMENTS }}

### DESIGN.md

{{ documents.DESIGN }}

### SKILL.md

{{ documents.SKILL }}

## Review Task

Review the codebase and check:

1. Requirement coverage
2. Bugs or incomplete features
3. Security risks
4. Performance risks
5. UI problems
6. Missing validation
7. Missing tests
8. Scope creep

## Rules

Do not refactor unless needed.
Do not implement future phases.
Do not change unrelated files.
If you fix issues, keep changes minimal.

## Output Format

Return:

1. Findings
2. Severity
3. Suggested fixes
4. Files inspected
5. Files changed, if any
6. Verification results
```

---

# 10.4 BMS AI Short Prompt Template

```text
สร้างหน้ารายงานจากข้อมูลนี้

เป้าหมาย:
{{ intake.project_goal }}

ข้อมูล:
{{ intake.data_source }}

หน้าจอต้องมี:
{{ intake.screens_required }}

ตัวกรอง:
{{ intake.filters_required }}

ข้อห้าม:
{{ intake.constraints }}

ให้ทำเฉพาะงานนี้ ห้ามทำเกินขอบเขต
```

---

# 10.5 Figma UI Prompt Template

```text
Create a clean and readable UI design for this system.

Product type:
{{ project.project_type }}

Goal:
{{ intake.project_goal }}

Users:
{{ intake.primary_users }}

Screens:
{{ intake.screens_required }}

Main components:
{{ intake.reports_required }}
{{ intake.charts_required }}

Filters:
{{ intake.filters_required }}

Visual style:
Use a clean, professional, clinical-style layout if this is a hospital or public health system.
Use clear hierarchy, readable tables, summary cards, accessible status badges, and error-prevention UI.

Do not create playful or decorative UI.
Do not use red except for errors, critical alerts, or destructive actions.
```

---

# 10.6 General AI Dev Prompt Template

```text
# General AI Dev Prompt

## Project

{{ project.name }}

## Goal

{{ intake.project_goal }}

## Problem

{{ intake.problem_statement }}

## Users

{{ intake.primary_users }}

## Data Source

{{ intake.data_source }}

## Task

Help implement or improve this project based on the following requirements.

## Requirements

{{ documents.REQUIREMENTS }}

## Design

{{ documents.DESIGN }}

## Skill / Working Rules

{{ documents.SKILL }}

## Rules

1. Think before coding.
2. Summarize the plan first.
3. Work phase by phase.
4. Do not implement unrelated features.
5. Verify the result.
6. Report changed files and limitations.

## Expected Output

Return a clear implementation plan or completed work summary.
```

---

## 11. Validation Rules

Prompt generation:

```text
prompt_type required
ai_profile_id required exists
current_phase nullable string
source_documents nullable array
```

Prompt update:

```text
content required string
status nullable in Draft,Generated,Edited,Need Review,Ready,Archived,Restored
```

Prompt template:

```text
name required
prompt_type required
content required
target_ai_profile_id nullable exists
is_active boolean
```

AI profile:

```text
name required
slug required unique
max_prompt_length nullable integer
boolean fields true/false
```

---

## 12. Safety Rules

ใช้กับ Phase 3:

```text
1. ห้ามส่ง prompt ออกไป AI API
2. ห้ามเก็บ API key
3. ห้ามเพิ่ม provider setting
4. ห้าม auto-execute prompt
5. ห้ามสั่ง Codex จากระบบโดยตรง
6. Prompt ต้อง preview ได้ก่อน copy/export
7. Prompt ที่สร้างต้องมีขอบเขตงานชัดเจน
8. Codex prompt ต้องมี out-of-scope เสมอ
9. BMS AI prompt ต้องสั้นและตรง
10. Prompt version เดิมต้องไม่ถูกลบเมื่อแก้ไข
```

---

## 13. Definition of Done

Phase 3 จะถือว่าเสร็จเมื่อ:

```text
- มี ai_profiles table และ seeder profile พื้นฐาน
- มี prompt_templates table และ seeder template พื้นฐาน
- มี generated_prompts table
- มี prompt_versions table
- เปิดหน้า prompt dashboard ของ project ได้
- generate prompt ได้อย่างน้อย 6 ประเภท
- copy prompt ได้
- download prompt เป็น .md ได้
- edit prompt แล้วสร้าง version ใหม่ได้
- ดู prompt version history ได้
- restore prompt version เก่าได้โดยสร้าง version ใหม่
- จัดการ prompt template ได้
- แก้ไข AI profile ได้
- export ZIP รวม prompt ล่าสุดได้
- ไม่มีการเรียก AI API จริง
- ไม่มี feature ของ Phase 4-8 ปนเข้ามา
```

---

## 14. Verification Commands

หลังทำเสร็จให้ Codex รันเท่าที่ project รองรับ:

```bash
php artisan migrate
php artisan db:seed
php artisan route:list
php artisan test
npm run build
```

ถ้าไม่มี test suite ให้แจ้งชัดเจน และให้ทดสอบ manual

Manual test:

```text
1. เปิด project ที่มี intake และ documents แล้ว
2. เปิดหน้า /projects/{project}/prompts
3. Generate GPT Analysis Prompt
4. Generate Codex Build Prompt
5. Generate BMS AI Short Prompt
6. Generate Figma UI Prompt
7. Copy prompt
8. Download prompt .md
9. Edit prompt แล้ว save
10. เปิด version history
11. Restore version เก่า
12. Export ZIP
13. เปิด ZIP แล้วตรวจว่ามี /prompts/*.md
```

---

## 15. Codex Prompt สำหรับทำ Phase 3

ใช้ prompt นี้กับ Codex:

```text
You are working on PHASE 3 — Prompt Factory only.

Read REQUIREMENTS.md and the current Laravel project structure first.

Do not implement Phase 4 AI Assisted Builder, AI Provider, AI Chat, Healthcare Presets, GitHub integration, Repo Context, or Direct Codex Execution.

Goal:
Implement a manual/template-based Prompt Factory that can generate, edit, version, copy, download, and export prompts for GPT, Codex, BMS AI, Figma AI, and General AI Dev.

Before coding:
1. Inspect existing migrations, models, controllers, routes, services, seeders, and views.
2. Summarize a short implementation blueprint.
3. List files you will create or edit.

Required work:
1. Add ai_profiles table/model/seeder.
2. Add prompt_templates table/model/seeder or update existing prompt_templates table.
3. Add generated_prompts table/model.
4. Add prompt_versions table/model.
5. Add PromptTemplateRenderService.
6. Add PromptGeneratorService.
7. Add PromptVersionService.
8. Add PromptProfileService.
9. Add PromptController, PromptTemplateController, PromptVersionController, and AiProfileController as needed.
10. Add Bootstrap 5 views for prompt dashboard, prompt view, prompt editor, template manager, profile editor, and prompt versions.
11. Update ZipExportService to include latest generated prompts.
12. Add routes and validation.

Rules:
- Do not call any AI API.
- Do not add API provider settings.
- Do not store API keys.
- Do not implement AI chat/interview/critic/generate modes.
- Do not add GitHub/repo integration.
- Do not execute prompts automatically.
- Do not delete old prompt versions.
- Do not overwrite prompt content without creating a new version.
- Keep business logic in services, not Blade.
- Use Bootstrap 5 and keep UI readable.

Verification:
Run:
php artisan migrate
php artisan db:seed
php artisan route:list
php artisan test
npm run build

If tests do not exist, report that clearly and provide manual test steps.

Final response:
- Summarize what was implemented.
- List files changed.
- List migrations added.
- List seeders added or updated.
- List verification results.
- List any known limitations.
```

---

## 16. Out of Scope

ห้ามทำใน Phase 3:

```text
AI Provider
AI API Call
AI Chat
AI Interview Mode
AI Critic Mode
AI Generate Documents
Sensitive Data Masking for AI Send
Healthcare Preset
HOSxP Preset
GitHub Integration
Repo Context
Direct Codex Execution
Team Permission
Multi-user Role System
Realtime Collaboration
```

