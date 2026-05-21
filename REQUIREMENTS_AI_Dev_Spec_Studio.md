# REQUIREMENTS.md — AI Dev Spec Studio

## 0. Project Identity

**Project Name:** AI Dev Spec Studio  
**Purpose:** สร้างเครื่องมือช่วยเก็บ requirement, ช่วยถามข้อมูลที่ขาด, ช่วยวิเคราะห์ช่องโหว่ของงาน, สร้างเอกสาร `.md` และสร้าง prompt สำหรับสั่งงาน GPT, Codex, BMS AI, Figma AI หรือ AI Dev อื่น ๆ ให้ทำงานได้แม่นขึ้น ลดการลืมรายละเอียด ลดการแก้งานซ้ำ และลดการใช้ token โดยไม่จำเป็น

**Primary User:** เจ้าของโปรเจค / นักวิเคราะห์ระบบ / ผู้พัฒนาระบบที่ต้องสั่งงาน AI Dev เป็นประจำ  
**Initial Target:** ใช้งานส่วนตัวหรือทีมเล็กในองค์กร  
**Recommended Stack:** Laravel + MySQL + Bootstrap 5  
**Export Format:** Markdown `.md`, Copy to Clipboard, ZIP รวมไฟล์  
**AI Integration:** เริ่มจาก Manual Builder ก่อน แล้วค่อยเพิ่ม AI Assisted Builder

## Practical AI Dev Skill for GPT + Codex
**1.แยกเป้าหมายจริง
  **ระบบนี้ทำเพื่อใคร
  **ใช้แก้ปัญหาอะไร
  **อ่านอย่างเดียวหรือเขียนข้อมูล
  **มีข้อจำกัดอะไร เช่น HOSxP, BMS AI, local web, SQL only

**2. แปลงเป็น Context ที่ AI Dev ใช้ได้
  **DESIGN.md = หน้าตา UX/UI, สี, layout, component, behavior
  **REQUIREMENTS.md = ขอบเขตงาน, feature, rule, definition of done
  **SKILL.md = วิธีทำงาน, คำสั่ง, workflow, test, ข้อห้าม, style ของโปรเจค

**3. ให้ AI คิดก่อนลงมือ
  **ห้ามเริ่มแก้โค้ดทันทีถ้างานยังไม่ชัด
  **ต้องสรุป blueprint ก่อน
  **ต้องระบุไฟล์ที่จะสร้าง/แก้
  **ต้องระบุผลลัพธ์ที่ต้องตรวจ

**4. Execute แบบควบคุม
  **ทำทีละ phase
  **ไม่สร้างของเกินคำสั่ง
  **ไม่เปลี่ยน database/table โดยไม่จำเป็น
  **ถ้าเป็นรายงาน HOSxP ให้เน้น SELECT อย่างเดียวก่อน

**5. Verification Loop
  **รัน test / lint / build เท่าที่ทำได้
  **อ่าน error log
  **แก้ซ้ำ 1–3 รอบ
  **สรุปสิ่งที่แก้และสิ่งที่ยังไม่แน่ใจ

**6. Healthcare UI Standard
  **UI ต้องอ่านง่ายกว่าสวย
  **ตารางต้องกรอง/ค้นหา/เรียงลำดับได้
  **ค่าเสี่ยงหรือผิดปกติต้องเห็นชัด
  **ห้ามใช้กราฟหนักโดยไม่จำเป็น
  **ต้องออกแบบเพื่อผู้ใช้งานโรงพยาบาลที่ไม่มีเวลานั่งตีความ

##ภาพรวมระบบที่ควรทำ
ข้อมูลจากคุณ
↓
แบบฟอร์มถามเป็นขั้นตอน
↓
ระบบช่วยจัดหมวด / เช็กข้อมูลขาด
↓
สร้างเอกสาร .md
↓
สร้าง Prompt สั่ง GPT / Codex / AI Dev
↓
ส่งออกเป็นไฟล์ หรือ copy ไปใช้ทันที

---

## 1. Core Principle

ระบบนี้ไม่ใช่แค่ Prompt Generator แต่เป็น **AI-assisted specification workflow system**

ระบบต้องช่วยผู้ใช้ทำงานตามลำดับนี้:

```text
Project Intake
→ AI/Manual Requirement Interview
→ Context Builder
→ Blueprint Builder
→ Document Generator
→ Prompt Generator
→ Quality Gate
→ Export
```

