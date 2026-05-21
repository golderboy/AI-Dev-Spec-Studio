# PHASE 2 — Document Builder & Quality Gate

## ใช้ไฟล์นี้เพื่ออะไร

ไฟล์นี้เป็น requirement เฉพาะเฟสสำหรับให้ Codex ทำงานต่อจาก **PHASE 1 — Project Foundation & Manual Spec Builder**

**Codex ต้องทำเฉพาะ Phase 2 เท่านั้น**  
ห้ามข้ามไปทำ AI Integration, Prompt Factory, Healthcare Preset, Repo Integration หรือฟีเจอร์ของ Phase อื่น

---

## 1. Phase Goal

เพิ่มระบบจัดการเอกสารและระบบตรวจความครบของ requirement เพื่อให้เอกสารที่สร้างจาก Phase 1 มีคุณภาพพอสำหรับส่งต่อให้ GPT, Codex หรือ AI Dev อื่น ๆ

Phase 2 ต้องทำให้ระบบสามารถ:

```text
1. เปิดดูเอกสารที่ generate แล้ว
2. แก้ไขเอกสารได้
3. บันทึก version ใหม่ได้
4. ดูประวัติ version ได้
5. ตรวจ requirement ว่าข้อมูลครบหรือยัง
6. แสดง missing information
7. regenerate เอกสารได้โดยไม่ทำ version เก่าหาย
8. export ใช้เอกสาร version ล่าสุดเสมอ
```

---

## 2. Assumption

ก่อนเริ่ม Phase 2 ให้ถือว่ามี Phase 1 แล้ว:

```text
- Laravel project ทำงานได้
- MySQL migration ของ Phase 1 มีแล้ว
- มี projects
- มี project_intakes
- มี documents
- มี document_templates
- มีหน้า project list/detail
- มี intake wizard
- มี manual document generator
- export markdown/zip ได้ในระดับพื้นฐาน
```

ถ้า Phase 1 ยังไม่มีบางส่วน ให้ทำเฉพาะส่วนที่จำเป็นเพื่อให้ Phase 2 ใช้งานได้ แต่ห้ามขยาย scope เกิน Phase 2

---

## 3. Main Features

# 3.1 Document Builder

## Requirement

ต้องมีหน้าจัดการเอกสารของแต่ละโปรเจค

หน้าหลัก:

```text
/projects/{project}/documents
```

ต้องแสดง:

```text
- รายการเอกสารทั้งหมดของโปรเจค
- document type
- document title
- current status
- current version
- last updated
- ปุ่ม View/Edit
- ปุ่ม Regenerate
- ปุ่ม Copy
- ปุ่ม Download .md
```

เอกสารที่ต้องรองรับอย่างน้อย:

```text
PROJECT_BRIEF.md
REQUIREMENTS.md
DESIGN.md
SKILL.md
CODEX_PROMPT.md
```

---

# 3.2 Document Editor

## Requirement

ต้องมีหน้าแก้ไขเอกสาร

URL แนะนำ:

```text
/projects/{project}/documents/{document}/edit
```

หน้าจอต้องมี:

```text
- ชื่อเอกสาร
- document type
- status badge
- textarea สำหรับแก้ markdown
- ปุ่ม Save New Version
- ปุ่ม Preview
- ปุ่ม Copy Markdown
- ปุ่ม Back to Documents
```

MVP ใช้ `textarea` ก่อน ไม่ต้องเพิ่ม markdown editor ซับซ้อน

## Save Behavior

เมื่อกด Save:

```text
1. ห้าม overwrite version เดิมแบบไม่มีประวัติ
2. ต้องสร้าง document_versions record ใหม่
3. ต้อง update content ล่าสุดใน documents
4. ต้องเพิ่ม version_number
5. ต้อง update status เป็น Edited
```

---

# 3.3 Document Version History

## Requirement

เอกสารแต่ละไฟล์ต้องมี version history

URL แนะนำ:

```text
/projects/{project}/documents/{document}/versions
```

ต้องแสดง:

```text
- version number
- created_at
- created_by_mode เช่น generated/manual_edit/regenerated
- status
- ปุ่ม View
- ปุ่ม Restore
```

## Version Restore

เมื่อ restore version เก่า:

```text
1. ห้ามลบ version ปัจจุบัน
2. ต้องสร้าง version ใหม่จาก content ที่ restore
3. update documents.content เป็น content ที่ restore
4. status เป็น Edited หรือ Restored
```

