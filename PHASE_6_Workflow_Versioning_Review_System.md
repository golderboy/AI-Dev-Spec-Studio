# PHASE 6 — Workflow, Versioning & Review System

## ใช้ไฟล์นี้เพื่ออะไร

ไฟล์นี้เป็น requirement เฉพาะเฟสสำหรับให้ Codex ทำงานต่อจาก:

```text
PHASE 1 — Project Foundation & Manual Spec Builder
PHASE 2 — Document Builder & Quality Gate
PHASE 3 — Prompt Factory
PHASE 4 — AI Assisted Builder
PHASE 4C — Local AI / Open-source Model Provider optional
PHASE 5 — Healthcare & Clinical UI Preset
```

**Codex ต้องทำเฉพาะ PHASE 6 — Workflow, Versioning & Review System เท่านั้น**

Phase 6 คือการเพิ่มระบบติดตามสถานะงาน, ตรวจทานเอกสาร, จัดการ version, บันทึก review note, กำหนด Definition of Done ต่อ phase และป้องกันการ export prompt ไปให้ AI Dev ทั้งที่ requirement ยังไม่พร้อม

---

## 1. Phase Goal

เพิ่มระบบ Workflow + Review Layer ให้ AI Dev Spec Studio สามารถควบคุมโปรเจคที่ซับซ้อนขึ้นได้ โดยไม่หลงว่าโปรเจคอยู่ขั้นตอนไหน เอกสาร version ไหนพร้อมใช้ และ phase ไหนผ่าน Definition of Done แล้ว

Phase 6 ต้องทำให้ระบบสามารถ:

```text
1. แสดง workflow board ของแต่ละ project
2. แสดงสถานะงานตั้งแต่ Intake → Done
3. กำหนด phase ของโปรเจคได้
4. กำหนด Definition of Done ต่อ phase ได้
5. เพิ่ม review note ต่อ project/document/prompt/phase ได้
6. ดู version history ของ document/prompt แบบใช้งานง่ายขึ้น
7. compare version แบบพื้นฐานได้
8. mark เอกสาร/prompt เป็น Ready ได้
9. เตือนก่อน export ถ้า Quality Gate หรือ DoD ยังไม่ผ่าน
10. สร้าง Review Summary สำหรับส่งให้ GPT/Codex ตรวจต่อได้
```

---

## 2. Important Scope Boundary

Phase 6 ทำเฉพาะ Workflow, Versioning และ Review System

ห้ามทำ:

```text
- ห้ามทำ GitHub Integration
- ห้ามอ่าน repo จริง
- ห้ามสั่ง Codex execute โดยตรง
- ห้ามทำ Direct Command Execution
- ห้ามทำ Team Permission ซับซ้อน
- ห้ามทำ Realtime Collaboration
- ห้ามทำ Notification จริง
- ห้ามทำ deployment pipeline
- ห้าม connect production database
```

---

## 3. Core Workflow

ระบบควรทำงานตาม flow นี้:

```text
Project
↓
Project Workflow Board
↓
Phase Definitions
↓
Document/Prompt Review
↓
Quality Gate
↓
Definition of Done Check
↓
Ready for Export / Blocked
↓
Export Documents & Prompts
```

ระบบต้องช่วยตอบคำถามสำคัญ:

```text
ตอนนี้โปรเจคอยู่ขั้นไหน
เอกสารไหนพร้อมใช้
prompt ไหนยังต้องแก้
phase ไหนผ่าน DoD แล้ว
มี note หรือ issue อะไรค้างอยู่
ควรส่งต่อ Codex ได้หรือยัง
```

---

## 4. Workflow States

ระบบต้องมี workflow states ขั้นต่ำดังนี้:

```text
Intake
Need Info
Blueprint
Document Draft
Quality Review
Prompt Ready
Exported
In Development
Done
Archived
```

คำอธิบาย:

| State | Meaning |
|---|---|
| Intake | กำลังเก็บข้อมูลโปรเจค |
| Need Info | ข้อมูลยังไม่ครบ ต้องถามเพิ่ม |
| Blueprint | กำลังวางแผน phase/module |
| Document Draft | เอกสารกำลังร่างหรือแก้ไข |
| Quality Review | กำลังตรวจความครบและความเสี่ยง |
| Prompt Ready | prompt พร้อมส่งให้ AI Dev |
| Exported | export package แล้ว |
| In Development | ส่งต่อ AI Dev/Codex หรือกำลังพัฒนา |
| Done | งานเสร็จตาม DoD |
| Archived | เก็บถาวร ไม่ใช้งาน |

---

## 5. Main Features

### 5.1 Project Workflow Board

ต้องมีหน้า workflow board ต่อ project:

```text
/projects/{project}/workflow
```

ต้องแสดง:

```text
- Project name
- Current workflow state
- Readiness score
- Quality Gate summary
- Phase progress
- Document readiness
- Prompt readiness
- Open review notes
- Export readiness
```

Action:

```text
- Change workflow state
- Add review note
- Run Quality Gate
- Open Documents
- Open Prompts
- Export Readiness Check
```

MVP ทำเป็น list หรือ board ได้ ไม่จำเป็นต้อง drag-and-drop

---

### 5.2 Workflow State Management

ผู้ใช้ต้องเปลี่ยน workflow state ได้แบบ manual

เมื่อเปลี่ยน state ต้องบันทึก history:

```text
from_state
to_state
note
changed_at
```

ถ้าเปลี่ยนเป็น `Prompt Ready`, `Exported`, `In Development`, `Done` ต้องตรวจ readiness ก่อน

ถ้า readiness ยังไม่ผ่าน ให้แสดง warning แต่ไม่ต้อง block ทุกกรณี ยกเว้นผู้ใช้เปิด strict mode

---

### 5.3 Phase Definitions

แต่ละ project ต้องกำหนด phase ได้

Field ต่อ phase:

```text
phase_name
phase_order
description
scope
out_of_scope
definition_of_done
status
started_at
completed_at
```

Phase status:

```text
Not Started
In Progress
Need Review
Passed
Blocked
Skipped
```

หน้าที่ต้องมี:

```text
/projects/{project}/phases
/projects/{project}/phases/{phase}/edit
```

---

### 5.4 Definition of Done Per Phase

แต่ละ phase ต้องมี DoD checklist

DoD item field:

```text
item_label
is_required
status
evidence_note
checked_at
```

DoD status:

```text
pending
passed
failed
waived
```

คำนวณ phase completion:

```text
passed_count / total_required_count * 100
```

ถ้ามี item `failed` หรือ `pending` ต้องถือว่ายังไม่ผ่าน ยกเว้น item นั้นถูก mark เป็น `waived`

---

### 5.5 Review Notes

ผู้ใช้ต้องเพิ่ม review note ได้กับ:

```text
Project
Phase
Document
Document Version
Generated Prompt
Prompt Version
Quality Check
AI Run
```

MVP อย่างน้อยต้องรองรับ:

```text
Project
Phase
Document
Generated Prompt
```

Review note fields:

```text
title
content
reviewable_type
reviewable_id
status
severity
source_type
created_at
updated_at
```

Review note status:

```text
open
in_progress
resolved
wont_fix
```

Severity:

```text
info
low
medium
high
critical
```

Source type:

```text
manual
quality_gate
ai_review
codex_review
```

ต้องมีหน้า:

```text
/projects/{project}/reviews
```

และมี filter:

```text
status
severity
reviewable_type
source_type
```

---

### 5.6 Document Review Integration

ในหน้า document detail/editor ต้องแสดง:

```text
- Review notes ของ document นั้น
- ปุ่ม Add Review Note
- สถานะ document readiness
- version ล่าสุด
- compare กับ version ก่อนหน้า
```

ถ้ามี review note severity `critical` หรือ `high` ที่ยัง open อยู่ เอกสารไม่ควรแสดงเป็น Ready โดยไม่เตือน

---

### 5.7 Prompt Review Integration

ในหน้า generated prompt detail/editor ต้องแสดง:

```text
- Review notes ของ prompt นั้น
- ปุ่ม Add Review Note
- Prompt readiness
- version ล่าสุด
- compare กับ version ก่อนหน้า
```