หลักการสำคัญ:

1. ต้องบังคับให้ข้อมูลครบก่อนสร้างเอกสาร
2. ต้องแบ่งงานเป็น phase ชัดเจน
3. ต้องแยกไฟล์ตามหน้าที่ ไม่รวมทุกอย่างเป็น prompt เดียว
4. ต้องรองรับการสร้าง prompt ตาม AI เป้าหมาย
5. ต้องเก็บประวัติเอกสารและ prompt เพื่อย้อนตรวจได้
6. ต้องมีข้อห้ามด้านข้อมูลอ่อนไหว โดยเฉพาะงานโรงพยาบาล
7. ต้องออกแบบ UI ให้อ่านง่าย กดไม่พลาด และตรวจสอบสถานะได้ชัดเจน


---

## 2. Output Documents

ระบบต้องสร้างเอกสารหลักอย่างน้อยดังนี้:

```text
PROJECT_BRIEF.md
REQUIREMENTS.md
DESIGN.md
SKILL.md
WORKFLOW.md
CODEX_PROMPT.md
GPT_PROMPT.md
BMS_AI_PROMPT.md
FIGMA_PROMPT.md
```

เอกสารแต่ละไฟล์ต้องมีหน้าที่ชัดเจน:

| File | Purpose |
|---|---|
| `PROJECT_BRIEF.md` | สรุปโปรเจคแบบสั้นสำหรับให้ AI เข้าใจภาพรวม |
| `REQUIREMENTS.md` | ขอบเขตงาน, feature, rule, user, data source, acceptance criteria |
| `DESIGN.md` | UX/UI, layout, component, สี, ตาราง, filter, dashboard behavior |
| `SKILL.md` | วิธีทำงานของ AI Dev, workflow, ข้อห้าม, วิธีตรวจงาน |
| `WORKFLOW.md` | ขั้นตอนทำงานเป็น phase สำหรับคนหรือ Codex |
| `CODEX_PROMPT.md` | prompt สั่ง Codex ให้ทำงานใน repo จริง |
| `GPT_PROMPT.md` | prompt สั่ง GPT ให้ช่วยวิเคราะห์/ตรวจ/ออกแบบ |
| `BMS_AI_PROMPT.md` | prompt แบบสั้นมากสำหรับ AI ที่รับคำสั่งซับซ้อนไม่ดี |
| `FIGMA_PROMPT.md` | prompt สำหรับสร้าง UI mockup/design |

---

## 3. Phase Roadmap

ให้ Codex ทำงานตาม phase เท่านั้น ห้ามข้าม phase ถ้ายังไม่ผ่าน Definition of Done ของ phase ก่อนหน้า

---

# PHASE 1 — Project Foundation & Manual Spec Builder

## Goal

สร้างระบบพื้นฐานแบบยังไม่เชื่อม AI เพื่อให้ผู้ใช้สามารถสร้างโปรเจค กรอกข้อมูล และ generate เอกสาร `.md` ด้วย template ได้ก่อน

## Scope

### 1.1 Project Management

ต้องมีหน้าจัดการโปรเจค:

- แสดงรายการโปรเจคทั้งหมด
- สร้างโปรเจคใหม่
- แก้ไขโปรเจค
- ลบโปรเจคแบบมี confirmation
- ดูรายละเอียดโปรเจค
- กำหนดสถานะโปรเจค

Project status:

```text
Draft
Need Info
Ready for AI Review
Ready for Codex
In Development
Done
Archived
```

### 1.2 Project Intake Wizard

ต้องมี wizard สำหรับเก็บข้อมูลโปรเจคทีละขั้น

ข้อมูลขั้นต่ำ:

```text
project_name
project_slug
project_type
problem_statement
project_goal
primary_users
secondary_users
data_source
read_write_mode
known_tables
known_fields
screens_required
filters_required
reports_required
charts_required
constraints
non_goals
target_ai_tools
export_documents
notes
```

ค่า `project_type` ต้องมีอย่างน้อย:

```text
Dashboard
Report
CRUD Web App
HOSxP SQL Report
Local Web Dashboard
AI Agent
Notification Bot
Figma UI Design
Other
```

ค่า `read_write_mode` ต้องมี:

```text
Read-only
Read-write
Mixed
Unknown
```

### 1.3 Manual Template Generator

