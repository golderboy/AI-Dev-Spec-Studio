# PHASE 5 — Healthcare & Clinical UI Preset

## ใช้ไฟล์นี้เพื่ออะไร

ไฟล์นี้เป็น requirement เฉพาะเฟสสำหรับให้ Codex ทำงานต่อจาก:

```text
PHASE 1 — Project Foundation & Manual Spec Builder
PHASE 2 — Document Builder & Quality Gate
PHASE 3 — Prompt Factory
PHASE 4 — AI Assisted Builder
PHASE 4C — Local AI / Open-source Model Provider optional
```

**Codex ต้องทำเฉพาะ PHASE 5 — Healthcare & Clinical UI Preset เท่านั้น**

Phase 5 คือการเพิ่ม preset สำหรับงานโรงพยาบาล/สาธารณสุข เพื่อให้ระบบสร้าง requirement, design, skill และ prompt สำหรับงาน healthcare ได้เร็วขึ้น ชัดขึ้น และปลอดภัยขึ้น

---

## 1. Phase Goal

เพิ่มระบบ preset เฉพาะงาน healthcare/hospital/public health ให้ AI Dev Spec Studio สามารถช่วยผู้ใช้สร้าง context และเอกสารสำหรับงานโรงพยาบาลได้โดยไม่ต้องกรอกใหม่ทุกครั้ง

Phase 5 ต้องทำให้ระบบสามารถ:

```text
1. เลือก Healthcare Project Preset ได้ตอนสร้างหรือแก้ไขโปรเจค
2. เติมค่า default ลง Project Intake ได้อัตโนมัติ
3. เติม Clinical UI Rules ลง DESIGN.md ได้
4. เติม Healthcare Safety Rules ลง SKILL.md ได้
5. เติม HOSxP SQL Report Rules ได้เมื่อเลือก preset ที่เกี่ยวข้อง
6. สร้าง prompt สำหรับ BMS AI / Codex / Figma AI ที่เหมาะกับงานโรงพยาบาล
7. ตรวจ Quality Gate เพิ่มเติมเฉพาะงาน healthcare
8. มี UI preset preview ให้ผู้ใช้เห็นก่อน apply
9. ห้ามทำอะไรที่เสี่ยงต่อข้อมูลผู้ป่วยจริง
```

---

## 2. Important Scope Boundary

Phase 5 ทำเฉพาะ Healthcare Preset และ Clinical UI Rule

ห้ามทำ:

```text
- ห้ามเชื่อม HOSxP database จริง
- ห้าม query ข้อมูลผู้ป่วยจริง
- ห้ามสร้าง SQL อัตโนมัติแบบยิงฐานจริง
- ห้ามดึงข้อมูลจาก production
- ห้ามส่งข้อมูลผู้ป่วยเข้า AI
- ห้ามทำระบบ user permission ซับซ้อน
- ห้ามทำ GitHub integration
- ห้ามทำ Direct Codex Execution
- ห้ามทำระบบ alert/notification จริง
```

Phase 5 เป็นแค่ **preset/template/rule layer** สำหรับช่วยสร้างเอกสารและ prompt

---

## 3. Core Workflow

Healthcare Preset ต้องทำงานตาม flow นี้:

```text
Create/Edit Project
↓
Choose Project Type
↓
Choose Healthcare Preset
↓
Preview Preset Defaults
↓
Apply Preset to Intake/Documents/Prompt Rules
↓
Generate or Regenerate Documents
↓
Quality Gate checks healthcare-specific risks
↓
Export documents/prompts
```

สำคัญ: การ apply preset ต้องให้ผู้ใช้ preview ก่อนเสมอ  
ห้าม overwrite ข้อมูลที่ผู้ใช้กรอกเองโดยไม่ยืนยัน

---

## 4. Healthcare Presets

ระบบต้องมี preset ขั้นต่ำดังนี้:

```text
Hospital Dashboard
HOSxP SQL Report
Patient Case Audit
Drug/RDU Dashboard
PCU Quality Dashboard
Lab Quality Report
Refer Tracking Dashboard
Asset/IT Service in Hospital
Appointment/Queue Dashboard
Public Health Performance Dashboard
```

