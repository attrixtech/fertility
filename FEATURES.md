# thrumble.fertility — Complete Feature Guide

> **Thrumble Product Suite** | **Domain:** Reproductive Medicine, IVF Laboratory & Assisted Conception Clinical OS  
> **Codebase Path:** `/home/hexpit/thrumble/fertility` | **Framework:** Laravel 12 (PHP 8.2+)

---

## 1. Executive Overview

**thrumble.fertility** is a clinical operating system engineered under the **Thrumble** banner for fertility clinics, IVF hospitals, embryology laboratories, and assisted reproductive technology (ART) centres. It unifies the entire reproductive care continuum—from initial infertility enquiry and couple diagnostic workup through controlled ovarian stimulation, surgical ovum pick-up (OPU), embryology grading, embryo transfer, failure root-cause analysis (RCA), high-risk antenatal care (ANC), labor & delivery documentation, pediatric multi-dose immunization tracking, and liquid nitrogen ($LN_2$) cryobank management—into a single 12-module clinical workstation.

### Ideal Target Business in India
- **Standalone IVF & Fertility Centres** seeking an end-to-end paperless clinical and embryology workflow compliant with India's **National ART (Regulation) Act** statutory consent workflows.
- **Multi-Specialty Obstetrics, Gynecology & Reproductive Medicine Clinics** managing high-risk IVF conceptions from stimulation through delivery and early pediatric vaccination milestones.
- **Andrology & Embryology Labs / Bio-Repositories** needing structured tracking of OPU yields, Gardner blastocyst grading, and tank-to-straw cryopreservation inventory.

### Core Value Proposition
- **Complete Conception-to-Cradle Traceability:** Links every newborn and pediatric vaccination schedule directly back to the delivery record, antenatal care record, embryo transfer, IVF cycle, and registered couple (`CPL-XXXX`).
- **Low-Light Clinical Ergonomics:** Built with a **100% Monochrome Light Theme** (`#ffffff` canvas, `#000000` crisp typography and 1px borders) specifically suited for low-light embryology labs and ultrasound suites without color fatigue.
- **Indian Clinical & Regulatory Readiness:** Includes National ART Act **Form ART-04** statutory consent preview/printing, physical signed scan upload/verification (`PDF/JPG/PNG/WEBP` up to 15 MB), `+91` Indian mobile formatting, Aadhaar/National ID/Passport/Driver License KYC tagging, and Indian National Immunization milestone bundles (BCG, OPV-0, Pentavalent, Rotavirus, PCV, TCV, JE, Vitamin A, MMR).
- **Zero-Bloat Single-Workstation Architecture:** Fast server-rendered Blade UI with instant client-side table filtering and searchable couple/cycle selectors—no heavy SPA build step required to run in production.

### Quick Codebase Metrics
| Metric | Count / Value | Codebase Verification |
| :--- | :--- | :--- |
| **Clinical Modules (Tabs)** | **12** | `overview`, `leads`, `couples`, `cycles`, `laboratory`, `transfers`, `failures`, `antenatal`, `deliveries`, `pediatrics`, `cryobank`, `settings` |
| **Eloquent Models** | **16** | `User`, `ClinicSetting`, `Lead`, `Patient`, `Couple`, `InfertilityWorkup`, `IvfCycle`, `FollicularScan`, `OpuAndLabRecord`, `EmbryoTransfer`, `CycleOutcome`, `AntenatalRecord`, `DeliveryRecord`, `BabyRecord`, `VaccinationSchedule`, `CryobankStorage` |
| **Web Routes (`routes/web.php`)** | **49 endpoints** (50 incl. `/up`) | 4 auth routes (`/login`, `/logout`) + 45 authenticated clinical/admin routes |
| **RBAC Clinical Roles** | **7 roles** | Defined in `User::canAccessTab()` and user provisioning dropdowns |
| **Database Migrations** | **8 files** | 3 Laravel core migrations + 5 domain migrations (`15` domain/core tables) |
| **Core Stack** | **Laravel 12 + Blade + Vanilla JS** | PHP `^8.2`, `laravel/framework: ^v12.72.0`, `Plus Jakarta Sans` & `JetBrains Mono` |

---

## 2. Technology Stack & Architecture

Verified directly from `composer.json`, `package.json`, `bootstrap/app.php`, `config/`, and `resources/views/`:

| Layer | Technology / Implementation | Details |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel `^v12.72.0` (`PHP ^8.2`) | Monolithic MVC architecture centered on `AuthController` and `IvfController`. |
| **CLI & Dev Tooling** | `laravel/tinker ^2.9`, `laravel/pail`, `laravel/pint`, `laravel/boost`, `phpunit/phpunit ^11.0`, `fakerphp/faker` | Standard Laravel 12 dev/test toolchain. |
| **Frontend UI** | Blade Templates + Custom Monochrome CSS + Vanilla JS | Located in `resources/views/ivf/` (`layout.blade.php`, `login.blade.php`, `index.blade.php`). Uses Google Fonts (`Plus Jakarta Sans` & `JetBrains Mono`). |
| **Asset Bundler (Optional/Configured)** | Vite `^8.0.0`, `laravel-vite-plugin ^3.1`, `@tailwindcss/vite ^4.0.0`, `tailwindcss ^4.0.0` | Configured in `package.json` & `vite.config.js`; current IVF views inline monochrome CSS directly without `@vite`. |
| **Authentication & Session** | Laravel `web` guard (`AuthController`) | Database-backed sessions (`SESSION_DRIVER=database`), bcrypt hashing (`BCRYPT_ROUNDS=12`), "Keep me signed in" remember token support. |
| **RBAC** | Model-level tab gating (`User::canAccessTab`) | Controls sidebar visibility and `GET /?tab=...` access in `IvfController::index()`. |
| **File Storage** | Laravel `local` disk (`Storage::disk('local')`) | Stores uploaded signed consent scans in `storage/app/private/consents/` and serves them via `response()->file()`. |
| **Print & Export** | Browser Print (`window.print()`) | Used for printing the Form ART-04 Legal Informed Consent document; no server-side PDF (`dompdf`) or Excel (`maatwebsite/excel`) packages are installed. |
| **Database & Queue** | MySQL (`DB_DATABASE=ivf` in `.env.example`), Database Cache & Queue | Compatible with MySQL 8+, MariaDB 10.4+, or SQLite. |
| **CSRF Configuration** | Disabled globally in `bootstrap/app.php` | `$middleware->validateCsrfTokens(except: ['*'])` is configured alongside `@csrf` tokens in forms. |