---

# 3.4 Quality Gate

## Requirement

ต้องมีระบบตรวจความครบของ requirement จากข้อมูล project + intake + documents

URL แนะนำ:

```text
/projects/{project}/quality
```

ต้องแสดง checklist อย่างน้อย:

```text
มีชื่อโปรเจค
มีเป้าหมายระบบ
มีปัญหาที่ต้องการแก้
มีผู้ใช้งานหลัก
มีประเภทระบบ
มี data source
ระบุ read-only/read-write ชัดเจน
มีหน้าจอหลัก
มีตัวกรองที่ต้องใช้
มีรายงาน/ตาราง/กราฟที่ต้องแสดง
มีข้อห้าม
มี non-goals
มี Definition of Done
มี target AI
มี prompt สำหรับ AI เป้าหมาย
มีข้อกำหนดด้านความปลอดภัย
```

แต่ละรายการต้องมีสถานะ:

```text
Pass
Warning
Fail
```

หรือใช้ค่า:

```text
ready
incomplete
missing
```

ต้องแสดงข้อความอธิบาย เช่น:

```text
❌ ยังไม่ระบุ data source
⚠️ ระบุผู้ใช้งานแล้ว แต่ยังไม่ระบุสิทธิ์หรือบทบาท
✅ มีข้อห้ามของระบบแล้ว
```

---

# 3.5 Missing Information Detector

## Requirement

ระบบต้องตรวจข้อมูลที่ยังว่างหรือไม่สมบูรณ์จาก `project_intakes`

ตัวอย่าง rule:

```text
ถ้า project_goal ว่าง → missing
ถ้า problem_statement ว่าง → missing
ถ้า primary_users ว่าง → missing
ถ้า data_source ว่าง → missing
ถ้า read_write_mode เป็น Unknown → incomplete
ถ้า screens_required ว่าง → missing
ถ้า constraints ว่าง → warning
ถ้า target_ai_tools ว่าง → missing
```

Output ต้องนำไปแสดงในหน้า Quality Gate

---

# 3.6 Regenerate Document Safely

## Requirement

ต้องสามารถ regenerate เอกสารจาก intake/template ใหม่ได้

เงื่อนไขสำคัญ:

```text
1. ห้ามลบ content เดิม
2. ต้องสร้าง version ใหม่ทุกครั้ง
3. ต้องระบุ created_by_mode = regenerated
4. ต้องแสดงคำเตือนก่อน regenerate
5. ต้องให้ผู้ใช้เห็นว่า regenerate จะสร้าง version ใหม่ ไม่ใช่ลบของเดิม
```

---

# 3.7 Document Status

เอกสารต้องมีสถานะ:

```text
Draft
Generated
Edited
Need Review
Ready
Restored
```

ผู้ใช้ต้องเปลี่ยน status ได้อย่างน้อย:

```text
Need Review
Ready
Draft
```

ระบบเปลี่ยนอัตโนมัติได้:

```text
Generated เมื่อสร้างจาก template ครั้งแรก
Edited เมื่อผู้ใช้ save เอกสาร
Restored เมื่อ restore จาก version เก่า
```

---

# 3.8 Export Latest Version

## Requirement

Export ZIP ต้องใช้เอกสาร version ล่าสุดจาก `documents.content`

ห้าม export version เก่าถ้า user ไม่ได้เลือกเฉพาะ

ZIP ต้องรวม:

```text
PROJECT_BRIEF.md
REQUIREMENTS.md
DESIGN.md
SKILL.md
CODEX_PROMPT.md
```

ถ้ามีเอกสารใดยังไม่มี content ให้ใส่ไฟล์ placeholder พร้อมข้อความ:

```text
This document has not been generated yet.
```

---

## 4. Database Requirements

# 4.1 document_versions

สร้าง migration:

```text
document_versions
- id
- document_id
- project_id
- version_number
- content longtext
- status string
- created_by_mode string
- created_at
- updated_at
```

Index:

```text
document_id
project_id
document_id + version_number
```

Relationship:

```text
Project hasMany DocumentVersion
Document hasMany DocumentVersion
DocumentVersion belongsTo Project
DocumentVersion belongsTo Document
```

---

# 4.2 quality_checks

สร้าง migration:

```text
quality_checks
- id
- project_id
- checklist_key
- checklist_label
- status
- message text nullable
- severity string nullable
- checked_at nullable
- created_at
- updated_at
```

ค่า status:

```text
pass
warning
fail
```

ค่า severity:

```text
info
warning
critical
```

Index:

```text
project_id
checklist_key
status
```

---

## 5. Service Requirements

# 5.1 DocumentVersionService

หน้าที่:

```text
- createInitialVersion(document)
- saveNewVersion(document, content, status, createdByMode)
- restoreVersion(document, version)
- getNextVersionNumber(document)
```

# 5.2 QualityCheckService

หน้าที่:

```text
- run(Project $project)
- checkProjectIdentity()
- checkProjectIntake()
- checkDocuments()
- getMissingInformation()
```

Output ควรเป็น array ที่ controller เอาไป render ได้ง่าย

ตัวอย่าง output:

```php
[
    [
        'key' => 'data_source',
        'label' => 'มี data source',
        'status' => 'fail',
        'severity' => 'critical',
        'message' => 'ยังไม่ระบุ data source ของระบบ',
    ],
]
```

# 5.3 DocumentGeneratorService

ให้ปรับ service เดิมจาก Phase 1 ให้รองรับ:

```text
- regenerate แล้วสร้าง version ใหม่
- ไม่ลบ version เดิม
- update documents.content เป็น content ล่าสุด
```

# 5.4 ZipExportService

ให้ปรับ service เดิมจาก Phase 1 ให้ export จาก `documents.content` ล่าสุด

---

## 6. Controller Requirements

เพิ่มหรือปรับ controller:

```text
DocumentController
DocumentVersionController
QualityCheckController
ExportController
```

Routes แนะนำ:

```php
Route::get('/projects/{project}/documents', [DocumentController::class, 'index']);
Route::get('/projects/{project}/documents/{document}', [DocumentController::class, 'show']);
Route::get('/projects/{project}/documents/{document}/edit', [DocumentController::class, 'edit']);
Route::put('/projects/{project}/documents/{document}', [DocumentController::class, 'update']);

Route::post('/projects/{project}/documents/{document}/regenerate', [DocumentController::class, 'regenerate']);
Route::patch('/projects/{project}/documents/{document}/status', [DocumentController::class, 'updateStatus']);

Route::get('/projects/{project}/documents/{document}/versions', [DocumentVersionController::class, 'index']);
Route::get('/projects/{project}/documents/{document}/versions/{version}', [DocumentVersionController::class, 'show']);
Route::post('/projects/{project}/documents/{document}/versions/{version}/restore', [DocumentVersionController::class, 'restore']);

Route::get('/projects/{project}/quality', [QualityCheckController::class, 'show']);
Route::post('/projects/{project}/quality/run', [QualityCheckController::class, 'run']);
```

---

## 7. UI Requirements

ใช้ Bootstrap 5 ต่อจาก Phase 1

## 7.1 Documents Page

ต้องมี layout:

```text
Page Header
- Project name
- Phase label: Document Builder
- Button: Run Quality Check
- Button: Export ZIP

Document Cards หรือ Table
- Document name
- Type
- Status badge
- Version
- Last updated
- Actions
```

## 7.2 Editor Page

ต้องมี:

```text
- Markdown textarea สูงพอสมควร
- Save New Version button
- Preview panel แบบง่าย
- Status selector
- Warning ถ้ากำลังแก้เอกสาร Ready
```

## 7.3 Quality Gate Page

ต้องมี:

```text
- Overall readiness score
- Checklist table
- Missing information panel
- Critical issues panel
- Button: Go to Intake
- Button: Go to Documents
```

Readiness score คำนวณง่าย ๆ:

```text
pass_count / total_check_count * 100
```

## 7.4 Status Color Rules

```text
pass / ready = เขียว
warning / incomplete = ส้ม
fail / missing = แดง
draft/generated/edited = ฟ้า/เทา
```

ห้ามใช้สีอย่างเดียว ต้องมี text label เสมอ

---

## 8. Validation Rules

Document update:

```text
content required
content string
status nullable in Draft,Generated,Edited,Need Review,Ready,Restored
```

Status update:

```text
status required in Draft,Need Review,Ready
```

Regenerate:

```text
ต้องยืนยัน confirm_regenerate = true
```

Restore:

```text
ต้องยืนยัน confirm_restore = true
```