---

# 4.1 Hospital Dashboard Preset

## Purpose

ใช้สำหรับระบบ dashboard ภาพรวมโรงพยาบาล/หน่วยงาน

## Default Intake

```text
project_type: Dashboard
read_write_mode: Read-only
primary_users: ผู้บริหาร, หัวหน้างาน, ผู้รับผิดชอบตัวชี้วัด
data_source: ระบุภายหลัง เช่น HOSxP, Excel, Google Sheet, Manual Import
screens_required:
- Executive Summary Dashboard
- Detail Table
- Case/Record Drilldown
filters_required:
- วันที่
- หน่วยงาน/คลินิก
- สิทธิ์/กลุ่มผู้ป่วย ถ้ามี
- สถานะ
constraints:
- ต้องอ่านง่าย
- ต้องแสดงข้อมูลสรุปและรายละเอียด
- ห้ามแก้ไขข้อมูลต้นทาง
- ต้องรองรับข้อมูลจำนวนมาก
```

## Generated Document Notes

DESIGN.md ต้องมี:

```text
- Summary cards
- Trend chart เท่าที่จำเป็น
- Detail table
- Filter bar
- Status badges with text
- Empty state
- Loading state
```

---

# 4.2 HOSxP SQL Report Preset

## Purpose

ใช้สำหรับสร้าง requirement/prompt สำหรับรายงานที่อ่านข้อมูลจาก HOSxP โดยตรง

## Default Intake

```text
project_type: HOSxP SQL Report
read_write_mode: Read-only
data_source: HOSxP MySQL
primary_users: เจ้าหน้าที่ผู้รับผิดชอบรายงาน, หัวหน้างาน, ผู้ตรวจสอบข้อมูล
constraints:
- ใช้ SELECT อย่างเดียว
- ห้าม INSERT/UPDATE/DELETE/DROP/ALTER/TRUNCATE
- ห้ามสร้าง temp table หากผู้ใช้ระบุว่าห้าม
- ต้องระบุ table และ field ที่ใช้
- ต้องระบุ date field ที่ใช้กรอง
- ต้องทดสอบบนฐาน DEV ก่อน
- ต้องระวัง performance
```

## Required Intake Fields

เมื่อเลือก preset นี้ Quality Gate ต้องตรวจเพิ่ม:

```text
known_tables
known_fields
date_field
main_identifier เช่น hn, vn, an, person_id
filter_required
performance_note
sql_readonly_confirmed
```

## SQL Safety Rule

Prompt ที่สร้างจาก preset นี้ต้องมีข้อความ:

```text
ใช้ SELECT อย่างเดียว
ห้ามแก้ไขฐานข้อมูล
ห้ามสร้าง/ลบ/เปลี่ยนตาราง
ห้ามใช้คำสั่ง INSERT, UPDATE, DELETE, DROP, ALTER, TRUNCATE
ถ้าไม่แน่ใจ table/field ให้ถามก่อน ไม่ต้องเดา
```

---

# 4.3 Patient Case Audit Preset

## Purpose

ใช้สำหรับระบบดูรายชื่อเคสที่เข้าเงื่อนไขเพื่อตรวจสอบรายละเอียด เช่น RDU, Refer, Lab, Chronic disease

## Default Intake

```text
project_type: Dashboard + Case Audit
read_write_mode: Read-only
primary_users: ผู้รับผิดชอบงาน, auditor, หัวหน้างาน
screens_required:
- Summary Dashboard
- Case List
- Case Detail
- Rule Explanation
filters_required:
- วันที่
- HN
- ชื่อผู้ป่วยถ้าจำเป็น แต่ต้องระวังข้อมูลส่วนบุคคล
- คลินิก/แผนก
- สถานะเข้าเกณฑ์
- กลุ่มโรค/กลุ่มยา/กลุ่มตัวชี้วัด
constraints:
- ต้องแสดงเหตุผลว่าทำไมเคสเข้าเกณฑ์
- ต้องไม่แก้ไขข้อมูลต้นทาง
- ต้องระวังข้อมูลผู้ป่วย
```