ระบบต้องสร้างเอกสารจาก template โดยยังไม่ต้องเรียก AI

ต้องสร้างได้อย่างน้อย:

```text
PROJECT_BRIEF.md
REQUIREMENTS.md
DESIGN.md
SKILL.md
CODEX_PROMPT.md
```

### 1.4 Export

ต้อง export ได้:

- Copy Markdown ต่อไฟล์
- Download `.md` ต่อไฟล์
- Download ZIP รวมทุกไฟล์ของโปรเจค

## Database Tables

ขั้นต่ำของ Phase 1:

```text
projects
project_intakes
documents
document_templates
```

## UI Requirements

- ใช้ Bootstrap 5
- layout อ่านง่าย ไม่แน่นเกินไป
- ทุก input ต้องมี label ถาวร
- ปุ่มหลักสูงอย่างน้อย 44px
- สถานะต้องใช้สีพร้อมข้อความ ห้ามใช้สีอย่างเดียว
- ปุ่มลบต้องใช้สีแดงเท่านั้น และต้องมี confirmation

## Definition of Done

Phase 1 จะถือว่าเสร็จเมื่อ:

- สร้างโปรเจคใหม่ได้
- กรอก intake wizard ได้ครบ
- บันทึกข้อมูลลง MySQL ได้
- สร้างเอกสาร `.md` จาก template ได้
- export ZIP ได้
- copy markdown ได้
- ไม่มี error ตอน run migration
- ไม่มี error ตอนเปิดหน้า project list, intake, documents, export

---

# PHASE 2 — Document Builder & Quality Gate

## Goal

เพิ่มความสามารถในการตรวจความครบของ requirement และทำให้เอกสารที่สร้างมีคุณภาพพอส่งต่อให้ AI Dev

## Scope

### 2.1 Document Builder

ต้องมีหน้าจัดการเอกสารของโปรเจค:

- แสดงรายการเอกสารทั้งหมดของโปรเจค
- เปิดดูเอกสาร
- แก้ไขเอกสารใน textarea หรือ markdown editor
- บันทึก version ใหม่
- ดู version history แบบพื้นฐาน
- regenerate เอกสารจากข้อมูล intake ได้

### 2.2 Quality Checklist

ระบบต้องมี checklist ตรวจความครบของ requirement

Checklist ขั้นต่ำ:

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

### 2.3 Missing Information Detector

ระบบต้องตรวจได้ว่าข้อมูลสำคัญยังว่างอยู่ และแสดงผลเป็นรายการ:

```text
Missing
Incomplete
Ready
```

ตัวอย่าง:

```text
❌ ยังไม่ระบุ data source
⚠️ ระบุผู้ใช้แล้ว แต่ยังไม่ระบุสิทธิ์การใช้งาน
✅ มีข้อห้ามของระบบแล้ว
```

### 2.4 Document Status

เอกสารแต่ละไฟล์ต้องมี status:

```text
Draft
Generated
Edited
Need Review
Ready
```

## Database Tables

เพิ่มหรือปรับตาราง:

```text
document_versions
quality_checks
quality_check_items
```

## Definition of Done

Phase 2 จะถือว่าเสร็จเมื่อ:

- แก้ไขเอกสารที่ generate แล้วได้
- บันทึก version เอกสารได้
- ตรวจ checklist ได้
- แสดงข้อมูลที่ขาดได้
- regenerate เอกสารได้โดยไม่ทำให้ version เก่าหาย
- Export ZIP ใช้ version ล่าสุดของเอกสาร

---

# PHASE 3 — Prompt Factory

## Goal

สร้าง prompt สำหรับ AI แต่ละประเภทจาก requirement ชุดเดียวกัน โดยปรับภาษาตามความสามารถและข้อจำกัดของ AI เป้าหมาย

## Scope

### 3.1 Prompt Types

ระบบต้องสร้าง prompt ได้อย่างน้อย:

```text
GPT Analysis Prompt
Codex Build Prompt
Codex Review Prompt
BMS AI Short Prompt
Figma UI Prompt
General AI Dev Prompt
```

### 3.2 Target AI Profiles

ต้องมี profile ของ AI เป้าหมาย:

```text
GPT
Codex
BMS AI
Figma AI
Claude Code
Kimi
Other
```

แต่ละ profile ต้องกำหนดได้:

```text
name
description
prompt_style
max_prompt_length
supports_long_context
supports_code_execution
supports_file_context
requires_short_instruction
default_output_format
```

### 3.3 Prompt Optimization Rules

ระบบต้องใช้กติกาต่อไปนี้:

#### GPT Prompt

- ใช้เพื่อวิเคราะห์ ตรวจ logic ออกแบบ หรือหาช่องโหว่
- ให้ context ได้ยาว
- ให้ถามกลับเมื่อข้อมูลไม่ครบ
- ให้แยกประเด็นเป็นหัวข้อ

#### Codex Prompt

- ใช้สั่งงานใน repo จริง
- ต้องบอกให้อ่านไฟล์ `.md`
- ต้องสั่งให้ทำ blueprint ก่อนลงมือ
- ต้องทำทีละ phase
- ต้องรัน test/build ถ้ามี
- ต้องสรุปไฟล์ที่แก้
- ต้องไม่แก้ scope เกิน requirement

#### BMS AI Prompt

- ต้องสั้น
- ต้องตรง
- หลีกเลี่ยงคำสั่งซับซ้อน
- ระบุข้อห้ามชัดเจน
- เน้นงานเดียวต่อ prompt
- เหมาะกับ report/dashboard เฉพาะหน้า

#### Figma AI Prompt

- เน้น UI layout
- ระบุ user, purpose, screen, component
- ใช้ภาษาอังกฤษได้
- ระบุ style clinical/clean/readable

### 3.4 Prompt History

ทุกครั้งที่ generate prompt ต้องบันทึก history:

```text
project_id
target_ai
prompt_type
source_document_version
prompt_content
created_at
```

## Database Tables

เพิ่ม:

```text
ai_profiles
prompt_templates
generated_prompts
prompt_versions
```

## Definition of Done

Phase 3 จะถือว่าเสร็จเมื่อ:

- สร้าง prompt แยกตาม target AI ได้
- Prompt ของ Codex มี phase และ verification loop
- Prompt ของ BMS AI ถูกย่อให้สั้นได้
- Prompt ของ Figma AI มีคำอธิบาย UI ชัดเจน
- บันทึก prompt history ได้
- Export ZIP รวม prompt ล่าสุดได้

---

# PHASE 4 — AI Assisted Builder

## Goal

เชื่อม AI ให้ช่วยคิด ถาม วิเคราะห์ วิจารณ์ และสร้างเอกสาร โดยยังคงให้ผู้ใช้ควบคุมก่อน export

## Scope

### 4.1 AI Provider Settings

ระบบต้องรองรับ AI provider แบบ config ได้

ข้อมูลที่ต้องมี:

```text
provider_name
api_base_url
api_key_env_name
default_model
is_active
```

ห้ามเก็บ API key ตรงใน database  
API key ต้องอยู่ใน `.env` เท่านั้น

### 4.2 AI Modes

ต้องมี AI mode อย่างน้อย 5 แบบ:

```text
Interview Mode
Critic Mode
Blueprint Mode
Generate Mode
Rewrite/Optimize Mode
```

#### Interview Mode

AI ต้องถามข้อมูลที่ขาดแบบเป็นข้อ ๆ  
ต้องไม่ generate เอกสารทันทีถ้าข้อมูลยังขาด

#### Critic Mode

AI ต้องตรวจ requirement และชี้จุดอ่อน เช่น:

```text
scope กว้างเกิน
ไม่มี data source
ไม่มี definition of done
ไม่มีข้อห้าม
ยังไม่ระบุหน้าจอ
ยังไม่ระบุ target AI
```

#### Blueprint Mode

AI ต้องสร้างแผนการทำงานเป็น phase/module ก่อนสร้างเอกสารหรือส่ง Codex

#### Generate Mode

AI สร้างเอกสาร `.md` จาก context ปัจจุบัน

#### Rewrite/Optimize Mode

AI ปรับภาษา prompt ให้เหมาะกับ AI เป้าหมาย

### 4.3 AI Workspace

ต้องมีหน้าคุยกับ AI ในบริบทของโปรเจค:

- เลือก mode ได้
- เห็น context ของโปรเจค
- ส่งข้อความให้ AI
- เห็นคำตอบ AI
- บันทึก session
- นำคำตอบ AI ไปเติมใน intake หรือ document ได้

### 4.4 AI Run Logs

ทุก AI call ต้องเก็บ log:

```text
project_id
session_id
mode
input_prompt
output_text
model
status
error_message
created_at
```

## Database Tables

เพิ่ม:

```text
ai_providers
ai_sessions
ai_messages
ai_runs
```

## Safety Requirements

ก่อนส่งข้อมูลเข้า AI ต้องมี safety layer:

- มี warning ว่าข้อมูลจะถูกส่งออกไป AI provider
- มีปุ่ม Mask Sensitive Data
- ตรวจ pattern เบื้องต้นของ CID, HN, เบอร์โทร, ชื่อ-นามสกุล, ที่อยู่
- แสดง preview prompt ก่อนส่ง
- ให้ผู้ใช้ยืนยันก่อนส่งข้อมูลที่มีความเสี่ยง
- ห้าม auto-send ข้อมูลจากฐานจริงโดยไม่ preview

## Definition of Done

Phase 4 จะถือว่าเสร็จเมื่อ:

- ตั้งค่า AI provider ผ่าน `.env` ได้
- เรียก AI ผ่าน service กลางได้
- ใช้ Interview Mode ได้
- ใช้ Critic Mode ได้
- ใช้ Blueprint Mode ได้
- ใช้ Generate Mode ได้
- ใช้ Rewrite/Optimize Mode ได้
- เก็บ AI session และ AI run log ได้
- มี preview ก่อนส่ง prompt
- มีระบบ mask sensitive data ขั้นพื้นฐาน

---

# PHASE 5 — Healthcare & Clinical UI Preset

## Goal

เพิ่ม preset สำหรับงานโรงพยาบาล/สาธารณสุข เพื่อให้สร้าง requirement และ design ได้เร็วขึ้นและปลอดภัยขึ้น

## Scope

### 5.1 Healthcare Project Preset

ต้องมี preset สำหรับ:

```text
Hospital Dashboard
HOSxP SQL Report
Patient Case Audit
AI Dashboard
ITSUPPORT Dashboard
```

### 5.2 Clinical UI Rules

เมื่อเลือก healthcare preset ระบบต้องเติม design rule อัตโนมัติ:

- ใช้ clinical clean layout
- อ่านง่ายมากกว่าสวย
- ใช้สีหลักโทนฟ้า
- สีแดงใช้เฉพาะ error/destructive/critical
- สถานะต้องมีข้อความคู่กับสีหรือ icon
- ตารางต้องอ่านง่ายและ filter ได้
- input ต้องมี label ถาวร
- interactive target อย่างน้อย 44px
- notification สำคัญห้าม auto-dismiss
- กราฟต้องไม่หนักเกินจำเป็น
- ถ้ามีข้อมูลผู้ป่วย ต้องมี masking rule

### 5.3 HOSxP Report Rules

เมื่อเลือก HOSxP SQL Report:

- default เป็น read-only
- ห้าม generate SQL ที่แก้ข้อมูล เช่น INSERT/UPDATE/DELETE/DROP/ALTER/TRUNCATE
- เน้น SELECT อย่างเดียว
- ต้องระบุ table และ field ที่ใช้
- ต้องระบุ date field
- ต้องระบุ filter
- ต้องมีข้อจำกัดเรื่อง performance
- query ต้องไม่สร้าง temp table ถ้าผู้ใช้ระบุว่าห้าม
- ต้องมี note เรื่องทดสอบ query บนฐาน DEV ก่อน

## Database Tables

เพิ่มหรือใช้ template table เดิม:

```text
project_presets
preset_rules
preset_templates
```

## Definition of Done

Phase 5 จะถือว่าเสร็จเมื่อ:

- เลือก healthcare preset ได้
- preset เติมค่า default ลง intake ได้
- document generator ใส่ clinical UI rules ได้
- HOSxP SQL Report preset ใส่ read-only และ SELECT-only rule ได้
- prompt สำหรับ BMS AI ถูกสร้างแบบสั้นและมีข้อห้ามชัดเจน

---

# PHASE 6 — Workflow, Versioning & Review System

## Goal

เพิ่มระบบติดตามความคืบหน้า version และ review เพื่อให้โปรเจคซับซ้อนขึ้นแล้วยังควบคุมได้

## Scope

### 6.1 Workflow Board