---

## 3. User Roles & Access Control

### Authentication & Portal Architecture
- **Login Portal (`GET /login`, `POST /login`):** Protected by `guest` middleware. Includes email/password validation, `remember` checkbox, error display, and **4 one-click demo login shortcuts** (`fillLogin()` JS helper) for immediate role evaluation.
- **Logout (`POST /logout`, `GET /logout`):** Logs out the authenticated user, invalidates the session, and regenerates the session token.
- **Single Workstation Shell (`GET /`):** Protected by `auth` middleware. Navigates across the 12 modules via `?tab=<module_slug>` query parameters, dynamically filtering sidebar navigation categories (`MAIN SYSTEM`, `TREATMENT & LAB`, `MATERNITY & BIO-BANK`, `ADMINISTRATION`) and enforcing tab access in `IvfController::index()`.

### Clinical Role Matrix (Verified in `App\Models\User::canAccessTab()`)

| Clinical Role | Overview | Enquiries & CRM | Couples & Workup | Stimulation & Scans | OPU & Lab | Embryo Transfers | Failure RCA | Antenatal (ANC) | Labor & Delivery | Pediatrics & Vaccines | Cryobank | Settings & RBAC |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **Super Admin / Medical Director** *(or any role containing `admin`/`director`)* | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Senior Reproductive Endocrinologist** | ✅ | ✅ | ✅ | ✅ | ❌ | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ | ❌ |
| **Chief Embryologist** | ✅ | ❌ | ❌ | ✅ | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ | ✅ | ❌ |
| **Consultant Obstetrician** | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ | ❌ | ✅ | ✅ | ❌ | ❌ | ❌ |
| **Consultant Pediatrician** | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ | ✅ | ❌ | ❌ |
| **Senior Clinical Nurse** | ✅ | ❌ | ❌ | ✅ | ❌ | ❌ | ❌ | ✅ | ❌ | ✅ | ❌ | ❌ |
| **Clinic Receptionist / CRM** | ✅ | ✅ | ✅ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |

*Fallback rule:* Any unrecognized role defaults to `['overview']` only.

### Seeded Demo Accounts (`DatabaseSeeder.php`)
All seeded users have `status = 'Active'` and password `password`:
1. `elena@fertility.thrumble.online` — **Dr. Elena Vance, MD** (`Super Admin / Medical Director`)
2. `sarah@fertility.thrumble.online` — **Dr. Sarah Chen, PhD** (`Chief Embryologist`)
3. `rachel@fertility.thrumble.online` — **Dr. Rachel Morgan** (`Consultant Obstetrician`)
4. `claire@fertility.thrumble.online` — **Claire Dupont, RN** (`Senior Clinical Nurse`)

---

## 4. Detailed Module-by-Module Feature Breakdown

### 4.1 Overview & Clinical Command Center (`?tab=overview`)
- **Live Database KPI Strip (7 Cards):**
  1. `Enquiries & Leads` — `Lead::count()`
  2. `Registered Couples` — `Couple::count()`
  3. `Active Stimulation` — `IvfCycle::whereIn('status', ['Stimulation', 'OPU_Scheduled', 'OPU_Completed', 'Embryo_Culture'])->count()`
  4. `Re-attempts Managed` — `IvfCycle::where('is_reattempt', true)->count()`
  5. `Cryobank Straws` — `CryobankStorage::where('status', 'Stored')->sum('quantity')`
  6. `Delivered Babies` — `BabyRecord::count()`
  7. `Vaccines Tracked` — `VaccinationSchedule::where('status', 'Scheduled')->count()`
- **Clinical Performance & Quality Benchmarks Panel (6 Cards):** Displays Clinical Pregnancy Rate (CPR), 2PN Fertilization Rate, Day 5 Blastulation Rate, Single Embryo Transfer (SET), Embryo Cryo Survival, and Live Birth Take-Home Rate *(see Section 9 Implementation Notes regarding static display values)*.
- **Quick Summary Tables:**
  - **Active Treatment Cycles:** Shows the latest 4 cycles (`CYC-{id}`, Wife Name, Couple Code, Protocol, Status badge) with quick link to `?tab=cycles`.
  - **Upcoming Pediatric Vaccinations:** Shows 4 vaccination schedule records (`Baby Name`, `Baby Code`, `Vaccine Name`, `Milestone`, `Status`) with quick link to `?tab=pediatrics`.

### 4.2 Enquiries & Patient Relationship CRM (`?tab=leads`)
- **Auto-Generated Lead Codes:** Format `LED-YYYY-XXX` (e.g., `LED-2026-001`), generated via `'LED-' . date('Y') . '-' . str_pad(Lead::count() + 1, 3, '0', STR_PAD_LEFT)`.
- **Captured Fields & Validations:**
  - `wife_name` (required), `husband_name` (nullable), `phone` (required, prefilled `+91 `), `email` (nullable, email-validated).
  - `infertility_years` (required integer `>= 0`), `infertility_type` (`Primary` or `Secondary`).
  - `source` (Acquisition Channel: `Website Inquiry`, `Doctor Referral`, `Walk-in` / Walk-in Reception, `Helpline`).
  - `notes` (clinical/counseling remarks).
- **Pipeline Status Lifecycle:** `New` → `Contacted` → `Consult Scheduled` → `Converted` (Registered) / `Dropped`.
- **Operations:** Create new enquiry modal (`POST /leads`), inline edit modal (`POST /leads/{id}/update`), and delete with confirmation (`POST /leads/{id}/delete`).