## UI Requirement

Case list ต้องมี:

```text
- Identifier column
- Patient/record summary
- Criteria matched
- Severity/status badge
- Last service date
- Action: View detail
```

---

# 4.4 Drug/RDU Dashboard Preset

## Purpose

ใช้สำหรับ dashboard งานยาและการใช้ยาอย่างสมเหตุผล

## Default Intake

```text
project_type: Drug/RDU Dashboard
read_write_mode: Read-only
primary_users: เภสัชกร, PTC, ผู้บริหาร, ทีมคุณภาพ
data_source: HOSxP MySQL หรือข้อมูลรายงานยา
screens_required:
- RDU Executive Dashboard
- Indicator Summary
- Drug/Diagnosis Case List
- Case Audit Detail
- Rule/Mapping Reference
filters_required:
- วันที่รับบริการ
- คลินิก/แผนก
- กลุ่มยา
- ICD/Diagnosis
- prescriber ถ้ามีข้อมูลที่อ่านได้
- indicator/rule
constraints:
- ห้ามแก้ข้อมูลการจ่ายยา
- ต้องแสดงเกณฑ์ที่ทำให้เข้าเงื่อนไข
- ต้องแยก summary กับ case list
- ต้องใช้ table แทนกราฟหนักเกินจำเป็นเมื่อข้อมูลเยอะ
```

## Design Notes

```text
- ใช้ card สรุปจำนวนเคส/อัตรา/แนวโน้มเท่าที่จำเป็น
- ใช้ detail table เป็นแกนหลัก
- กราฟต้องไม่ทำให้หน้าโหลดหนัก
- รหัสยา, ICD, HN, VN ใช้ monospace
```

---

# 4.5 PCU Quality Dashboard Preset

## Purpose

ใช้สำหรับติดตามคุณภาพข้อมูล PCU / Account / งานส่งเสริมป้องกัน

## Default Intake

```text
project_type: PCU Quality Dashboard
read_write_mode: Read-only
primary_users: ทีมเวชปฏิบัติครอบครัว, งานส่งเสริม, ผู้รับผิดชอบตัวชี้วัด
screens_required:
- Overview Dashboard
- Account/Indicator Summary
- Person List
- Missing/Incomplete Data List
filters_required:
- หมู่บ้าน
- เขต/นอกเขต
- อายุ
- เพศ
- ตัวชี้วัด
- สถานะผ่าน/ไม่ผ่าน/ข้อมูลไม่ครบ
constraints:
- ต้องแสดงรายชื่อเพื่อแก้ไขข้อมูลต้นทางในระบบหลัก
- ระบบนี้ห้ามแก้ไขข้อมูลเอง
```

---

# 4.6 Lab Quality Report Preset

## Purpose

ใช้สำหรับตรวจคุณภาพ/ความซ้ำซ้อน/ความเหมาะสมของการตรวจ lab

## Default Intake

```text
project_type: Lab Quality Report
read_write_mode: Read-only
primary_users: งานชันสูตร, แพทย์, ทีมคุณภาพ, ผู้ดูแลระบบ
screens_required:
- Lab Summary
- Duplicate/Repeat Lab List
- Patient Lab Timeline
- Rule Explanation
filters_required:
- วันที่
- lab item
- clinic/department
- HN
- repeat window
constraints:
- ต้องระบุ rule ชัดเจน เช่น ตรวจซ้ำในกี่วัน
- ต้องแสดงวันที่ตรวจล่าสุด/ครั้งก่อน
- ต้องไม่ตัดสินแทนแพทย์ ให้แสดงเป็นข้อมูลตรวจสอบ
```

---

# 4.7 Refer Tracking Dashboard Preset

## Purpose

ใช้สำหรับติดตาม Refer In/Out

## Default Intake