---

## 9. Security & Safety Rules

ใช้กับ Phase 2:

```text
1. ห้ามลบ version history เมื่อแก้เอกสาร
2. ห้าม regenerate แล้วทับของเดิมโดยไม่มี version
3. ห้าม export เอกสารที่มี error จากระบบโดยไม่แจ้งผู้ใช้
4. ปุ่ม destructive เช่น restore/regenerate ต้องมี confirmation
5. เอกสารอาจมีข้อมูล sensitive ได้ ต้องไม่ส่งออก AI ใน Phase 2 เพราะยังไม่มี AI call
6. ข้อมูลทั้งหมดต้องอยู่ local database
```

---

## 10. Definition of Done

Phase 2 จะถือว่าเสร็จเมื่อ:

```text
- เปิดหน้า documents ของ project ได้
- ดูรายการเอกสารได้
- เปิดดูเอกสารได้
- แก้ไขเอกสารได้
- Save แล้วสร้าง document version ใหม่
- ดู version history ได้
- restore version เก่าได้โดยสร้าง version ใหม่
- regenerate เอกสารได้โดยไม่ลบ version เดิม
- มี quality gate page
- run quality check ได้
- checklist แสดง pass/warning/fail ได้
- missing information detector ทำงานได้
- export ZIP ใช้ documents.content ล่าสุด
- route ทุกตัวไม่มี error
- migration รันผ่าน
- ไม่มีการ implement feature ของ Phase 3-8
```

---

## 11. Verification Commands

หลังทำเสร็จให้ Codex รันเท่าที่ project รองรับ:

```bash
php artisan migrate
php artisan route:list
php artisan test
npm run build
```

ถ้าไม่มี test ให้แจ้งว่าไม่มี test suite และให้ทดสอบ manual ตาม checklist

Manual test:

```text
1. สร้าง project ใหม่
2. กรอก intake ให้ครบบางส่วน
3. generate document จาก Phase 1
4. เปิดหน้า documents
5. แก้ REQUIREMENTS.md
6. save new version
7. เปิด version history
8. restore version เก่า
9. run quality check
10. ดู missing information
11. export ZIP
12. เปิด ZIP แล้วตรวจว่าไฟล์เป็น version ล่าสุด
```

---

## 12. Codex Prompt สำหรับทำ Phase 2

ใช้ prompt นี้กับ Codex:

```text
You are working on PHASE 2 — Document Builder & Quality Gate only.

Read REQUIREMENTS.md and the current Laravel project structure first.

Do not implement Phase 3, Phase 4, AI integration, Prompt Factory, Healthcare Presets, GitHub integration, or Codex handoff features.

Goal:
Implement document editing, document versioning, safe regenerate, quality checklist, missing information detector, and latest-version export.

Before coding:
1. Inspect existing migrations, models, controllers, routes, services, and views.
2. Summarize a short implementation blueprint.
3. List files you will create or edit.

Required work:
1. Add document_versions table and model.
2. Add quality_checks table and model.
3. Add DocumentVersionService.
4. Add QualityCheckService.
5. Update DocumentGeneratorService to create versions when regenerating.
6. Update Export service to use documents.content latest value.
7. Add document list, editor, version history, restore, and quality gate pages.
8. Add routes/controllers needed for these features.
9. Add validation and confirmation for regenerate/restore.
10. Keep UI Bootstrap 5 and readable.

Rules:
- Do not delete old document versions.
- Do not overwrite content without creating a new version.
- Do not send anything to AI.
- Do not add provider settings.
- Do not add GitHub or repo integration.
- Do not build a SPA framework.
- Do not change Phase 1 features unless needed for compatibility.
- Use service classes for business logic.
- Keep heavy logic out of Blade.

Verification:
Run:
php artisan migrate
php artisan route:list
php artisan test
npm run build

If tests do not exist, report that clearly and provide manual test steps.

Final response:
- Summarize what was implemented.
- List files changed.
- List migrations added.
- List verification results.
- List any known limitations.
```

---

## 13. Out of Scope

ห้ามทำใน Phase 2:

```text
AI Provider
AI Chat
AI Interview
Prompt Factory
Target AI Profiles
Healthcare Preset
HOSxP Preset
GitHub Integration
Repo Context
Direct Codex Execution
Team Permission
Multi-user Role System
Realtime Collaboration
```