### 4.3 Couple Registration, Diagnostic Workup & Legal Consent (`?tab=couples`)
- **Dual-Partner Registration & Auto-MRN Generation (`POST /couples`):**
  - Automatically creates a female `Patient` record with unique MRN (`MRN-F-1001+`) and optional male `Patient` record with unique MRN (`MRN-M-1002+`)—if husband's first name is left blank, the couple is handled under **Donor Sperm Protocol**.
  - Generates unique `couple_code` (`CPL-7001+`), links `wife_id` and `husband_id`, and defaults `kyc_id_type` to `'Aadhaar / National ID'`.
  - Simultaneously creates the linked `InfertilityWorkup` record.
- **Pre-IVF Diagnostic Workup Parameters (Editable via `POST /couples/{id}/update`):**
  - **Female Ovarian Reserve & Pelvic Diagnostics:** Serum AMH (`ng/mL`), Antral Follicle Count (`AFC`), Day 2/3 FSH (`mIU/mL`), TSH (`uIU/mL`), Tubal Patency (`Both Patent`, etc.), Uterine Cavity notes.
  - **Male Andrology & Semen Analysis:** Semen Volume (`mL`), Sperm Count (`Million/mL`), Progressive Motility (`%`), Kruger Strict Morphology (`%`), Sperm DNA Fragmentation Index (`DFI %`).
  - **Clinical Assessment:** `clinical_diagnosis`, `doctor_recommendation`, `primary_doctor`, `counselor_name`, `marriage_years`, and couple `status` (`Active`, `In Treatment`, `Conceived`, `Delivered`, `Inactive`).
- **National ART Act Statutory Consent Lifecycle (`Form ART-04`):**
  - **Digital Form Preview Modal:** Dynamically merges `ClinicSetting` (Centre Name, `ART Reg. No.`, Medical Director) with Couple Demographics (MRN, Blood Group, Phone, Marriage Years, Physician) and 3 statutory clauses:
    - *Clause 1:* Informed Consent for IVF/ICSI & Ovum Pick-Up (OPU)
    - *Clause 2:* Cryopreservation & Liquid Nitrogen Bio-Storage Authorization (`-196°C`)
    - *Clause 3:* Statutory Rights & Genetic Testing Direction (prohibition of sex selection; PGT-A/M only for aneuploidy/monogenic disorders)
  - **Signature Blocks & Printing:** Signature lines for Female Partner, Male Partner (or Donor Sperm Consented), and Treating Reproductive Specialist, plus a `Print Legal Consent Form` (`window.print()`) button.
  - **Physical Scan Upload & Verification (`POST /couples/{id}/upload-consent`):** Accepts `pdf`, `jpg`, `jpeg`, `png`, `webp` up to `15360 KB` (15 MB). Automatically deletes any prior file, stores under `storage/app/private/consents/consent_{couple_code}_{timestamp}.{ext}`, sets `consent_signed_at = now()`, sets `consent_status = 'Verified'`, and activates a `[FILE]` badge in the couples table.
  - **Consent File Viewing & Removal:** Authenticated staff can view/download via `GET /couples/{id}/consent-file` (`response()->file()`) or remove via `POST /couples/{id}/remove-consent-file` (which deletes the file and resets `consent_status` to `Pending`).
  - **Manual Toggle:** Quick status toggle button between `Verified` and `Pending`.
- **Direct Workflow Action:** `+ Start Cycle` button on each couple row opens a couple-prepopulated cycle creation modal.

### 4.4 Controlled Ovarian Stimulation (COS) & Folliculometry (`?tab=cycles`)
- **Treatment Cycle Initiation (`POST /cycles`):**
  - Searchable couple selector (`filterSelectOptions()`) displaying couple code, partner names, phone, and existing cycle count.
  - Automatically computes `cycle_number` (`existingCount + 1`), flags `is_reattempt = true` if `existingCount > 0`, and links `previous_cycle_id` to the couple's latest prior cycle.
  - **Protocol Presets (`<datalist>`):** `Flexible GnRH Antagonist Protocol`, `Standard Antagonist Protocol`, `Long Agonist (Down-Regulation) Protocol`, `Microdose Agonist Flare + Growth Hormone Priming`, `Progestin-Primed Ovarian Stimulation (PPOS)`, `Mild Stimulation / Natural Cycle IVF`, `Frozen Embryo Transfer (HRT Protocol)`, `Modified Natural FET Protocol`.
  - **Cycle Types:** `Self-ICSI`, `Self-IVF`, `Donor Oocyte ICSI`, `Donor Sperm ICSI`, `Frozen Embryo Transfer (FET)`, `PGT-A Screening Cycle`.
  - **Trigger Planning:** Captures `trigger_drug` (e.g., `Ovitrelle 250mcg`, `Decapeptyl 0.2mg`, Dual Trigger) and `trigger_datetime`.
- **Cycle Status Lifecycle (`ivf_cycles.status` enum):**
  `Stimulation` → `OPU_Scheduled` → `OPU_Completed` → `Embryo_Culture` → `Transfer_Completed` → `Outcome_Positive` / `Outcome_Failed` / `Cancelled`.
- **Follicular Ultrasound Scans / Folliculometry (`POST /scans`, `POST /scans/{id}/update`, `POST /scans/{id}/delete`):**
  - **Smart Auto-Cycle Creation:** When recording a scan via `+ Record Ultrasound Scan`, the searchable dropdown includes both existing cycles (`CYC-{id}`) and registered couples with no cycles yet (`new_cpl_{id}`). Selecting an un-cycled couple automatically initiates Cycle #1 (`Flexible GnRH Antagonist Protocol`, `Self-ICSI`, `Stimulation`) before saving the scan.
  - **Scan Measurements:** `scan_date`, `cycle_day` (`1–25`), `right_ovary_follicles` (mm string list), `left_ovary_follicles` (mm string list), `endometrium_thickness_mm`, `endometrium_pattern` (`Trilaminar` / Grade A, `Homogenous` / Grade B, `Hyperechoic` / Grade C), `estradiol_e2_pg_ml`, `progesterone_p4_ng_ml`, `gonadotropin_dose_given`, and `notes`.
  - **Live Filtering:** Real-time client-side search (`filterTable`) on the Treatment Cycles table. Note: the Follicular Scans Log table displays the latest 20 scans (`latest()->take(20)`).