```text
project_type: Refer Tracking Dashboard
read_write_mode: Read-only
primary_users: ศูนย์ refer, ผู้บริหาร, หัวหน้างาน
screens_required:
- Refer Summary Dashboard
- Refer Out List
- Refer In List
- Hospital/Reason Analysis
filters_required:
- refer date
- refer point
- refer type
- refer cause
- hospital
- diagnosis
constraints:
- ต้องแยก Refer In / Refer Out ชัดเจน
- ต้องระบุ source table/field ชัดเจน
```

---

# 4.8 Asset/IT Service in Hospital Preset

## Purpose

ใช้สำหรับระบบทรัพย์สิน IT / HelpDesk / IT Service ในโรงพยาบาล

## Default Intake

```text
project_type: Asset/IT Service
read_write_mode: Mixed
primary_users: ทีม IT, เจ้าหน้าที่ผู้แจ้ง, หัวหน้างาน
screens_required:
- IT Service Dashboard
- Ticket List
- Asset List
- Detail Page
- Status Update Form
filters_required:
- วันที่
- สถานะ
- ผู้รับผิดชอบ
- หน่วยงาน
- ประเภทงาน
constraints:
- ฟิลด์ที่แก้ไขได้ต้องจำกัดชัดเจน
- ข้อมูลเก่าที่ไม่สมบูรณ์ต้องไม่ block workflow ใหม่
```

---

## 5. Clinical UI Rules

เมื่อเลือก Healthcare Preset ใด ๆ ระบบต้องเติม Clinical UI Rules ลง DESIGN.md อัตโนมัติ

## 5.1 Visual Style

```text
- ใช้ clinical clean layout
- พื้นหลังอ่อน สะอาด อ่านง่าย
- ใช้สีหลักโทนฟ้า
- ใช้สีแดงเฉพาะ error, critical alert, destructive action
- หลีกเลี่ยง UI ที่ดูเล่นหรือแฟนซีเกินไป
- ให้ความสำคัญกับข้อมูลมากกว่าความหวือหวา
```

## 5.2 Accessibility

```text
- ต้องรองรับ WCAG AA เป็นขั้นต่ำ
- contrast ของข้อความต้องอ่านง่าย
- interactive element ต้องสูงอย่างน้อย 44px
- focus state ต้องมองเห็นชัด
- ห้ามใช้สีอย่างเดียวเพื่อสื่อสถานะ
- status ต้องมี text label หรือ icon คู่กับสี
```

## 5.3 Forms

```text
- input ทุกตัวต้องมี label ถาวร
- ห้ามใช้ placeholder แทน label
- required field ต้องมีเครื่องหมายชัดเจน
- validation error ต้องแสดงใกล้ field
- error message ต้องบอกวิธีแก้
```

## 5.4 Tables

```text
- ตารางต้องอ่านง่าย
- header ต้องชัดเจน
- มี empty state
- มี loading state
- มี filter/search เท่าที่จำเป็น
- มี pagination ถ้าข้อมูลเยอะ
- code/id เช่น HN, VN, AN, CID, ICD, lab code, drug code ใช้ monospace
- ค่า critical/abnormal ต้องมี label ชัด ไม่ใช้สีอย่างเดียว
```

## 5.5 Dashboard

```text
- ใช้ summary card เท่าที่จำเป็น
- ไม่ยัดกราฟมากเกินไป
- กราฟต้องตอบคำถามบริหารหรือการติดตามงานจริง
- รายละเอียดที่ต้องแก้ไขงานควรอยู่ใน table/list
- ต้องมี drilldown จาก summary ไป detail ถ้าเหมาะสม
```

## 5.6 Alerts

```text
- critical alert ห้าม auto-dismiss
- warning ต้องอ่านเข้าใจ
- confirmation ต้องใช้กับปุ่มลบ/restore/regenerate/overwrite
- สีแดงใช้เฉพาะ error/critical/destructive
```

---

## 6. Healthcare Safety Rules

เมื่อเลือก Healthcare Preset ระบบต้องเติม Healthcare Safety Rules ลง SKILL.md และ prompt ที่เกี่ยวข้อง