มี board หรือ list แสดงสถานะงาน:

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
```

### 6.2 Version Compare

ต้องดูความแตกต่างของเอกสารแต่ละ version ได้แบบพื้นฐาน

ขั้นต่ำ:

- แสดง version ก่อนหน้า
- แสดง version ปัจจุบัน
- แสดง timestamp
- แสดงว่าใครหรือ mode ไหนเป็นคนสร้าง

### 6.3 Review Notes

ผู้ใช้สามารถเพิ่ม note ตรวจงานได้:

```text
project_id
document_id
note
status
created_at
```

### 6.4 Definition of Done Per Phase

แต่ละ phase ของโปรเจคต้องกำหนด DoD ได้  
ระบบต้องเตือนถ้าจะ export prompt ไป Codex โดยยังไม่มี DoD

## Database Tables

เพิ่ม:

```text
workflow_states
project_workflow_items
review_notes
phase_definitions
```

## Definition of Done

Phase 6 จะถือว่าเสร็จเมื่อ:

- มี workflow board
- เอกสารมี version history ใช้งานได้
- เพิ่ม review note ได้
- กำหนด DoD ต่อ phase ได้
- ระบบเตือนก่อน export ถ้าไม่มี DoD

---

# PHASE 7 — Repo Context & Codex Handoff

## Goal

เพิ่มความสามารถในการเตรียม context สำหรับส่งต่อ Codex โดยอ้างอิงโครงสร้าง repo จริง

## Scope

### 7.1 Repo Context Intake

ผู้ใช้ต้องกรอกหรือ upload ข้อมูล repo ได้:

```text
repo_name
tech_stack
folder_structure
important_files
database_info
build_command
test_command
lint_command
deploy_notes
```

### 7.2 Codex Handoff Prompt

ระบบต้องสร้าง prompt สำหรับ Codex ที่มี:

```text
Project context
Phase ที่ต้องทำ
Files to read
Files allowed to edit
Files forbidden to edit
Commands to run
Verification checklist
Commit instruction
Expected output
```

### 7.3 File Boundary Rules

Prompt ต้องระบุขอบเขตไฟล์:

```text
Allowed to edit:
- app/*
- resources/views/*
- routes/web.php
- database/migrations/*

Do not edit:
- .env
- production config
- vendor/*
- node_modules/*
```

### 7.4 Codex Execution Checklist

ก่อน export ต้องมี checklist:

```text
มี REQUIREMENTS.md
มี DESIGN.md
มี SKILL.md
มี phase ที่จะทำ
มี DoD
มี command สำหรับ test/build
มีข้อห้าม
มี rollback note
```

## Definition of Done

Phase 7 จะถือว่าเสร็จเมื่อ:

- กรอก repo context ได้
- สร้าง Codex handoff prompt ได้
- Prompt ระบุ phase ชัดเจน
- Prompt มี allowed/forbidden files
- Prompt มี command สำหรับ verify
- Export ZIP รวมไฟล์ handoff ได้

---

# PHASE 8 — Optional Integrations

## Goal

เพิ่ม integration ภายนอกเมื่อระบบหลักนิ่งแล้ว

## Scope

Phase นี้ยังไม่ต้องทำใน MVP

ตัวเลือกในอนาคต:

```text
GitHub integration
Local Git command helper
Figma prompt library
Template marketplace
Team workspace
Role permission
Cloud backup
Direct Codex CLI command generator
```

## Definition of Done

Phase 8 จะเริ่มทำได้เมื่อ Phase 1-7 ใช้งานได้จริงแล้วเท่านั้น

---

## 4. Global Non-Goals

สิ่งที่ยังไม่ต้องทำในรอบแรก:

```text
ยังไม่ต้องทำ multi-tenant SaaS
ยังไม่ต้องเชื่อม GitHub ตั้งแต่แรก
ยังไม่ต้องสั่ง Codex อัตโนมัติจากระบบ
ยังไม่ต้องอ่านฐาน HOSxP จริง
ยังไม่ต้องดึงข้อมูลผู้ป่วยจริง
ยังไม่ต้องทำ user permission ซับซ้อน
ยังไม่ต้องทำ mobile app
ยังไม่ต้องทำ realtime collaboration
```

---

## 5. Global Safety Rules

ใช้กับทุก phase:

1. ห้ามส่งข้อมูลผู้ป่วยจริงเข้า Cloud AI โดยไม่ mask
2. ห้ามเก็บ API key ใน database
3. ห้ามสร้าง prompt ที่สั่ง AI แก้ production database โดยตรง
4. ห้าม generate SQL ทำลายข้อมูลถ้า project type เป็น report/dashboard
5. ห้าม auto-execute command ภายนอกโดยไม่ให้ผู้ใช้เห็นก่อน
6. ต้องมี preview ก่อน export prompt สำคัญ
7. ต้องเก็บประวัติ prompt และ AI response เมื่อใช้ AI integration
8. ต้องให้ผู้ใช้ควบคุมการส่งข้อมูลออกนอกเครื่องเสมอ

---

## 6. Global UI Requirements

ใช้กับทุกหน้าจอ:

- Layout ต้องอ่านง่ายและสะอาด
- ใช้สีสถานะพร้อมข้อความเสมอ
- สีแดงใช้เฉพาะ error, critical, destructive
- ปุ่มหลักต้องเด่นและมีข้อความชัด
- ปุ่มอันตรายต้องมี confirmation
- Form input ทุกช่องต้องมี label
- ห้ามใช้ placeholder แทน label
- ข้อมูล code/id/table/field ใช้ monospace
- ตารางต้องมี empty state
- error ต้องบอกวิธีแก้
- ปุ่มกดและ input ต้องสูงอย่างน้อย 44px
- ต้องรองรับหน้าจอ desktop เป็นหลัก

---

## 7. Global Technical Requirements

### Backend

- Laravel
- MySQL
- Migration สำหรับทุกตาราง
- Service class สำหรับ generator และ AI provider
- Validation request แยกตาม form
- Controller แยกตาม module
- ห้ามเขียน logic หนักใน Blade

### Frontend

- Bootstrap 5
- Blade template
- ใช้ component ซ้ำสำหรับ card, badge, form field, status, alert
- Markdown editor ใช้ textarea ก่อนใน MVP
- ไม่ต้องเพิ่ม SPA framework ใน Phase 1

### Export

- Markdown file ต้อง encode เป็น UTF-8
- ZIP ต้องรวมเอกสารล่าสุด
- ชื่อไฟล์ต้องชัดเจน
- Copy button ต้องใช้ clipboard API

### AI Provider

- เรียกผ่าน service กลางเท่านั้น
- provider ต้องเปลี่ยนได้
- API key อ่านจาก `.env`
- AI call ต้องมี timeout
- error จาก AI ต้องแสดงแบบอ่านเข้าใจ
- ต้องเก็บ log ทุกครั้งที่เรียก AI

---

## 8. Suggested Folder Structure

```text
app/
  Http/
    Controllers/
      ProjectController.php
      IntakeController.php
      DocumentController.php
      PromptController.php
      QualityCheckController.php
      AiWorkspaceController.php
      ExportController.php
  Services/
    DocumentGeneratorService.php
    PromptGeneratorService.php
    QualityCheckService.php
    AiProviderService.php
    SensitiveDataMaskerService.php
    ZipExportService.php
  Models/
    Project.php
    ProjectIntake.php
    Document.php
    DocumentVersion.php
    PromptTemplate.php
    GeneratedPrompt.php
    AiSession.php
    AiMessage.php
    AiRun.php

resources/
  views/
    projects/
    intake/
    documents/
    prompts/
    ai/
    exports/
    components/

database/
  migrations/
  seeders/

storage/
  app/
    exports/
```

---

## 9. Codex Working Rules

เมื่อ Codex อ่านไฟล์นี้ ให้ทำตามนี้:

1. อ่าน phase ปัจจุบันให้ชัด
2. ทำเฉพาะ phase ที่ผู้ใช้สั่ง
3. ห้าม implement feature ของ phase ถัดไปก่อน
4. ก่อนเขียนโค้ด ให้สรุป blueprint สั้น ๆ
5. แก้ไฟล์เท่าที่จำเป็น
6. ถ้าต้องสร้างตาราง ให้สร้าง migration
7. หลังทำเสร็จ ต้องรันคำสั่ง verify เท่าที่ทำได้
8. สรุปไฟล์ที่แก้
9. สรุปวิธีทดสอบ
10. ถ้ามีข้อสงสัย ให้หยุดและถามเฉพาะจุดที่ block งานจริง

---

## 10. First Codex Target

ให้เริ่มจาก:

```text
PHASE 1 — Project Foundation & Manual Spec Builder
```

ห้ามเริ่ม Phase 2-8 จนกว่า Phase 1 ผ่าน Definition of Done