ถ้า prompt เป็น Codex prompt ต้องตรวจว่าอย่างน้อยมี:

```text
Current phase
Scope
Out of scope
Verification commands
Final response format
```

ถ้าไม่มี ต้อง warning ใน review/readiness

---

### 5.8 Version Compare

เพิ่ม compare version แบบพื้นฐานสำหรับ:

```text
Document Version
Prompt Version
```

URL แนะนำ:

```text
/projects/{project}/documents/{document}/versions/compare?from=1&to=2
/projects/{project}/prompts/{generatedPrompt}/versions/compare?from=1&to=2
```

MVP ทำ compare แบบง่าย:

```text
- แสดง version A ด้านซ้าย
- แสดง version B ด้านขวา
- แสดง metadata ของ version
- highlight แบบง่ายหรือไม่ highlight ก็ได้
```

---

### 5.9 Readiness Check Before Export

ก่อน export ZIP หรือ copy Codex prompt ต้องมี readiness check

ตรวจขั้นต่ำ:

```text
- Project intake มีข้อมูลหลักครบ
- Quality Gate ไม่มี critical fail
- REQUIREMENTS.md มี status Ready หรือ Need Review พร้อม warning
- DESIGN.md มี content
- SKILL.md มี content
- Codex prompt มี phase/scope/out-of-scope/verification
- Current phase มี Definition of Done
- ไม่มี open review note severity critical
```

ผลลัพธ์:

```text
Ready
Warning
Blocked
```

ถ้า `Blocked` ต้องไม่ export ใน strict mode  
ถ้าไม่ strict mode ให้ export ได้ แต่ต้องแสดง warning ชัดเจน

---

### 5.10 Review Summary Generator

ระบบต้องสร้าง Review Summary เป็น Markdown ได้

ชื่อไฟล์:

```text
REVIEW_SUMMARY.md
```

เนื้อหาต้องมี:

```text
Project summary
Current workflow state
Current phase
Quality Gate summary
Open critical/high review notes
Document readiness
Prompt readiness
Phase DoD status
Export readiness
Recommended next action
```

ไฟล์นี้ต้องรวมใน ZIP export หลังทำ Phase 6

---

### 5.11 Lock / Mark Ready

ระบบต้องมีปุ่ม mark ready สำหรับ document/prompt/phase

Behavior:

```text
- ถ้าไม่มี issue สำคัญ ให้ mark Ready ได้
- ถ้ามี open critical/high review note ให้ warning
- ถ้า Quality Gate fail ให้ warning
- ถ้า force mark ready ให้ต้องใส่เหตุผล
```

ไม่ต้องทำ lock แบบ security จริงใน MVP  
ให้ทำเป็น status + warning ก็พอ

---

## 6. Database Requirements

### 6.1 workflow_states

```text
workflow_states
- id
- name string
- slug string unique
- description text nullable
- sort_order integer default 0
- is_active boolean default true
- created_at
- updated_at
```

Seed states:

```text
intake
need-info
blueprint
document-draft
quality-review
prompt-ready
exported
in-development
done
archived
```

---

### 6.2 project_workflow_histories

```text
project_workflow_histories
- id
- project_id
- from_state_id nullable
- to_state_id
- note text nullable
- changed_by_mode string nullable
- created_at
- updated_at
```

ถ้าต้องการเก็บ state ปัจจุบัน ให้เพิ่มใน `projects`:

```text
current_workflow_state_id nullable
```

---

### 6.3 phase_definitions

```text
phase_definitions
- id
- project_id
- phase_name string
- phase_order integer default 0
- description text nullable
- scope longtext nullable
- out_of_scope longtext nullable
- definition_of_done longtext nullable
- status string default 'Not Started'
- started_at nullable
- completed_at nullable
- created_at
- updated_at
```

Index:

```text
project_id
status
phase_order
```

---

### 6.4 phase_checklist_items

```text
phase_checklist_items
- id
- phase_definition_id
- item_label string
- is_required boolean default true
- status string default 'pending'
- evidence_note text nullable
- checked_at nullable
- created_at
- updated_at
```

---

### 6.5 review_notes