```text
1. ห้ามส่งข้อมูลผู้ป่วยจริงเข้า Cloud AI โดยไม่ mask
2. ห้ามใส่ HN/CID/ชื่อ/เบอร์โทร/ที่อยู่จริงใน prompt ตัวอย่าง
3. ถ้าต้องใช้ตัวอย่าง ให้ใช้ข้อมูลจำลองเท่านั้น
4. ระบบรายงานจาก HOSxP ต้อง default เป็น read-only
5. ห้ามให้ AI เดา table/field ถ้าไม่แน่ใจ
6. ห้ามสร้าง SQL ที่แก้ไขฐานข้อมูลในรายงาน
7. ต้องแยก Summary กับ Case List
8. ต้องมี Definition of Done ที่ตรวจสอบได้
9. ต้องระบุ data source และ date field ให้ชัด
10. ต้องทดสอบ query ในฐาน DEV ก่อนใช้จริง
```

---

## 7. Healthcare Quality Gate

เพิ่ม checklist เฉพาะ healthcare ในหน้า Quality Gate

## 7.1 Required Checks

```text
ระบุว่าเป็นงาน healthcare/hospital หรือไม่
ระบุ data source ชัดเจน
ระบุ read-only/read-write ชัดเจน
ระบุว่ามีข้อมูลผู้ป่วยหรือไม่
มี sensitive data rule
มี masking rule
มี clinical UI rule
มี date field สำหรับ filter
มี identifier หลัก เช่น HN/VN/AN/person_id ถ้าจำเป็น
มี table/field ที่ใช้ ถ้าเป็น SQL report
มีข้อห้ามเรื่องแก้ฐานข้อมูล
มีข้อห้ามเรื่องส่งข้อมูลผู้ป่วยเข้า AI
มี Definition of Done
```

## 7.2 HOSxP-specific Checks

ถ้า preset เป็น HOSxP SQL Report ให้ตรวจเพิ่ม:

```text
มี known_tables
มี known_fields
มี date_field
มี SELECT-only rule
ไม่มีคำสั่ง SQL ต้องห้ามใน generated prompt/document
มี performance note
มีคำเตือนให้ทดสอบบนฐาน DEV
```

SQL forbidden keywords:

```text
INSERT
UPDATE
DELETE
DROP
ALTER
TRUNCATE
CREATE TEMPORARY
REPLACE
```

ถ้าพบในเอกสาร/prompt ให้สถานะเป็น critical warning เว้นแต่เป็นข้อความในส่วน "ข้อห้าม" ที่ระบุว่า "ห้ามใช้"

---

## 8. Preset Apply Behavior

เมื่อผู้ใช้ apply preset:

```text
1. แสดง preview ค่าที่จะเพิ่ม
2. แยกค่าที่จะเติมใหม่กับค่าที่จะทับ
3. ห้ามทับข้อมูลเดิมโดยไม่ confirm
4. ถ้า field เดิมมีข้อมูล ให้ถามว่าจะ append หรือ replace
5. บันทึก preset_applied log
6. regenerate document ได้หลัง apply preset
```

Apply modes:

```text
Append missing fields only
Append to existing content
Replace selected fields
Cancel
```

Default ต้องเป็น:

```text
Append missing fields only
```

---

## 9. Database Requirements

# 9.1 project_presets

```text
project_presets
- id
- name string
- slug string unique
- category string
- description text nullable
- default_project_type string nullable
- default_read_write_mode string nullable
- default_intake_json json nullable
- default_design_rules longtext nullable
- default_skill_rules longtext nullable
- default_prompt_rules longtext nullable
- quality_rules_json json nullable
- is_healthcare boolean default false
- is_active boolean default true
- sort_order integer default 0
- created_at
- updated_at
```

# 9.2 preset_apply_logs

```text
preset_apply_logs
- id
- project_id
- project_preset_id
- apply_mode string
- applied_fields_json json nullable
- skipped_fields_json json nullable
- created_at
- updated_at
```

# 9.3 preset_quality_rules

ถ้าไม่อยากแยก table สามารถใช้ `quality_rules_json` ใน `project_presets` ได้  
แต่ถ้าแยก table ให้ใช้:

```text
preset_quality_rules
- id
- project_preset_id
- rule_key string
- rule_label string
- rule_type string
- severity string
- config_json json nullable
- is_active boolean default true
- created_at
- updated_at
```

---

## 10. Model Relationships

```text
ProjectPreset hasMany PresetApplyLog
ProjectPreset hasMany PresetQualityRule
Project hasMany PresetApplyLog
PresetApplyLog belongsTo Project
PresetApplyLog belongsTo ProjectPreset
PresetQualityRule belongsTo ProjectPreset
```

ถ้าใน projects ต้องการเก็บ preset ล่าสุด ให้เพิ่ม field:

```text
projects.healthcare_preset_id nullable
```

หรือใช้ pivot/log ก็ได้ ให้ Codex เลือกทางที่กระทบน้อยที่สุด

---

## 11. Service Requirements

# 11.1 HealthcarePresetService

หน้าที่:

```text
- getActiveHealthcarePresets()
- getPresetBySlug()
- buildPreview(Project $project, ProjectPreset $preset)
- applyPreset(Project $project, ProjectPreset $preset, string $applyMode)
- appendMissingFieldsOnly()
- appendToExistingContent()
- replaceSelectedFields()
- logPresetApply()
```

# 11.2 ClinicalDesignRuleService

หน้าที่:

```text
- getClinicalUiRules()
- buildDesignRuleBlock(ProjectPreset $preset)
- injectIntoDesignDocument()
- buildFigmaPromptStyleBlock()
```

# 11.3 HealthcareQualityCheckService

หน้าที่:

```text
- run(Project $project)
- checkSensitiveDataRules()
- checkReadOnlyMode()
- checkClinicalUiRules()
- checkHosxpSqlRules()
- checkForbiddenSqlKeywords()
```

ให้ integrate กับ `QualityCheckService` เดิมจาก Phase 2

# 11.4 HealthcarePromptRuleService

หน้าที่:

```text
- buildCodexHealthcareRules()
- buildBmsAiHealthcareRules()
- buildFigmaHealthcareRules()
- buildGptHealthcareReviewRules()
```

ให้ integrate กับ Prompt Factory จาก Phase 3

---

## 12. Controller Requirements

เพิ่มหรือปรับ controller:

```text
ProjectPresetController
PresetApplyController
HealthcareQualityController หรือปรับ QualityCheckController เดิม
```

Routes แนะนำ:

```php
Route::get('/project-presets', [ProjectPresetController::class, 'index']);
Route::get('/project-presets/{projectPreset}', [ProjectPresetController::class, 'show']);

Route::get('/projects/{project}/presets', [PresetApplyController::class, 'index']);
Route::get('/projects/{project}/presets/{projectPreset}/preview', [PresetApplyController::class, 'preview']);
Route::post('/projects/{project}/presets/{projectPreset}/apply', [PresetApplyController::class, 'apply']);
```

ปรับหน้า create/edit project ให้เลือก preset ได้

---

## 13. UI Requirements

ใช้ Bootstrap 5 ต่อจาก phase ก่อนหน้า

# 13.1 Preset Library Page

URL:

```text
/project-presets
```

ต้องแสดง:

```text
- preset name
- category
- description
- project type
- read/write mode
- active status
- View button
```

# 13.2 Project Preset Apply Page

URL:

```text
/projects/{project}/presets
```

ต้องแสดง:

```text
- Current project
- Current intake summary
- Available healthcare presets
- Preview button
- Apply button
```

# 13.3 Preset Preview Page

ต้องแสดง:

```text
- ค่าที่จะเติมลง intake
- clinical UI rules ที่จะเติมลง DESIGN.md
- healthcare safety rules ที่จะเติมลง SKILL.md
- prompt rules ที่จะเติมลง Prompt Factory
- quality checks ที่จะเพิ่ม
- apply mode selector
```

# 13.4 Status UI

```text
Healthcare Preset badge
Read-only badge
Sensitive Data Warning badge
SELECT-only badge
Clinical UI Enabled badge
```

ห้ามใช้สีอย่างเดียว ต้องมีข้อความเสมอ

---

## 14. Prompt Factory Integration