### 4.5 OPU Surgical Retrieval & Embryology Lab — ELIS (`?tab=laboratory`)
- **Oocyte Retrieval & Maturity Grading (`POST /lab`, `POST /lab/{id}/update`, `POST /lab/{id}/delete`):**
  - Tracks `opu_date`, `oocytes_retrieved` (total eggs), `mii_mature_count` (Metaphase II), `mi_count` (Metaphase I), and `gv_count` (Germinal Vesicle).
  - Automatically advances the linked cycle's status from `Stimulation` or `OPU_Scheduled` to `OPU_Completed` upon lab record creation.
- **Andrology & Insemination Techniques:**
  - `insemination_method` presets: `ICSI`, `Conventional IVF`, `ICSI with Zymot Microfluidic Sperm Sorting`, `ICSI + Calcium Ionophore Oocyte Activation`, `IMSI (High Magnification)`, `PICSI (Physiological ICSI)`.
  - Schema & edit form also support `semen_prep_method` (e.g., `Density Gradient Centrifugation`, `Standard Swim-up`, `Zymōt Microfluidic Chip`) and `post_wash_motile_count_million`.
- **Embryo Culture & Gardner Blastocyst Grading:**
  - Records `fertilized_2pn_count` (Day 1 fertilization check), `day3_cleaved_count`, `day5_blast_count`, free-text `blastocyst_grades` (e.g., `Day 5: 4AA (selected for Fresh ET), 4AB (vitrified), 4BB (vitrified)`), and `embryologist_name`.
- **Live Table Search:** Instant filtering on `#labTableBody`.

### 4.6 Embryo Transfers & Quantitative Beta-hCG Monitoring (`?tab=transfers`)
- **Transfer Documentation (`POST /transfers`, `POST /transfers/{id}/update`, `POST /transfers/{id}/delete`):**
  - `transfer_type`: `Fresh ET` (Day 5 Blastocyst) or `Frozen Embryo Transfer (FET)`.
  - `transfer_date`, `embryos_transferred_count` (`1–4`), `embryos_selected` (e.g., `1x Day 5 Blastocyst (4AA)`), `catheter_type` presets (`Cook Sydney Soft-Pass`, `Wallace Classic Standard`, `Guardia Access Echogenic`, `Kitazato ET Catheter`), `ease_of_transfer` (`Easy / Smooth`, `Moderate (Tenaculum used)`, `Difficult (Cervical dilatation / Stylet)`), `ultrasound_guided` (defaults to `true`), and `doctor_name`.
- **Automated Cycle & Outcome Synchronization:**
  - Saving a transfer sets the parent `IvfCycle` status to `Transfer_Completed` and creates/updates the linked `CycleOutcome` record.
  - Tracks `betahcg_day14`, `betahcg_day16` (mIU/mL), `result_status` (`Positive`, `Negative`, `Biochemical Pregnancy`, `Clinical Miscarriage`), `gestational_sacs`, and `fetal_heartbeat`.
  - **Automatic Outcome Status Transitions:**
    - If `result_status === 'Positive'`: sets `IvfCycle.status = 'Outcome_Positive'` and `CycleOutcome.is_failure = false`.
    - If `result_status === 'Negative'` or `'Clinical Miscarriage'`: sets `IvfCycle.status = 'Outcome_Failed'`, `CycleOutcome.is_failure = true`, and `CycleOutcome.failure_stage = 'Implantation Failure'`.
- **Dedicated Outcome Editor:** `Edit hCG` modal (`POST /outcomes/{id}/update`) allows updating Day 14/Day 16 Beta-hCG titers, clinical pregnancy status, and gestational sac count after initial transfer entry.

### 4.7 Cycle Failure Root Cause Analysis (RCA) & Smart Re-attempts (`?tab=failures`)
- **Failure Taxonomy (`POST /failures/rca`):**
  - Categorizes failed cycles (`Outcome_Failed`) into standardized failure stages: `Implantation Failure (Negative Beta-hCG)`, `Poor Oocyte Yield / Empty Follicle Syndrome`, `Total Fertilization Failure (TFF)`, `Day 3 Embryo Cleavage Arrest`, `Blastulation Arrest (0 Blastocysts)`, `Biochemical Pregnancy Loss`, and `Early Clinical Miscarriage (< 8 Weeks)`.
  - Stores detailed `root_cause_analysis` debriefing notes and `reattempt_strategy` recommendations; updates `IvfCycle.status` to `Outcome_Failed`.
- **RCA Edit & Delete:** `Edit RCA & Strategy` updates the `CycleOutcome` (`POST /outcomes/{id}/update`), while Delete (`POST /failures/{id}/delete`) clears the failure flag and RCA text fields without deleting the underlying outcome row.
- **Re-attempt Cycle Launcher (`POST /reattempt`):**
  - Links a new cycle to `couple_id` and `previous_cycle_id`, sets `is_reattempt = true`, increments `cycle_number` (`prev->cycle_number + 1`), sets `status = 'Stimulation'`, and supports optimized protocol selection:
    - `Microdose Agonist Flare Protocol + Growth Hormone`
    - `Progestin-Primed Ovarian Stimulation (PPOS)`
    - `Ultra-Long Agonist Protocol (for severe Endometriosis)`
    - `HRT Frozen Embryo Transfer with ERA Timing`
  - Supports re-attempt cycle types including `Self-ICSI (Re-attempt)`, `Self-ICSI with Zymot & Ca+ Activation`, `Donor Oocyte ICSI`, and `Frozen Embryo Transfer (FET)`.