ใช้ polymorphic relation ได้

```text
review_notes
- id
- project_id
- reviewable_type string nullable
- reviewable_id unsignedBigInteger nullable
- title string
- content longtext
- status string default 'open'
- severity string default 'medium'
- source_type string default 'manual'
- created_at
- updated_at
```

Index:

```text
project_id
reviewable_type + reviewable_id
status
severity
source_type
```

---

### 6.6 export_readiness_checks

```text
export_readiness_checks
- id
- project_id
- status string
- score integer nullable
- result_json json nullable
- checked_at nullable
- created_at
- updated_at
```

Status:

```text
ready
warning
blocked
```

---

## 7. Model Relationships

```text
Project belongsTo WorkflowState as currentWorkflowState
Project hasMany ProjectWorkflowHistory
Project hasMany PhaseDefinition
Project hasMany ReviewNote
Project hasMany ExportReadinessCheck

WorkflowState hasMany Project as current projects
WorkflowState hasMany ProjectWorkflowHistory as from/to

ProjectWorkflowHistory belongsTo Project
ProjectWorkflowHistory belongsTo WorkflowState as fromState
ProjectWorkflowHistory belongsTo WorkflowState as toState

PhaseDefinition belongsTo Project
PhaseDefinition hasMany PhaseChecklistItem
PhaseDefinition morphMany ReviewNote

PhaseChecklistItem belongsTo PhaseDefinition

ReviewNote belongsTo Project
ReviewNote morphTo reviewable

ExportReadinessCheck belongsTo Project
```

เพิ่ม review notes ให้ Document/GeneratedPrompt ถ้ามี model อยู่แล้ว:

```text
Document morphMany ReviewNote
GeneratedPrompt morphMany ReviewNote
```

---

## 8. Service Requirements

### 8.1 WorkflowService

```text
- getCurrentState(Project $project)
- changeState(Project $project, WorkflowState $state, ?string $note)
- recordHistory()
- getWorkflowSummary(Project $project)
- canMoveToState(Project $project, WorkflowState $state)
```

### 8.2 PhaseDefinitionService

```text
- createDefaultPhases(Project $project)
- createPhase()
- updatePhase()
- updatePhaseStatus()
- calculatePhaseCompletion()
- checkDefinitionOfDone()
```

### 8.3 ReviewNoteService

```text
- createNote()
- updateStatus()
- getOpenNotes(Project $project)
- getCriticalOpenNotes(Project $project)
- getNotesForReviewable()
```

### 8.4 VersionCompareService

```text
- compareDocumentVersions(DocumentVersion $from, DocumentVersion $to)
- comparePromptVersions(PromptVersion $from, PromptVersion $to)
- buildSideBySideCompare()
```

### 8.5 ExportReadinessService

```text
- run(Project $project)
- checkQualityGate()
- checkRequiredDocuments()
- checkRequiredPrompts()
- checkCurrentPhaseDod()
- checkOpenCriticalReviews()
- checkCodexPromptStructure()
- calculateScore()
- returnStatus()
```

Return format:

```php
[
    'status' => 'ready|warning|blocked',
    'score' => 85,
    'items' => [
        [
            'key' => 'quality_gate',
            'status' => 'pass|warning|fail',
            'message' => 'Quality Gate passed',
            'severity' => 'info|warning|critical',
        ],
    ],
]
```

### 8.6 ReviewSummaryService

```text
- generate(Project $project)
- buildProjectSummary()
- buildWorkflowSummary()
- buildQualitySummary()
- buildReviewNoteSummary()
- buildDocumentReadiness()
- buildPromptReadiness()
- buildPhaseDodSummary()
```

Output เป็น Markdown สำหรับ `REVIEW_SUMMARY.md`

---

## 9. Controller Requirements

เพิ่มหรือปรับ controller:

```text
WorkflowController
ProjectPhaseController
PhaseChecklistController
ReviewNoteController
VersionCompareController
ExportReadinessController
ReviewSummaryController
```

Routes แนะนำ:

```php
Route::get('/projects/{project}/workflow', [WorkflowController::class, 'show']);
Route::patch('/projects/{project}/workflow/state', [WorkflowController::class, 'updateState']);

Route::get('/projects/{project}/phases', [ProjectPhaseController::class, 'index']);
Route::get('/projects/{project}/phases/create', [ProjectPhaseController::class, 'create']);
Route::post('/projects/{project}/phases', [ProjectPhaseController::class, 'store']);
Route::get('/projects/{project}/phases/{phaseDefinition}/edit', [ProjectPhaseController::class, 'edit']);
Route::put('/projects/{project}/phases/{phaseDefinition}', [ProjectPhaseController::class, 'update']);
Route::patch('/projects/{project}/phases/{phaseDefinition}/status', [ProjectPhaseController::class, 'updateStatus']);

Route::post('/projects/{project}/phases/{phaseDefinition}/checklist', [PhaseChecklistController::class, 'store']);
Route::patch('/projects/{project}/phases/{phaseDefinition}/checklist/{phaseChecklistItem}', [PhaseChecklistController::class, 'update']);

Route::get('/projects/{project}/reviews', [ReviewNoteController::class, 'index']);
Route::post('/projects/{project}/reviews', [ReviewNoteController::class, 'store']);
Route::patch('/projects/{project}/reviews/{reviewNote}', [ReviewNoteController::class, 'update']);
Route::patch('/projects/{project}/reviews/{reviewNote}/status', [ReviewNoteController::class, 'updateStatus']);

Route::get('/projects/{project}/documents/{document}/versions/compare', [VersionCompareController::class, 'compareDocuments']);
Route::get('/projects/{project}/prompts/{generatedPrompt}/versions/compare', [VersionCompareController::class, 'comparePrompts']);

Route::get('/projects/{project}/export-readiness', [ExportReadinessController::class, 'show']);
Route::post('/projects/{project}/export-readiness/run', [ExportReadinessController::class, 'run']);

Route::get('/projects/{project}/review-summary', [ReviewSummaryController::class, 'show']);
Route::post('/projects/{project}/review-summary/generate', [ReviewSummaryController::class, 'generate']);
```

---

## 10. UI Requirements

ใช้ Bootstrap 5 ต่อจาก phase ก่อนหน้า

### 10.1 Workflow Board Page

ต้องมี:

```text
- Project header
- Current state badge
- Readiness score
- Workflow state list
- Phase progress cards
- Document readiness panel
- Prompt readiness panel
- Open review notes panel
- Export readiness panel
```

Action buttons:

```text
Run Quality Gate
Run Export Readiness
Add Review Note
Open Phases
Open Documents
Open Prompts
Export ZIP
```

### 10.2 Phase Page

ต้องมี:

```text
- Phase list
- Status badge
- Completion percentage
- DoD checklist summary
- Edit button
- Add phase button
```

Phase edit page:

```text
- phase name
- phase order
- description
- scope
- out of scope
- definition of done
- checklist items
- status selector
```

### 10.3 Review Notes Page

ต้องมี:

```text
- Review note list
- Filter by status
- Filter by severity
- Filter by type
- Add note button
- Mark resolved button
```

### 10.4 Version Compare Page

MVP layout:

```text
- Header with from/to version
- Left panel: Version A
- Right panel: Version B
- Metadata above each panel
- Back button
```

### 10.5 Export Readiness Page

ต้องแสดง:

```text
- Overall status: Ready / Warning / Blocked
- Score
- Checklist items
- Critical blockers
- Suggested fixes
- Button: Go to Quality Gate
- Button: Go to Documents
- Button: Go to Prompts
```

---

## 11. Readiness Score Rules

คำนวณคะแนนแบบง่าย:

```text
pass = 1
warning = 0.5
fail = 0
score = total_score / total_items * 100
```

Status:

```text
Ready = score >= 90 และไม่มี critical fail
Warning = score >= 60 แต่มี warning/fail ที่ไม่ critical
Blocked = score < 60 หรือมี critical fail
```

Critical fail ตัวอย่าง:

```text
ไม่มี REQUIREMENTS.md
ไม่มี project goal
ไม่มี data source
ไม่มี Codex prompt แต่จะ export ให้ Codex
มี open review note severity critical
ไม่มี DoD ของ current phase
```