เมื่อเลือก Healthcare Preset ให้ Prompt Factory ปรับ prompt ดังนี้:

# 14.1 Codex Prompt

ต้องเพิ่ม block:

```text
Healthcare Safety Rules:
- Do not use real patient data in examples.
- Do not send patient-identifiable data to external AI.
- If this is a report/dashboard, keep the system read-only unless explicitly required.
- For HOSxP SQL report, use SELECT-only SQL.
- Do not generate destructive SQL.
- Keep UI readable and clinical.
- Use text labels with status colors.
```

# 14.2 BMS AI Prompt

ต้องย่อและใส่ข้อห้ามสำคัญ:

```text
ใช้ SELECT อย่างเดียว
ห้ามแก้ฐานข้อมูล
ห้ามสร้าง temp table ถ้าผู้ใช้ห้าม
แสดงผลเป็นตารางอ่านง่าย
มี filter ตามที่กำหนด
ทำเฉพาะงานนี้
```

# 14.3 Figma Prompt

ต้องเพิ่ม style:

```text
Clean hospital dashboard UI
Clinical blue theme
Readable data table
Summary cards
Clear filter bar
Accessible status badges
No playful style
Red only for errors/critical/destructive
```

# 14.4 GPT Analysis Prompt

ต้องให้ GPT ตรวจเพิ่ม:

```text
- healthcare data safety
- patient identifier risk
- read-only requirement
- clinical UI clarity
- SQL safety if HOSxP report
- missing data source/date field
```

---

## 15. Document Generator Integration

เมื่อ apply preset แล้ว regenerate document:

# 15.1 REQUIREMENTS.md

ต้องเติม:

```text
Healthcare Context
Users
Data Source
Read-only/Read-write rule
Healthcare Safety Constraints
Preset-specific Requirements
Definition of Done
```

# 15.2 DESIGN.md

ต้องเติม:

```text
Clinical UI Rules
Dashboard Layout Rules
Table Rules
Status Badge Rules
Accessibility Rules
```

# 15.3 SKILL.md

ต้องเติม:

```text
Healthcare AI Dev Rules
Sensitive Data Rules
HOSxP SQL Rules ถ้าเกี่ยวข้อง
Verification Rules
Out-of-scope Rules
```

---

## 16. Validation Rules

Preset apply:

```text
project_preset_id required exists
apply_mode required in append_missing,append_existing,replace_selected
confirm_apply required accepted
replace_fields nullable array
```

Project preset:

```text
name required
slug required unique
category required
default_project_type nullable
default_read_write_mode nullable
default_intake_json nullable json
is_healthcare boolean
is_active boolean
```

---

## 17. Safety Rules

ใช้กับ Phase 5:

```text
1. ห้าม connect HOSxP database จริง
2. ห้ามดึงข้อมูลผู้ป่วยจริง
3. ห้ามส่งข้อมูลเข้า AI โดยอัตโนมัติ
4. ห้าม generate destructive SQL เป็น output หลัก
5. ห้าม overwrite intake/document โดยไม่ confirm
6. ห้ามใช้ข้อมูลตัวอย่างที่เป็นคนไข้จริง
7. ห้ามให้ prompt บอก AI ว่าเดา table/field ได้
8. ห้ามทำ cloud fallback
```

---

## 18. Definition of Done

Phase 5 จะถือว่าเสร็จเมื่อ:

```text
- มี project_presets table
- มี preset_apply_logs table
- seed healthcare presets ขั้นต่ำได้
- เปิดหน้า preset library ได้
- project เลือก healthcare preset ได้
- preview preset ก่อน apply ได้
- apply preset แบบ append_missing ได้
- apply preset แล้วเติม intake default ได้
- apply preset แล้ว document generator ใส่ clinical UI rules ได้
- apply preset แล้ว skill/prompt มี healthcare safety rules ได้
- Quality Gate มี healthcare-specific checks ได้
- HOSxP SQL Report preset มี SELECT-only rule ได้
- Prompt Factory ปรับ prompt ตาม healthcare preset ได้
- Export ZIP มี document/prompt ล่าสุดที่รวม healthcare rules
- ไม่มีการเชื่อมฐานข้อมูลโรงพยาบาลจริง
- ไม่มีการส่งข้อมูลผู้ป่วยจริง
- ไม่มี feature Phase 6-8 ปนเข้ามา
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
1. เปิด /project-presets
2. ตรวจว่ามี healthcare presets
3. เปิด project เดิม
4. เข้า /projects/{project}/presets
5. เลือก HOSxP SQL Report
6. Preview preset
7. Apply แบบ append_missing
8. ตรวจ project_intake ว่ามี read-only / data source / constraints
9. regenerate REQUIREMENTS.md
10. ตรวจว่ามี Healthcare Safety Constraints
11. regenerate DESIGN.md
12. ตรวจว่ามี Clinical UI Rules
13. generate BMS AI Prompt
14. ตรวจว่ามี SELECT-only และห้ามแก้ฐานข้อมูล
15. run Quality Gate
16. ตรวจ healthcare checks
17. export ZIP
18. ตรวจว่าไฟล์ที่ export รวม healthcare rules แล้ว
```

---

## 20. Codex Prompt สำหรับทำ Phase 5

ใช้ prompt นี้กับ Codex:

```text
You are working on PHASE 5 — Healthcare & Clinical UI Preset only.

Read REQUIREMENTS.md and the current Laravel project structure first.

Do not implement Phase 6 Workflow/Version Review, Phase 7 Repo Context, GitHub integration, Direct Codex Execution, team permissions, or realtime collaboration.

Goal:
Add Healthcare & Clinical UI Presets so the app can apply hospital/public-health defaults to project intake, generated documents, prompts, and quality checks.

Required work:
1. Add project_presets table/model/seeder.
2. Add preset_apply_logs table/model.
3. Optionally add preset_quality_rules table/model if useful.
4. Seed healthcare presets:
   - Hospital Dashboard
   - HOSxP SQL Report
   - Patient Case Audit
   - Drug/RDU Dashboard
   - PCU Quality Dashboard
   - Lab Quality Report
   - Refer Tracking Dashboard
   - Asset/IT Service in Hospital
   - Appointment/Queue Dashboard
   - Public Health Performance Dashboard
5. Add HealthcarePresetService.
6. Add ClinicalDesignRuleService.
7. Add HealthcareQualityCheckService and integrate it with existing QualityCheckService.
8. Add HealthcarePromptRuleService and integrate it with Prompt Factory.
9. Add ProjectPresetController and PresetApplyController.
10. Add Bootstrap 5 views for preset library, project preset selection, and preset preview/apply.
11. Update document generation so healthcare preset adds rules to REQUIREMENTS.md, DESIGN.md, and SKILL.md.
12. Update prompt generation so Codex, BMS AI, Figma AI, and GPT prompts include healthcare-specific rules.
13. Add validation and confirmation before applying preset.

Rules:
- Do not connect to real HOSxP database.
- Do not pull patient data.
- Do not send patient data to AI.
- Do not generate destructive SQL.
- Do not overwrite user-entered intake/document content without confirmation.
- Default apply mode must be append_missing.
- Keep UI Bootstrap 5 and readable.
- Keep business logic in services, not Blade.
- Do not implement future phases.

Verification:
Run:
php artisan migrate
php artisan db:seed
php artisan route:list
php artisan test
npm run build

Manual test:
Create or open a project, apply HOSxP SQL Report preset, regenerate documents, generate BMS AI prompt, run Quality Gate, and export ZIP.

Final response:
- Summarize what was implemented.
- List files changed.
- List migrations/seeders changed.
- Explain how to apply a healthcare preset.
- Explain how healthcare rules affect documents/prompts.
- List verification results.
- List known limitations.
```

---

## 21. Out of Scope

ห้ามทำใน Phase 5:

```text
Workflow Board
Version Compare
Review Notes System
Repo Context
GitHub Integration
Direct Codex Execution
Production HOSxP Connection
Live SQL Runner
Patient Data Import
Alert/Notification System
Team Permission
Realtime Collaboration
```
