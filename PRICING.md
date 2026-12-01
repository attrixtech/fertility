# thrumble.fertility — India Pricing & Plans (Thrumble)

> **Product:** `thrumble.fertility` (under the **Thrumble** banner) | **Segment:** Enterprise Clinical & Institutional  
> **Niche:** IVF Centre, Embryology Lab & ART Clinical OS | **Target Market:** India (Standalone IVF & Fertility Centres, ART Hospitals, Embryology Laboratories, and Obstetrics/Gynecology Reproductive Clinics)  
> **All-Inclusive Cloud:** **Free Managed Cloud Hosting in India (₹0 Server Bills)** included on every plan  
> **Pricing Currency & Tax:** All prices in **INR (`₹`)**, exclusive of **18% GST** (SAC `998314`, full GST Tax Invoice provided for 100% Input Tax Credit)

---

## 1. Pricing Plans Overview (Monthly & Annual)

**Annual Billing Advantage:** Choose **Annual Billing** to receive **2 Months Free (~16.7% savings; Annual = 10 × Monthly)** **PLUS 50% OFF the One-Time Setup Fee**.

| Plan | Ideal For | Monthly Price | Annual Price *(2 Months Free)* | Standard One-Time Setup Fee | Annual Setup Fee *(50% Off)* | Free Managed Hosting Tier |
| :--- | :--- | :---: | :---: | :---: | :---: | :--- |
| **Starter** | Single IVF Specialist / Boutique ART Clinic *(1 clinic, up to 5 staff users, up to 40 active cycles/mo)* | **₹1,199/mo** | **₹11,990/yr** *(~₹999/mo effective, save ₹2,398/yr)* | **₹2,999** | **₹1,500** | Indian region (Mumbai/Hyderabad), `yourbusiness.thrumble.in` subdomain, SSL, 5 GB SSD, 7-day daily encrypted DB backups |
| **Growth ⭐ MOST POPULAR** | Full IVF & Embryology Centre *(1–2 centres, up to 15 clinical/lab staff, unlimited cycles, LN2 Cryobank & ANC/Labor/Pediatrics)* | **₹2,099/mo** | **₹20,990/yr** *(~₹1,749/mo effective, save ₹4,198/yr)* | **₹5,999** | **₹3,000** | Indian region (Mumbai/Hyderabad), custom domain mapping + SSL, 25 GB SSD, 30-day daily encrypted DB backups, uptime monitoring |
| **Enterprise** | Multi-Doctor ART Hospital + Custom Billing & Integrations *(Unlimited clinicians & cycles, priority customization)* | **₹3,599/mo** | **₹35,990/yr** *(~₹2,999/mo effective, save ₹7,198/yr)* | **₹10,499** | **₹5,250** | High-priority Indian cloud node, custom domain + wildcard SSL, 100 GB SSD, 90-day daily encrypted DB backups + on-demand snapshots, priority SLA |

> **Total Year-1 Cash Outflow Comparison (Excl. 18% GST):**
> - **Starter Annual:** ₹11,990 + ₹1,500 setup = **₹13,490** (vs. ₹17,387 on monthly + standard setup — **saves ₹3,897**)
> - **Growth Annual:** ₹20,990 + ₹3,000 setup = **₹23,990** (vs. ₹31,187 on monthly + standard setup — **saves ₹7,197**)
> - **Enterprise Annual:** ₹35,990 + ₹5,250 setup = **₹41,240** (vs. ₹53,687 on monthly + standard setup — **saves ₹12,447**)

---

## 2. Free Managed Cloud Hosting Included (₹0 Server Bills)

Most legacy IVF EMRs require clinics to purchase separate AWS/VPS servers, pay for SSL certificates, hire IT vendors for database backups, and manage PHP/MySQL security patches—costing **₹1,500–₹5,000/month (₹18,000–₹60,000/year)** in hidden hosting and DevOps expenses.

With **thrumble.fertility**, **Thrumble fully manages your cloud infrastructure at ₹0 extra cost**:

| Hosting & Infrastructure Component | Starter | Growth ⭐ | Enterprise |
| :--- | :---: | :---: | :---: |
| **Indian Cloud Data Centre Region** | Mumbai / Hyderabad | Mumbai / Hyderabad | High-Priority Indian Cloud Node |
| **Domain & URL Mapping** | Free `yourbusiness.thrumble.in` subdomain | Free Custom Domain Mapping (e.g., `emr.yourclinic.in`) | Custom Domain + Wildcard SSL (`*.yourhospital.in`) |
| **Encryption in Transit (HTTPS / SSL)** | ✅ Managed SSL | ✅ Managed Custom SSL | ✅ Managed Wildcard SSL |
| **SSD Storage** *(for DB + Form ART-04 consent scans up to 15 MB/file)* | **5 GB SSD** | **25 GB SSD** | **100 GB SSD** |
| **Daily Encrypted Database Backups** | **7-day retention** | **30-day retention** | **90-day retention** + On-Demand Snapshots |
| **Updates, Patching & Uptime** | Zero-downtime security updates | Automated uptime monitoring & updates | Priority SLA & zero-downtime updates |
| **Typical Hosting/DevOps Cost Saved** | **~₹18,000/yr saved** | **~₹36,000/yr saved** | **~₹60,000/yr saved** |

*Data Residency Note:* All patient MRNs, clinical workups, embryology logs, and private signed Form ART-04 scans (`storage/app/private/consents/`) stay hosted in Indian cloud regions.

---

## 3. Detailed Feature Comparison Across Plans

Every feature below reflects the **actual implemented modules in the `thrumble.fertility` codebase** (12 clinical modules, 16 Eloquent models, 49 authenticated/auth web endpoints, 7 clinical RBAC roles, monochrome low-light UI). Where multi-centre deployment, billing/GST, or external integrations require custom engineering or add-ons, they are explicitly marked.

### A. Core Capacity, Deployment & Access Control

| Capability | Starter | Growth ⭐ | Enterprise |
| :--- | :---: | :---: | :---: |
| **Clinic / Centre Coverage** | 1 clinic | 1–2 centres *(via dedicated clinic instances)* | Multi-centre setup *(custom multi-branch scoping / dedicated instances)* |
| **Clinical & Lab Staff Users** | Up to **5 users** | Up to **15 staff** | **Unlimited clinicians & staff** |
| **Active IVF/ART Cycles Capacity** | Up to **40 active cycles/mo** | **Unlimited cycles** | **Unlimited cycles** |
| **7-Role Clinical RBAC Matrix** *(Medical Director/Super Admin, Sr. Reproductive Endocrinologist, Chief Embryologist, Consultant Obstetrician, Consultant Pediatrician, Sr. Clinical Nurse, Receptionist/CRM)* | ✅ *(5 users)* | ✅ *(15 users)* | ✅ *(Unlimited users + custom route/login hardening)* |
| **100% Monochrome Low-Light UI** *(`#fff`/`#000`, `Plus Jakarta Sans` + `JetBrains Mono` for dark embryology/USG suites)* | ✅ | ✅ | ✅ |
| **Clinic Master Settings** *(Centre Name, `ART Reg. No.`, Director, Incubator Temp `37.0°C`, LN2 Alarm thresholds)* | ✅ | ✅ | ✅ |

### B. ART Clinical, Consent & Embryology Modules (Modules 1–7)