### 4.8 Antenatal Care (ANC) & High-Risk Obstetric Tracking (`?tab=antenatal`)
- **Conception-to-Obstetrics Handover (`POST /anc`, `POST /anc/{id}/update`, `POST /anc/{id}/delete`):**
  - Links directly to the conception `IvfCycle` (`cycle_id`) and automatically derives `couple_id`.
  - Pre-calculates default EDD in the modal as `+266 days` (38 weeks post-fertilization) while allowing exact date adjustment.
  - Captures Obstetric History (`gravida` `>= 1`, `para` `>= 0` formatted as `G{x} P{y}`), `obstetrician_name`, and `pregnancy_status` (`Ongoing`, `Delivered`, `Complication`).
- **Risk Stratification & Trimester Screening:**
  - `risk_classification` presets: `High-Risk IVF Conception (Advanced Maternal Age)`, `Standard IVF Conception (Low Risk)`, `Twin Gestation (DCDA)`, `IVF Post-Recurrent Implantation Failure`, `Gestational Diabetes Mellitus (GDM)`, `Pregnancy-Induced Hypertension (PIH)`.
  - Tracks `nt_scan_result` (1st Trimester NT Scan) and `anomaly_scan_result` (2nd Trimester Anomaly Scan).
  - Live client-side search on `#ancTableBody`.

### 4.9 Labor Room Suite & Delivery Documentation (`?tab=deliveries`)
- **Delivery Logging (`POST /deliveries`, `POST /deliveries/{id}/update`, `POST /deliveries/{id}/delete`):**
  - Links to `antenatal_record_id` and automatically transitions the parent `AntenatalRecord.pregnancy_status` to `'Delivered'`.
  - Captures `delivery_datetime`, `mode_of_delivery` (`Elective LSCS (Cesarean)`, `Emergency LSCS`, `Normal Vaginal Delivery`, `Assisted Instrumental`), `indication_notes`, `maternal_complications`, and `delivering_surgeon`.
- **Automated Newborn Registration & Birth Immunization Cascade:**
  - When `baby_name` is supplied during delivery registration, `IvfController::storeDelivery()` automatically:
    1. Generates a unique `baby_code` (`BBY-{couple_digits}-{letter}`, e.g., `BBY-7001-A`).
    2. Creates a `BabyRecord` with `gender`, `birth_weight_grams` (validated `500–8000g`), `apgar_1min` (`0–10`), `apgar_5min` (`0–10`), `pediatrician_name`, and `discharge_notes`.
    3. Auto-generates and marks **3 Birth Dose `VaccinationSchedule` records** as `Administered` on the delivery date with auto-generated batch numbers:
       - `BCG (Tuberculosis)`
       - `OPV-0 (Oral Polio)`
       - `Hepatitis B (Birth Dose)`

### 4.10 Pediatrics & Multi-Dose Vaccination Scheduler (`?tab=pediatrics`)
- **Newborn Profile & Vitals Management (`POST /babies/{id}/update`):**
  - Displays each newborn card with `baby_code`, mother's name, birth weight, APGAR `1min/5min` scores, and attending pediatrician, with modal editing for newborn vitals.
- **Dual-Mode Multi-Dose Vaccination Scheduler (`POST /vaccines`):**
  1. **Milestone Package (Batch Schedule):** Select a newborn and an Indian/WHO immunization milestone stage to batch-schedule all bundled vaccines with one click (`Select All` / `Clear All` toggles):
     - `6 Weeks` (5 vaccines: Pentavalent 1, OPV-1, RV-1, PCV-1, IPV-1)
     - `10 Weeks` (4 vaccines: Pentavalent 2, OPV-2, RV-2, PCV-2)
     - `14 Weeks` (5 vaccines: Pentavalent 3, OPV-3, RV-3, PCV-3, IPV-2)
     - `6 Months` (2 vaccines: Influenza Flu-1, Typhoid Conjugate TCV)
     - `9 Months` (3 vaccines: MMR-1, Vitamin A 1st Dose, Japanese Encephalitis JE-1)
     - `12 Months` (2 vaccines: Hepatitis A Dose 1, JE-2)
     - `15 Months` (3 vaccines: MMR-2, Varicella Dose 1, PCV Booster)
     - `16-18 Months` (3 vaccines: DTP Booster-1, IPV Booster, Hib Booster)
  2. **Custom Multi-Row List:** Dynamic JavaScript row builder (`addCustomVacRow()` / `removeVacRow()`) allowing arbitrary multiple custom vaccine rows (`vaccine_name`, `milestone_stage`, `due_date`) in a single POST.
  3. **Single Vaccine Fallback:** Controller also supports single-vaccine payload fields.
- **Vaccine Administration & Adverse Reaction Surveillance (`POST /vaccines/{id}/status`):**
  - Detailed administration modal capturing: `administered_date`, `batch_number` (auto-generated fallback if omitted), `manufacturer` (presets: `Serum Institute of India`, `Bharat Biotech`, `GlaxoSmithKline (GSK)`, `Sanofi Pasteur`, `Pfizer`, `Biological E. Limited`), `vaccine_expiry_date`, `site_and_route` (Left/Right Anterolateral Thigh IM, Left/Right Deltoid IM, Oral Drops, Subcutaneous Right Upper Arm, Intradermal Left Arm), `administered_by`, `baby_weight_at_vac`, `temperature_f`, and `clinical_remarks` (adverse reaction surveillance & parental advice).
  - Supports **Reset** back to `Scheduled` (clears `administered_date` and `clinical_remarks`), full detail editing (`POST /vaccines/{id}/update`), and deletion (`POST /vaccines/{id}/delete`).