---

## 12. Export Integration

ปรับ `ZipExportService` หรือ export flow ให้เรียก Export Readiness ก่อน export

Behavior:

```text
1. Run export readiness
2. ถ้า Ready → export ได้
3. ถ้า Warning → แสดง warning และให้ confirm
4. ถ้า Blocked → ถ้า strict mode เปิดอยู่ ให้ block export
5. ถ้าไม่ strict mode ให้ export ได้หลัง confirm พร้อมใส่ REVIEW_SUMMARY.md
```

ZIP หลัง Phase 6 ต้องรวม:

```text
/documents/*.md
/prompts/*.md
/review/REVIEW_SUMMARY.md
/review/EXPORT_READINESS.md
```

ถ้า review summary ยังไม่เคย generate ให้สร้างล่าสุดตอน export

---

## 13. Prompt Factory Integration

Codex Build Prompt หลัง Phase 6 ควรดึงข้อมูลเพิ่ม:

```text
Current workflow state
Current phase
Phase scope
Phase out-of-scope
Definition of Done
Open critical/high review notes
Export readiness result
```

ถ้ามี blocker ต้องเพิ่มใน prompt:

```text
Known blockers before implementation:
- ...
```

Codex prompt ต้องยังมีข้อความ:

```text
Do only the current phase.
Do not implement future phases.
Run verification commands.
Summarize changed files and test results.
```

---

## 14. AI Assisted Builder Integration

ถ้ามี Phase 4 แล้ว ให้ AI Workspace สามารถใช้ context เพิ่มได้:

```text
[ ] Workflow Summary
[ ] Phase Definition
[ ] Review Notes
[ ] Export Readiness Result
```

ไม่ต้องเรียก AI อัตโนมัติ แค่เพิ่ม context option

---

## 15. Healthcare Preset Integration

ถ้ามี Phase 5 แล้ว Export Readiness ต้องตรวจเพิ่ม:

```text
Healthcare preset applied หรือไม่
Sensitive data rules มีหรือไม่
Clinical UI rules มีหรือไม่
HOSxP SQL SELECT-only rule มีหรือไม่ ถ้า project type เป็น HOSxP SQL Report
```

ถ้าไม่มีให้ warning หรือ critical ตามความเสี่ยง

---

## 16. Validation Rules

Workflow state update:

```text
workflow_state_id required exists
note nullable string
force_update nullable boolean
```

Phase create/update:

```text
phase_name required string
phase_order required integer
description nullable string
scope nullable string
out_of_scope nullable string
definition_of_done nullable string
status required in Not Started,In Progress,Need Review,Passed,Blocked,Skipped
```

Checklist item:

```text
item_label required string
is_required boolean
status required in pending,passed,failed,waived
evidence_note nullable string
```

Review note:

```text
title required string
content required string
status required in open,in_progress,resolved,wont_fix
severity required in info,low,medium,high,critical
source_type required in manual,quality_gate,ai_review,codex_review
reviewable_type nullable string
reviewable_id nullable integer
```

Version compare:

```text
from required integer
to required integer
from != to
```

---

## 17. Safety Rules

ใช้กับ Phase 6:

```text
1. ห้ามลบ version history
2. ห้ามลบ review note ถาวรใน MVP ให้เปลี่ยน status แทน
3. ห้าม export โดยไม่เตือนถ้ามี critical blocker
4. ห้าม mark Ready โดยไม่เตือนถ้ามี open critical/high review note
5. ห้าม auto-send review summary ไป AI
6. ห้าม execute command
7. ห้ามเชื่อม GitHub
8. ห้ามแตะ production database
9. ห้ามทำ permission system ซับซ้อนในเฟสนี้
```

---

## 18. Definition of Done

Phase 6 จะถือว่าเสร็จเมื่อ:

```text
- มี workflow_states table และ seeder
- มี project_workflow_histories table
- มี phase_definitions table
- มี phase_checklist_items table
- มี review_notes table
- มี export_readiness_checks table
- เปิดหน้า /projects/{project}/workflow ได้
- เปลี่ยน workflow state ได้และมี history
- สร้าง/แก้ phase ได้
- เพิ่ม DoD checklist ต่อ phase ได้
- update checklist status ได้
- เพิ่ม review note ได้
- filter review note ได้
- document/prompt detail แสดง review note ได้
- compare document versions ได้แบบ side-by-side
- compare prompt versions ได้แบบ side-by-side
- run export readiness ได้
- export ZIP รวม REVIEW_SUMMARY.md และ EXPORT_READINESS.md ได้
- Prompt Factory ดึง workflow/phase/review context ได้
- ไม่มี GitHub/Repo/Codex Execution ปนเข้ามา
```

---

## 19. Verification Commands

หลังทำเสร็จให้ Codex รัน:

```bash
php artisan migrate
php artisan db:seed
php artisan route:list
php artisan test
npm run build
```

Manual test:

```text
1. เปิด project เดิม
2. เข้า /projects/{project}/workflow
3. เปลี่ยน state จาก Intake เป็น Document Draft
4. ตรวจ workflow history
5. เข้า /projects/{project}/phases
6. สร้าง phase ใหม่
7. เพิ่ม DoD checklist 3 รายการ
8. mark checklist เป็น passed/failed
9. เพิ่ม review note severity critical
10. run export readiness
11. ตรวจว่า status เป็น Blocked หรือ Warning
12. resolve review note
13. run export readiness อีกครั้ง
14. เปิด document version compare
15. เปิด prompt version compare
16. export ZIP
17. ตรวจว่ามี /review/REVIEW_SUMMARY.md และ /review/EXPORT_READINESS.md
```

---

## 20. Codex Prompt สำหรับทำ Phase 6

ใช้ prompt นี้กับ Codex:

```text
You are working on PHASE 6 — Workflow, Versioning & Review System only.

Read REQUIREMENTS.md and the current Laravel project structure first.

Do not implement Phase 7 Repo Context, GitHub integration, Direct Codex Execution, command execution, team permissions, or realtime collaboration.

Goal:
Add workflow tracking, project phases, Definition of Done checklist, review notes, version compare, export readiness checks, and review summary export.

Before coding:
1. Inspect existing migrations, models, controllers, routes, services, seeders, and views.
2. Summarize a short implementation blueprint.
3. List files you will create or edit.

Required work:
1. Add workflow_states table/model/seeder.
2. Add project_workflow_histories table/model.
3. Add current_workflow_state_id to projects if needed.
4. Add phase_definitions table/model.
5. Add phase_checklist_items table/model.
6. Add review_notes table/model with polymorphic relation.
7. Add export_readiness_checks table/model.
8. Add WorkflowService.
9. Add PhaseDefinitionService.
10. Add ReviewNoteService.
11. Add VersionCompareService.
12. Add ExportReadinessService.
13. Add ReviewSummaryService.
14. Add WorkflowController.
15. Add ProjectPhaseController.
16. Add PhaseChecklistController.
17. Add ReviewNoteController.
18. Add VersionCompareController.
19. Add ExportReadinessController.
20. Add ReviewSummaryController.
21. Add Bootstrap 5 views for workflow board, phase management, review notes, version compare, export readiness.
22. Integrate export readiness into ZIP export.
23. Include REVIEW_SUMMARY.md and EXPORT_READINESS.md in ZIP export.
24. Add workflow/phase/review context to Prompt Factory if Phase 3 exists.

Rules:
- Do not delete version history.
- Do not delete review notes permanently.
- Do not export without warning when critical blockers exist.
- Do not execute commands.
- Do not connect GitHub.
- Do not implement repo context.
- Do not add direct Codex execution.
- Keep business logic in services, not Blade.
- Use Bootstrap 5 and keep UI readable.
- Do not implement future phases.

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
- Explain how to use workflow board and export readiness.
- List known limitations.
```

---

## 21. Out of Scope

ห้ามทำใน Phase 6:

```text
Repo Context
GitHub Integration
Direct Codex Execution
Direct command execution
Production deployment
Production database connection
Team permission
Multi-user approval workflow
Realtime collaboration
Notification system
Cloud backup
Template marketplace
```