| Module & Implemented Features | Starter | Growth ⭐ | Enterprise |
| :--- | :---: | :---: | :---: |
| **1. Overview & Clinical Command Center** *(7 live KPI counters: Leads, Couples, Active Stimulation, Re-attempts, Cryo Straws, Delivered Babies, Scheduled Vaccines + Active Cycle & Upcoming Vaccine tables)* | ✅ | ✅ | ✅ *(incl. live computed benchmark cards on request)* |
| **2. Enquiries & Patient Relationship CRM** *(Auto `LED-YYYY-XXX` codes, `+91` phone formatting, Primary/Secondary infertility tracking, source attribution, pipeline: New → Contacted → Consult Scheduled → Converted/Dropped)* | ✅ | ✅ | ✅ |
| **3. Couple Registration & Pre-IVF Workup** *(Auto `CPL-7001+` & dual `MRN-F-*` / `MRN-M-*`, Donor Sperm protocol support, Aadhaar/National ID KYC tagging, Female AMH/AFC/FSH/TSH/Tubal/Uterine + Male Semen/DFI workup)* | ✅ | ✅ | ✅ |
| **3b. National ART Act Form ART-04 Legal Consent** *(3 statutory clauses incl. sex-selection prohibition & `-196°C` cryo consent, clinic `ART Reg. No.` merge, browser print `window.print()`, signed scan upload PDF/JPG/PNG/WEBP up to 15 MB, private file viewer & `Verified` badge)* | ✅ | ✅ | ✅ |
| **4. Controlled Ovarian Stimulation (COS) & Folliculometry** *(8 protocol presets, 6 cycle types, trigger tracking, searchable couple selector, auto-initiation of Cycle #1 on first follicular scan, bilateral follicles, ET thickness/pattern, E2/P4, gonadotropin dosing)* | ✅ *(up to 40 active cycles/mo)* | ✅ *(Unlimited)* | ✅ *(Unlimited)* |
| **5. OPU Surgical Retrieval & Embryology Lab (ELIS)** *(Oocytes retrieved, MII/MI/GV maturity counts, ICSI/IMSI/PICSI/Zymot/Ca+ activation, semen prep & post-wash motility, Day 1 2PN, Day 3 cleavage, Day 5 blastocyst count & Gardner grading, auto status → `OPU_Completed`)* | ✅ | ✅ | ✅ |
| **6. Embryo Transfers & Beta-hCG Monitoring** *(Fresh ET / FET, catheter & transfer ease tracking, USG-guided flag, Day 14 & Day 16 Beta-hCG titers, gestational sacs, fetal heartbeat, auto cycle outcome transitions)* | ✅ | ✅ | ✅ |
| **7. Cycle Failure RCA & Smart Re-attempts** *(7 standardized failure stages, debriefing & strategy documentation, linked re-attempt cycle launcher with `previous_cycle_id` & `is_reattempt` tracking)* | ❌ | ✅ | ✅ |

### C. Cryobank, Maternity, Pediatrics & Enterprise Customizations (Modules 8–11)

| Module & Implemented Features | Starter | Growth ⭐ | Enterprise |
| :--- | :---: | :---: | :---: |
| **8. Cryobank & `-196°C` LN2 Bio-Repository** *(Hierarchical `Tank ID → Canister ID → Cane ID → Straw Color & Label`, specimen types, freeze/1-yr renewal expiry dates, Stored/Thawed/Disposed/Transferred status)* | ❌ | ✅ | ✅ |
| **9. High-Risk Antenatal Care (ANC)** *(Conception-cycle handover, auto `+266 day` EDD pre-calc, `G/P` obstetric history, 6 risk classifications, NT scan & Anomaly scan tracking)* | ❌ | ✅ | ✅ |
| **10. Labor Room Suite & Delivery Documentation** *(Elective/Emergency LSCS, NVD, Instrumental delivery logging; auto-updates ANC to `Delivered`; auto-generates `BBY-XXXX-A` Newborn record + auto-administers 3 birth vaccines: `BCG`, `OPV-0`, `Hepatitis B`)* | ❌ | ✅ | ✅ |
| **11. Pediatrics & Multi-Dose Vaccination Scheduler** *(Newborn vitals/APGAR cards, 8 Indian UIP/IAP milestone bundles from 6w to 16–18m incl. Pentavalent/TCV/JE/Vitamin A, dynamic custom multi-row builder, batch/expiry/site/route tracking, Indian manufacturers like Serum Institute & Bharat Biotech, adverse reaction surveillance)* | ❌ | ✅ | ✅ |
| **Priority Customizations** *(Custom INR/GST billing & receipt print layouts, Tally/Excel export, REST API / LIS hooks, live KPI aggregation & route-level RBAC hardening)* | ❌ | Add-on | ✅ *(Scoped in onboarding)* |

> **Transparency Note on Current Out-of-the-Box Scope:** The core `thrumble.fertility` application is a dedicated clinical, embryology, maternity, pediatric, and cryobank OS. Features **not** built into the base codebase—such as INR patient billing/GST tax invoices, server-side PDF/Excel exports, automated WhatsApp/SMS reminders, Razorpay/UPI collection links, and external REST APIs—are **never** misrepresented as standard toggles; they are provisioned either via **Enterprise priority customization** or as scoped **Section 5 Add-Ons**.

---

## 4. One-Time Setup & Onboarding Fee Breakdown

Your one-time setup fee gets your clinic from raw spreadsheets and paper registers to a compliant, staff-trained, live ART workstation—**with 50% OFF when billed annually**:

- **Starter:** ₹2,999 standard | **₹1,500 on Annual Plan**
- **Growth:** ₹5,999 standard | **₹3,000 on Annual Plan**
- **Enterprise:** ₹10,499 standard | **₹5,250 on Annual Plan**

### What the Setup Fee Covers for Your Fertility Centre:
1. **Dedicated Indian Cloud Provisioning & SSL Setup:** Server deployment in Mumbai/Hyderabad, subdomain or custom clinic domain DNS + HTTPS SSL configuration, and encrypted daily backup activation.
2. **Clinic Master & Statutory ART Configuration:** Setup of your Centre Name, **National ART Registration Number (`ART Reg. No.`)**, Medical Director details, lab incubator parameters (`37.0°C / 6% CO2 / 5% O2`), LN2 tank alarm thresholds, and **Form ART-04** statutory consent print header *(including pre-go-live verification of clinic settings persistence and environment checks)*.
3. **Master Data Import & Role Provisioning:** Bulk onboarding of active patient couples (`CPL-*`), historical cryobank straw/tank inventories (`Tank → Canister → Cane → Straw`), and up to 5 / 15 / unlimited user accounts mapped across the **7 clinical RBAC roles**.
4. **Role-Based Staff Training (English & Hindi):** Live remote training sessions tailored separately for Front-Desk/CRM, Reproductive Specialists, Chief Embryologists (ELIS & Cryobank), and Obstetric/Pediatric Nurses.
5. **Go-Live WhatsApp & Remote Engineering Support:** Dedicated onboarding window during your first live stimulation, OPU, and ET cycles to ensure zero disruption on the OT/lab floor.

---

## 5. Optional Add-Ons & Customizations

Extend your `thrumble.fertility` deployment only when your hospital needs it:

| Optional Add-On / Customization | Indicative Pricing (Excl. 18% GST) | Details & Relevance to IVF Centres |
| :--- | :---: | :--- |
| **Extra Clinic / Satellite Branch Instance** | **₹899/mo** *(₹8,990/yr)* per extra branch | Separate isolated branch instance for satellite consultation or satellite IUI/OPU hubs (with optional consolidated reporting setup on Enterprise). |
| **Extra Private SSD Storage Block** | **₹149/mo** *(or ₹1,490/yr)* per **25 GB** | Expand encrypted storage for high-volume scanned Form ART-04 consents, USG reports, and embryology records. |
| **WhatsApp Business Cloud API & DLT SMS Gateway Setup** | **₹1,499 one-time** + actual Meta/DLT carrier credits | Automated appointment confirmations, follicular scan reminders, trigger-shot timing alerts (`trigger_datetime`), and pediatric vaccine due-date reminders. |
| **Razorpay / PayU / UPI Live Payment Gateway + Patient GST Billing Module** | **₹4,499 one-time** *(₹1,199 gateway integration only; included in Enterprise priority customization scope)* | Custom INR (`₹`) cycle package invoicing (COS/OPU/ET/Cryo renewal), SAC/GST receipts, and UPI/Razorpay payment links. |
| **Custom Print Summaries & Tally / Excel Export Pack** | **₹2,999 one-time** | Server-side PDF discharge/embryology/delivery summaries, Excel (`XLSX`) cycle & cryo audit exports, and Tally-compatible financial export (if billing module enabled). |
| **Legacy EMR / Excel Data Migration** | **₹1,499–₹5,999 one-time** *(by volume)* | Cleansing and structured import of historical couples, cycles, OPU outcomes, and LN2 cryobank spreadsheets from ArtPro, MedITEX, Ideas, or Excel. |
| **Dedicated On-Site Clinical & Lab Training (India)** | **₹2,999/day** + travel & stay at actuals | In-person onboarding inside your embryology lab, OT, and reception anywhere in India. |

---

## 6. Indian Market Positioning & ROI Justification

### How `thrumble.fertility` Compares in India

| Comparison Parameter | Legacy IVF EMRs *(ArtPro, MedITEX, Ideas IVF EMR)* | Generic Clinic Software | **thrumble.fertility (Growth Plan)** |
| :--- | :---: | :---: | :---: |
| **Monthly Software Cost** | **₹15,000 – ₹45,000/mo** *(often + per-seat/module fees)* | ₹2,000 – ₹5,000/mo | **₹2,099/mo** *(₹1,749/mo on Annual)* |
| **Cloud Hosting & Backups** | Extra AWS/on-prem server + IT AMC (₹18k–₹60k/yr) | Basic shared hosting | **₹0 (Free Managed Indian Cloud + 30-day Backups)** |
| **IVF + ELIS + Cryo + Maternity + Vaccines** | Fragmented or expensive add-on modules | No embryology or cryobank | **12 integrated modules in one workstation** |
| **National ART Act Form ART-04** | Often manual Word templates | Not supported | **Built-in preview, print & 15 MB scan archive** |
| **Embryology Lab Ergonomics** | Cluttered legacy desktop/bright UI | Generic templates | **100% Monochrome Low-Light Lab UI** |

### Concrete ₹ ROI for an Indian IVF Centre
In India, a single IVF/ICSI cycle typically bills between **₹1,20,000 and ₹2,20,000**, and annual cryobank renewal fees average **₹10,000–₹25,000/couple/year**.

- **Scenario 1 — Cryobank & Re-Attempt Retention:** If structured `-196°C` LN2 expiry tracking (`expiry_date`) and Failure RCA + linked re-attempts prevent **just 1 missed cryobank renewal or retain 1 failed-cycle couple for a second cycle every quarter**, that recovers **₹20,000–₹1,50,000+**, paying for the entire **Growth Annual Plan (₹20,990/yr)** multiple times over.
- **Scenario 2 — Direct Software & Server Cost Savings:** Switching from a **₹20,000/mo** legacy IVF EMR + **₹3,000/mo** server/backup bill (**₹2,76,000/yr**) to **thrumble.fertility Growth Annual (₹20,990/yr + ₹0 hosting)** saves **₹2,55,010 in recurring annual operating cost**—an immediate **~92% OPEX reduction**.
- **Scenario 3 — Pediatric & Maternity Continuity:** Auto-registering newborns at delivery and scheduling 6-week to 18-month UIP/IAP vaccinations captures ongoing obstetric and pediatric follow-up revenue that standalone IVF spreadsheets lose after Beta-hCG positivity.

---

## 7. Billing Terms, GST & Frequently Asked Questions

### Billing, GST & Commercial Terms
- **GST & Input Tax Credit (ITC):** All fees are quoted in INR (`₹`) exclusive of **18% GST** (SAC **`998314`** — IT software & cloud hosting services). A compliant **GST Tax Invoice** is issued for every payment so registered clinics/hospitals can claim 100% ITC.
- **Accepted Payment Modes:** **UPI**, **NEFT / RTGS / IMPS**, **Credit / Debit Cards**, and **Account Payee Cheque / Demand Draft** (accepted for Annual & Enterprise contracts).
- **Upgrades & Downgrades:** Upgrade from Starter to Growth or Enterprise anytime on a pro-rata basis—your clinical database, Form ART-04 files, and cryobank records migrate seamlessly with zero downtime. Downgrades take effect at the next billing renewal cycle.
- **100% Data Ownership & Export Guarantee:** Your clinic retains complete ownership of all patient, couple, cycle, embryology, and uploaded Form ART-04 records. Upon exit or request, Thrumble provides a full encrypted SQL database dump and private consent archive with zero lock-in ransom.
- **Cancellation Policy:** Monthly plans can be cancelled before the next billing date with no penalty. Annual plans run for the 12-month committed term (including the 2 free months and 50% setup discount); unused months are non-refundable after onboarding completion.

### Frequently Asked Questions

**1. Is our patient data and Form ART-04 consent archive stored in India?**  
Yes. All Starter, Growth, and Enterprise deployments run on **Indian cloud regions (Mumbai / Hyderabad)** with HTTPS encryption and automated daily encrypted backups (7, 30, or 90 days depending on plan).

**2. Does `thrumble.fertility` generate Form ART-04 consents required under India's National ART Act?**  
Yes. Inside the Couples & Workup module, `thrumble.fertility` dynamically merges your clinic's `ART Reg. No.`, Medical Director details, and couple MRNs into the **Form ART-04** statutory consent preview (including IVF/ICSI, `-196°C` cryopreservation, and sex-selection prohibition clauses), supports browser printing, and stores uploaded physical signed scans (`PDF/JPG/PNG/WEBP` up to 15 MB) with a `Verified` audit badge.

**3. Does the base plan include INR patient billing, GST receipts, or WhatsApp reminders?**  
Not in the out-of-the-box clinical codebase. `thrumble.fertility` is focused purely on clinical, embryology, cryobank, maternity, and pediatric workflows so your subscription stays ₹1,199–₹3,599/mo instead of ₹25,000+/mo. If you need INR patient billing/GST receipts, Tally exports, or WhatsApp/DLT SMS alerts, you can add them cleanly via our **Section 5 Add-Ons** or scope them into **Enterprise** onboarding.

**4. Can we manage multiple doctors and restrict what embryologists or receptionists see?**  
Yes. The system ships with **7 pre-configured clinical roles** (Medical Director/Super Admin, Sr. Reproductive Endocrinologist, Chief Embryologist, Consultant Obstetrician, Consultant Pediatrician, Sr. Clinical Nurse, and Receptionist/CRM) that tailor navigation and module access by role. On Enterprise, we also include route-level policy hardening and custom role refinements if required by your hospital IT audit.

**5. Why does the Enterprise / Growth tier mention multi-centre setup if the base app is single-clinic?**  
Out of the box, the codebase operates on a single-clinic configuration (`ClinicSetting` singleton). For Growth clinics operating 2 centres, we provision clean isolated clinic setups (or add-on branch instances); for Enterprise hospital chains, our team configures multi-centre setup and custom integrations as part of your priority customization onboarding.