### 4.11 Cryobank & Bio-Repository Management (`?tab=cryobank`)
- **Liquid Nitrogen (`-196°C`) Grid Traceability (`POST /cryo`, `POST /cryo/{id}/update`, `POST /cryo/{id}/delete`):**
  - Hierarchical physical location model: **`Tank ID` → `Canister ID` → `Cane ID` → `Straw Color & Label Code`**.
  - **Specimen Types:** `Blastocyst Embryos`, `Cleavage Embryos`, `MII Oocytes`, `Semen Vials` *(plus `Testicular Biopsy (TESA / TESE)` option in UI modal—note database `enum` constraint; see Section 9)*.
  - **Inventory & Renewal Fields:** `couple_id` (required, searchable), optional `cycle_id` (`CYC-{id}`), `quantity` (straws/vials), `freeze_date`, `expiry_date` (defaults to `+1 year`), and `status` (`Stored`, `Thawed`, `Disposed`, `Transferred` in DB; edit modal includes `Quarantined`—see Section 9).
  - Live client-side search on `#cryoTableBody`.

### 4.12 Clinic Master Settings & User Access Control (`?tab=settings`)
- **Staff User Directory & CRUD (`POST /settings/users`, `POST /settings/users/{id}/update`, `POST /settings/users/{id}/delete`):**
  - Lists all staff users with name, email, role badge, status (`Active` / `Suspended`), created date, and `(YOU - CURRENT USER)` indicator.
  - Self-deletion guard prevents deleting the currently authenticated user (`Auth::id() == $id`).
  - Live search filter on `#usersTableBody`, password reset option on edit, and min-6-character password confirmation on creation.
- **Change Account Password (`POST /settings/password`):**
  - Verifies `current_password` via `Hash::check` before updating `new_password` (min 6 chars, confirmed).
- **Clinic Profile & Regulatory Parameters (`POST /settings/clinic`):**
  - Form fields for `clinic_name`, `art_reg_no`, `director_name`, `contact_phone`, `contact_email`, `incubator_temp` (`37.0°C (6% CO2, 5% O2)`), `ln2_alarm` (`Liquid Level < 15 cm`), and `clinic_address` backed by the `ClinicSetting::getMasterSettings()` singleton *(see Section 9 regarding an early return bug in `updateClinicSettings()`)*.

---

## 5. Dashboards, Analytics, Reports & Exports

- **Command Center Dashboard (`?tab=overview`):**
  - 7 live database KPI counters (`total_leads`, `active_couples`, `cycles_underway`, `reattempt_cycles`, `cryo_specimens`, `live_births`, `vaccines_due`).
  - 6 Clinical Performance & Quality Benchmark cards (CPR, 2PN Fertilization, Day 5 Blastulation, SET, Cryo Survival, Live Birth Rate—currently static values in the view).
  - 2 quick-action overview tables (Active Treatment Cycles & Upcoming Pediatric Vaccinations).
- **Printable Statutory Documents:**
  - **Form ART-04 Legal Informed Consent Document:** Accessed via `View →` in `?tab=couples`. Renders a clinic-branded statutory consent form populated with `ClinicSetting` details, couple MRNs, blood groups, phone numbers, and signature blocks, with a **Print Legal Consent Form** button invoking `window.print()`.
- **Signed Consent Document Download / Inline Viewing:**
  - `GET /couples/{id}/consent-file` streams the uploaded physical consent file (`PDF`, `JPG`, `PNG`, `WEBP`) directly to authenticated staff via `response()->file()`.
- **Reports & Exports Not Implemented:**
  - There are **no** server-side PDF generators (e.g., DomPDF), **no** Excel/CSV exports (e.g., PhpSpreadsheet/Laravel Excel), **no** Chart.js/ApexCharts visual charts, and **no** financial receipts or discharge summary PDF downloads.

---

## 6. Indian Business & Compliance Features

Verified directly in migrations, seeders, models, controllers, and Blade views:

| Feature Area | Implemented Behavior in Code |
| :--- | :--- |
| **National ART (Regulation) Act Consent Workflow** | Built-in **Form ART-04** statutory consent modal in `couples` tab displaying clinic `art_reg_no` (`ART-IND-2026-0894`), Medical Director profile, 3 statutory ART clauses (including explicit prohibition of sex selection and PGT-A/M direction), partner signature blocks, print view, and physical signed scan upload/verification (`consent_status`: `Pending` / `Signed` / `Verified`, `consent_file_path`, `consent_signed_at`). |
| **Indian KYC Identity Tagging** | `patients` table stores `kyc_id_type` and `kyc_id_number`. `IvfController::storeCouple()` defaults `kyc_id_type` to `'Aadhaar / National ID'`; seeder also uses `'Passport'` and `'Driver License'`. |
| **Indian Mobile Number Formatting (`+91`)** | Lead registration, couple registration/edit modals, and clinic settings default phone inputs to `+91 ` (e.g., `+91 98765 43210`, `+91 98200 00000`). |
| **Indian Pediatric Immunization Schedule & Manufacturers** | Auto-schedules Birth Doses (`BCG`, `OPV-0`, `Hepatitis B`) upon newborn delivery registration, and provides milestone preset bundles aligned with Indian UIP/IAP schedules (`6w`, `10w`, `14w`, `6m`, `9m`, `12m`, `15m`, `16-18m`, including `Pentavalent`, `TCV`, `JE`, `Vitamin A`) with Indian manufacturer presets (`Serum Institute of India`, `Bharat Biotech`, `Biological E. Limited`). |
| **Currency / GST / Billing / Local Payment Modes** | **Not implemented.** There is no INR `₹` billing, invoicing, GST/CGST/SGST/IGST, HSN/SAC, or UPI/NEFT/Cash/Cheque payment tracking in this codebase. |
| **SMS / WhatsApp / Email Integration** | **Not implemented.** No SMS, WhatsApp, or automated email notification hooks exist. |

---

## 7. Data Model & Core Entities

All 16 Eloquent models use `$guarded = []` and reside in `app/Models/`:

| Domain Group | Model (`Table`) | Key Fields & Relationships |
| :--- | :--- | :--- |
| **Administration & Access** | `User` (`users`) | `name`, `email`, `role`, `status` (`Active`/`Suspended`), `password`. Implements `canAccessTab(string $tab)`. |
| | `ClinicSetting` (`clinic_settings`) | Singleton (`id = 1`) via `getMasterSettings()`: `clinic_name`, `art_reg_no`, `director_name`, `incubator_temp`, `ln2_alarm`, `contact_phone`, `contact_email`, `clinic_address`. |
| **CRM & Patient Registry** | `Lead` (`leads`) | Standalone enquiry entity: `lead_code` (`LED-YYYY-XXX`), `wife_name`, `husband_name`, `phone`, `email`, `infertility_years`, `infertility_type`, `source`, `status`, `notes`. |
| | `Patient` (`patients`) | `mrn` (`MRN-F-*` / `MRN-M-*`), `first_name`, `last_name`, `gender`, `dob`, `phone`, `email`, `blood_group`, `kyc_id_type`, `kyc_id_number`. Accessor `full_name`. |
| | `Couple` (`couples`) | `couple_code` (`CPL-7001+`), `consent_status`, `consent_file_path`, `consent_signed_at`, `marriage_years`, `primary_doctor`, `counselor_name`, `status`. `belongsTo` `wife` & `husband` (`Patient`); `hasOne` `workup`; `hasMany` `cycles`, `antenatalRecords`, `cryoStorages`. |
| | `InfertilityWorkup` (`infertility_workups`) | `belongsTo` `Couple`. Stores `female_amh`, `female_afc`, `female_fsh`, `female_tsh`, `tubal_patency`, `uterine_cavity_notes`, `semen_volume_ml`, `sperm_count_million`, `sperm_motility_percent`, `sperm_morphology_percent`, `sperm_dfi_percent`, `clinical_diagnosis`, `doctor_recommendation`. |
| **IVF Cycle & Embryology** | `IvfCycle` (`ivf_cycles`) | `belongsTo` `Couple` & self-referential `previousCycle` (`previous_cycle_id`); `hasMany` `reattempts`, `scans`, `transfers`; `hasOne` `labRecord`, `outcome`. Tracks `cycle_number`, `cycle_type`, `protocol_name`, `is_reattempt`, `start_date`, `trigger_datetime`, `trigger_drug`, `status`. |
| | `FollicularScan` (`follicular_scans`) | `belongsTo` `IvfCycle`. Tracks `scan_date`, `cycle_day`, bilateral follicle strings, `endometrium_thickness_mm`, `endometrium_pattern`, `estradiol_e2_pg_ml`, `progesterone_p4_ng_ml`, `gonadotropin_dose_given`. |
| | `OpuAndLabRecord` (`opu_and_lab_records`) | `belongsTo` `IvfCycle`. Tracks `opu_date`, `oocytes_retrieved`, `mii_mature_count`, `mi_count`, `gv_count`, `insemination_method`, `semen_prep_method`, `post_wash_motile_count_million`, `fertilized_2pn_count`, `day3_cleaved_count`, `day5_blast_count`, `blastocyst_grades`, `embryologist_name`. |
| | `EmbryoTransfer` (`embryo_transfers`) | `belongsTo` `IvfCycle`. Tracks `transfer_type`, `transfer_date`, `embryos_transferred_count`, `embryos_selected`, `catheter_type`, `ease_of_transfer`, `ultrasound_guided`, `doctor_name`. |
| | `CycleOutcome` (`cycle_outcomes`) | `belongsTo` `IvfCycle`. Tracks `betahcg_day14`, `betahcg_day16`, `result_status`, `gestational_sacs`, `fetal_heartbeat`, `is_failure`, `failure_stage`, `root_cause_analysis`, `reattempt_strategy`. |
| **Maternity & Pediatrics** | `AntenatalRecord` (`antenatal_records`) | `belongsTo` `Couple` & `IvfCycle`; `hasOne` `delivery`. Tracks `edd`, `gravida`, `para`, `risk_classification`, `nt_scan_result`, `anomaly_scan_result`, `pregnancy_status`, `obstetrician_name`. |
| | `DeliveryRecord` (`delivery_records`) | `belongsTo` `AntenatalRecord`; `hasMany` `babies`. Tracks `delivery_datetime`, `mode_of_delivery`, `indication_notes`, `maternal_complications`, `delivering_surgeon`. |
| | `BabyRecord` (`baby_records`) | `belongsTo` `DeliveryRecord`; `hasMany` `vaccinations`. Tracks `baby_code`, `baby_name`, `gender`, `birth_weight_grams`, `apgar_1min`, `apgar_5min`, `pediatrician_name`, `discharge_notes`. |
| | `VaccinationSchedule` (`vaccination_schedules`) | `belongsTo` `BabyRecord`. Tracks `vaccine_name`, `milestone_stage`, `due_date`, `administered_date`, `status`, `batch_number`, `administered_by`, `site_and_route`, `manufacturer`, `vaccine_expiry_date`, `baby_weight_at_vac`, `temperature_f`, `clinical_remarks`. |
| **Bio-Repository** | `CryobankStorage` (`cryobank_storages`) | `belongsTo` `Couple` & `IvfCycle`. Tracks `specimen_type`, `tank_id`, `canister_id`, `cane_id`, `straw_color_code`, `quantity`, `freeze_date`, `expiry_date`, `status`. |

---

## 8. APIs, Automation & Integrations

- **REST API Endpoints:** None (`routes/api.php` is not present; `bootstrap/app.php` only configures JSON exception rendering if `api/*` is ever added, and exposes Laravel's `/up` health-check endpoint). All application routes in `routes/web.php` are session-authenticated Blade web routes returning redirects or views (plus `GET /couples/{id}/consent-file` returning a file response).
- **Webhooks & External Integrations:** None implemented (no payment gateways, WhatsApp/SMS APIs, LIS/EMR HL7/FHIR connectors, or external lab device hooks).
- **Artisan Console Commands & Scheduled Tasks:** Only Laravel's default `inspire` command in `routes/console.php`; no custom scheduled tasks or queued jobs (`app/Jobs/`, `app/Mail/`, `app/Notifications/` do not exist).
- **In-App Workflow Automation:**
  - Auto-initiation of Cycle #1 when recording a follicular scan for an un-cycled couple (`new_cpl_{id}`).
  - Auto-advancement of cycle status to `OPU_Completed` on lab entry, `Transfer_Completed` on ET entry, and `Outcome_Positive` / `Outcome_Failed` based on transfer outcome status.
  - Auto-update of `AntenatalRecord.pregnancy_status` to `Delivered`, auto-creation of `BabyRecord`, and auto-scheduling/administration of 3 birth vaccines (`BCG`, `OPV-0`, `Hepatitis B`) upon delivery registration.
  - Auto-verification of `Couple.consent_status` upon uploading a physical signed consent scan.
- **Multi-Branch / Multi-Tenant Support:** Single-clinic deployment (`ClinicSetting` uses singleton `id = 1`); no multi-branch or multi-tenant scoping exists.

---

## 9. Deployment & Hosting Readiness

### Compatibility & Environment Setup
- **Managed Hosting & Standard LAMP/LEMP Readiness:** Ready for Thrumble's managed hosting or any PHP `8.2+` environment with MySQL (`DB_DATABASE=ivf` in `.env.example`), MariaDB, or SQLite.
- **Pre-Built Frontend Assets:** Because `layout.blade.php` and `login.blade.php` use self-contained inline CSS and Vanilla JS (loading only `Plus Jakarta Sans` and `JetBrains Mono` from Google Fonts), the application works out-of-the-box with `composer install`, `.env` setup, `php artisan key:generate`, and `php artisan migrate --seed`—even without running a Node/Vite build server.
- **Comprehensive Clinical Demo Seeder (`DatabaseSeeder.php`):** Seeds 4 staff role accounts (`password`), 4 leads, and **3 complete clinical trajectories**:
  1. *Journey 1 (`CPL-7001`, Sophia & Liam Thorne):* Full end-to-end trajectory from enquiry → workup → stimulation scans → OPU/ICSI → Fresh ET → positive Beta-hCG → ANC → Elective LSCS delivery → newborn `Aria Thorne` (`BBY-7001-A`) → administered birth vaccines & scheduled 6w–9m immunizations + 4 vitrified spare blastocysts in cryobank.
  2. *Journey 2 (`CPL-7002`, Maya & Arjun Patel):* Failed Cycle #1 (`Blastulation Arrest & High Sperm DFI 38%`) → documented RCA → Cycle #2 re-attempt (`Microdose Agonist Flare + Growth Hormone Priming`, `Zymōt Microfluidic Chip`, `Calcium Ionophore Activation`) → 3 vitrified blastocysts stored in cryobank.
  3. *Journey 3 (`CPL-7003`, Clara & Thomas Bennett):* Active Day 6 stimulation cycle (`Antagonist Protocol Freeze-all OHSS Prevention`) with active follicular scans.
- **Storage Requirements:** Ensure `storage/app/private/consents` is writable by the web server for signed Form ART-04 uploads.

### Implementation Notes & Observed Gaps
The following discrepancies were observed directly in the source code and should be noted by technical buyers and deployment engineers:
1. **`updateClinicSettings()` Early Return Bug (`IvfController.php` lines 1067–1077):** `IvfController::updateClinicSettings()` contains an early `return redirect()...` on line 1069 before `$setting = ClinicSetting::getMasterSettings(); $setting->update(...)`. As a result, submitting the **Clinic Profile & Regulatory Parameters** form flashes a success message without saving changes to the `clinic_settings` table. Additionally, `index.blade.php` (lines 3359–3390) renders duplicate HTML `<input>` tags for `clinic_name`, `art_reg_no`, `director_name`, `incubator_temp`, and `ln2_alarm`.
2. **Hardcoded Dashboard Benchmarks (`index.blade.php` lines 57–86):** While the top 7 KPI cards on `?tab=overview` are live database queries, the 6 "Clinical Performance & Quality Benchmarks" values (`66.7%` CPR, `84.2%` 2PN Fertilization, `61.5%` Blastulation, `100.0%` SET, `100.0%` Cryo Survival, `100.0%` Live Birth Rate) are hardcoded HTML strings rather than dynamically computed aggregates.
3. **Hardcoded Failure RCA Side-by-Side Comparison Bullets (`index.blade.php` lines 1844–1877):** In `?tab=failures`, the header, protocol name, failure stage, RCA notes, and re-attempt strategy are dynamic, while the inner bullet metrics (e.g., "4 oocytes (Only 2 MII mature)", "8 oocytes, 7 MII, 3 Grade-1 Blastocysts") are static template text and the couple surname renders a hardcoded `"Patel"` suffix on line 1827.
4. **RBAC Enforcement Scope & CSRF Exemption:**
   - `User::canAccessTab()` guards `GET /?tab=...` and hides unauthorized sidebar tabs, but `POST` action routes in `routes/web.php` only apply `auth` middleware without per-route role/policy checks.
   - `User::$status` (`Active` / `Suspended`) is stored and editable in Settings, but `AuthController::login()` does not reject `Suspended` accounts at login.
   - `bootstrap/app.php` disables CSRF validation globally (`validateCsrfTokens(except: ['*'])`).
5. **Cryobank Enum vs. Form Option Mismatch:** `cryobank_storages.specimen_type` (`enum('Blastocyst Embryos', 'Cleavage Embryos', 'MII Oocytes', 'Semen Vials')`) does not include `'Testicular Biopsy (TESA / TESE)'` offered in `#newCryoModal`, and `cryobank_storages.status` (`enum('Stored', 'Thawed', 'Disposed', 'Transferred')`) does not include `'Quarantined'` offered in the Cryobank add/edit modals—selecting those values on MySQL strict mode would trigger a SQL enum error.
6. **Lead-to-Couple Conversion & Test Coverage:** There is no 1-click "Convert Lead to Couple" button/controller action in the Leads UI (despite `README.md` mentioning 1-click conversion; conversion is tracked by manually updating lead `status` to `Converted` and registering the couple separately). `tests/` contains only default Laravel `ExampleTest.php` stubs (`ExampleTest::test_the_application_returns_a_successful_response` expects HTTP 200 on `/`, whereas `/` redirects unauthenticated users to `/login`).
