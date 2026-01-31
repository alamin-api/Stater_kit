# AeroHire Complete Background Process Flow - Theoretical Overview

Based on your final SQL schema, here's a comprehensive theoretical workflow of how the entire system operates logically.

---

## **🔐 1. AUTHENTICATION & REGISTRATION SYSTEM**

### **A. Candidate Registration with OTP (Redis)**

**Purpose:** Secure user onboarding with email verification without database pollution

**Flow:**
```
User Fills Form → Validate Data → Generate 6-Digit OTP → Store in Redis (5min TTL) 
→ Send Email → User Enters OTP → Verify from Redis → Create User Record 
→ Create Candidate Profile → Create Notification Settings → Delete OTP from Redis → Login
```

**Why Redis for OTP?**
- Fast in-memory storage
- Auto-expiration (no cleanup needed)
- No database clutter
- High performance for temporary data

**Tables Involved:**
- `users` - Store user credentials
- `candidate_profiles` - Store candidate-specific data
- `notification_settings` - Store notification preferences

---

### **B. OAuth Login (Google/Apple)**

**Purpose:** Passwordless authentication with social providers

**Flow:**
```
User Clicks OAuth Button → Redirect to Provider → User Authorizes → Get Access Token 
→ Fetch User Profile → Check if Email Exists → If Yes: Login | If No: Create Account 
→ Store Provider Info → Auto-verify Email → Create Related Records → Login
```

**Tables Involved:**
- `users` (provider, provider_id fields)
- `candidate_profiles`
- `notification_settings`

---

### **C. Multi-Tenant Login (Recruiter/Admin)**

**Purpose:** Company team member authentication with tenant context

**Flow:**
```
User Enters Credentials → Validate Password → Check tenant_id → Load Tenant Data 
→ Load Roles from Spatie → Check Subscription Status → Set Tenant Context in Session 
→ Update last_active_at → Redirect to Dashboard
```

**Tables Involved:**
- `users` (tenant_id)
- `tenants`
- `subscriptions`
- `roles`, `model_has_roles`
- `team_members`

---

## **🏢 2. TENANT (COMPANY) MANAGEMENT**

### **Purpose:** Onboard new companies and configure their recruitment environment

**Flow:**
```
Admin Creates Tenant → Generate Unique Slug → Create Career Page Slug 
→ Create Default Pipeline → Create Pipeline Stages (Pre-Screening, Shortlisted, etc.) 
→ Create Free Trial Subscription → Create First Recruiter User → Assign Role 
→ Create Team Member Record → Send Welcome Email
```

**Tables Involved:**
- `tenants` - Company information
- `pipelines` - Default hiring pipeline
- `pipeline_stages` - Recruitment stages
- `subscriptions` - Free trial
- `users` - First recruiter
- `team_members` - Link user to tenant
- `roles`, `model_has_roles` - Permissions

**Automatic Setup:**
- Career page URL: `{slug}.aeroselect.de`
- Default stages: Pre-Screening (fixed) → Shortlisted → Phone Call → Assessment Day → Hired (fixed)
- Trial period: 14 days

---

## **📊 3. SUBSCRIPTION & BILLING SYSTEM**

### **Purpose:** Monetize platform and control feature access

### **A. Plan Structure**

**Tables Involved:**
- `plans` - Subscription tiers (Free, Essential, Business, Enterprise)
- `plan_addons` - Extra features (additional seats, job slots)
- `subscriptions` - Active subscriptions

**Features Stored in JSON:**
```json
{
  "job_slots": 10,
  "recruiter_seats": 3,
  "office_slots": 3,
  "ai_enabled": true,
  "custom_domain": false,
  "priority_support": false
}
```

### **B. Upgrade Flow**

```
Recruiter Clicks Upgrade → Select Plan → Redirect to Stripe Checkout 
→ Payment Processing → Stripe Webhook Received → Update Subscription Record 
→ Update Tenant Limits in Metadata → Send Confirmation Email → Enable New Features
```

**Tables Involved:**
- `subscriptions`
- `webhooks` - Track Stripe events
- `tenants` (metadata field for limits)

### **C. Subscription Checks**

**Before Creating Job:**
```
Query Current Subscription → Check jobs.features.job_slots → Count Tenant's Active Jobs 
→ If Limit Reached: Show Upgrade Modal | Else: Allow Job Creation
```

---

## **💼 4. JOB POSTING & MANAGEMENT**

### **Purpose:** Recruiters post jobs and manage applications

### **A. Create Job Flow**

```
Recruiter Fills Form → Check Subscription Limits → Generate 6-Char Code (HBG5GF) 
→ Generate SEO Slug → Save as Draft → Upload Media (Logo/Banner) → Add Skills as Tags 
→ Set Taxonomy (Category/Sub-category) → Publish → Notify Team Members → Log Activity
```

**Tables Involved:**
- `job` - Job details
- `media` - Job logo/banner (polymorphic)
- `tags`, `taggables` - Job skills (polymorphic)
- `taxonomies` - Categories, contract types, experience levels
- `addresses` - Job location (polymorphic)
- `activity_logs` - Track changes

**Unique Code Generation:**
```
Generate random 6-char alphanumeric → Check uniqueness in jobs table → Retry if exists
```

### **B. External Job Import (Scraping)**

**Purpose:** Aggregate aviation jobs from external sources

```
Cron Job Runs Daily → Scrape External Job Boards → Parse Job Data 
→ Detect Duplicates → Send to AI for Rewriting → Store with source='scraping' 
→ Set status='pending_approval' → Admin Reviews → Approve/Reject → Publish
```

**Tables Involved:**
- `job` (tenant_id=NULL for external jobs)
- `webhooks` - Track import events

---

## **📝 5. APPLICATION SYSTEM (CANDIDATE APPLIES)**

### **Purpose:** Candidates apply to jobs with structured data collection

### **A. Multi-Step Application Flow**

```
Step 1: Upload CV → media table (collection_name='cv')
Step 2: Personal Info → Update candidate_profiles
Step 3: Education → Store in applications.education JSON
Step 4: Employment → Store in applications.employment JSON
Step 5: Languages → Store in applications.languages JSON
Step 6: Skills → Store in applications.skills JSON + tags/taggables
Step 7: Additional Documents → media table (collection_name='documents')
Step 8: Answer Job Questions → Store in applications.questionnaire_data JSON
Step 9: Submit → Generate 6-Char Code → Set pipeline_stage_id = First Stage 
→ AI Analysis (if enabled) → Send Confirmation Email → Notify Recruiters
```

**Tables Involved:**
- `applications` - Main application record
- `candidate_profiles` - Candidate background
- `media` - CV and documents (polymorphic)
- `tags`, `taggables` - Skills
- `pipeline_stages` - Initial stage (Pre-Screening)
- `notifications` - Notify recruiters
- `activity_logs` - Track submission

**AI Analysis (if tenant.is_ai_enabled=true):**
```
Extract CV Text → Send to AI API → Compare with Job Requirements 
→ Calculate Match Score (0-100) → Generate Summary → Store in applications.aero_ai_analysis JSON
```

---

## **👥 6. RECRUITER APPLICATION MANAGEMENT**

### **Purpose:** Recruiters review and move candidates through hiring pipeline

### **A. View Applications (Kanban Board)**

```
Load Job → Query Applications by pipeline_stage_id → Group by Stage 
→ Display Kanban Columns → Load Candidate Profiles → Show AI Scores 
→ Enable Drag-and-Drop
```

**Tables Involved:**
- `applications`
- `pipeline_stages`
- `candidate_profiles`
- `media` - CV preview

### **B. Move Candidate Between Stages**

```
Recruiter Drags Card → AJAX Request → Update applications.pipeline_stage_id 
→ Log Activity (from_stage, to_stage) → Check Automation Rules → Send Auto-Email (if configured) 
→ Notify Candidate → Broadcast WebSocket Event → Update UI
```

**Tables Involved:**
- `applications` (pipeline_stage_id updated)
- `activity_logs` - Track movement
- `messages` - If auto-email sent
- `notifications` - Notify candidate
- `pipeline_stages` (automation_rules JSON)

**Automation Rules Example:**
```json
{
  "send_email_on_enter": true,
  "email_template_id": 5,
  "notify_candidate": true
}
```

### **C. Reject/Restore Candidate**

```
Reject: Update status='rejected', rejected_at=NOW(), rejection_reason → Send Rejection Email
Restore: Update status='active', rejected_at=NULL → Send Notification
```

---

## **🎯 7. TALENT POOL SYSTEM**

### **Purpose:** Save promising candidates for future opportunities

### **A. Add to Talent Pool**

```
Recruiter Clicks "Add to Talent Pool" → Check if Already Exists → Create talent_pools Record 
→ Link source_application_id → Set Rating (optional) → Add Notes → Log Activity
```

**Tables Involved:**
- `talent_pools`
- `application_assignments` - Link applications to talent pool

### **B. Assign Talent Pool Candidate to Job**

```
Select Candidates → Click "Assign to Job" → Show Active Jobs Modal → Select Job 
→ Create New Application → Set source='talent_pool' → Link via application_assignments 
→ Notify Candidate → Update Notes
```

---

## **📅 8. INTERVIEW SCHEDULING**

### **Purpose:** Schedule and manage interviews with candidates

**Flow:**
```
Recruiter Opens Application → Click "Schedule Interview" → Fill Form (Title, Type, Date, Time) 
→ If Online: Add Meeting Link | If Onsite: Select Office Location → Add Attendees (JSON) 
→ Upload Interview Materials (media table) → Create appointments Record 
→ Send Invitation Email with .ics File → Candidate Accepts → Update invitation_status 
→ Send Reminders (24h, 1h before)
```

**Tables Involved:**
- `appointments`
- `addresses` - Office location (polymorphic)
- `media` - Interview materials (polymorphic)
- `notifications` - Reminders

**Attendees JSON Structure:**
```json
[
  {"user_id": 5, "role": "interviewer"},
  {"user_id": 6, "role": "observer"}
]
```

---

## **📋 9. SCORE CARD EVALUATION**

### **Purpose:** Standardized candidate assessment

### **A. Create Score Card Template**

```
Recruiter Goes to Settings → Create Template → Add Questions (JSON) 
→ Add Evaluation Criteria (JSON) → Set Weights → Save
```

**score_card_templates.questions JSON:**
```json
[
  {"id": 1, "text": "Explain your aviation experience", "answer": ""},
  {"id": 2, "text": "How do you handle pressure?", "answer": ""}
]
```

**score_card_templates.evaluation JSON:**
```json
[
  {"name": "First Impression", "weight": 1.0},
  {"name": "Communication", "weight": 1.5},
  {"name": "Technical Skills", "weight": 2.0}
]
```

### **B. Evaluate Candidate**

```
Open Application → Score Card Tab → Select Template → Fill Answers → Rate Criteria (1-5 stars) 
→ Calculate Weighted Average → Select Recommendation (Recommend Next / No Recommend) 
→ Write Summary → Save → Log Activity
```

**Tables Involved:**
- `score_cards`
- `score_card_templates`
- `activity_logs`

---

## **💬 10. COMMUNICATION SYSTEM**

### **Purpose:** Recruiter-candidate messaging integrated with email

### **A. Send Email to Candidate**

```
Compose Email → Select Template (optional) → Replace Variables ({{candidate_name}}) 
→ Schedule Send (optional) → Create messages Record → If Immediate: Queue Email Job 
→ Send via Mail Service → Store external_message_id → Mark as sent
```

**Tables Involved:**
- `messages`
- `email_templates`
- `media` - Email attachments (polymorphic)

**Template Variables:**
- `{{candidate_name}}`
- `{{job_title}}`
- `{{company_name}}`
- `{{interview_date}}`

### **B. Threading & Replies**

```
Candidate Replies → Create New Message → Set parent_message_id → Link to Original 
→ Notify Recruiter → Display in Thread View
```

---

## **🎨 11. CAREER PAGE GENERATION**

### **Purpose:** Auto-generate branded job listing pages per company

**Flow:**
```
Tenant Created → Generate career_page_slug → Setup Subdomain Routing ({slug}.aeroselect.de) 
→ Load Company Data (tenants table) → Load Social Links (polymorphic) → Load Media Gallery (polymorphic) 
→ Load Benefits (tags with type='benefit') → Load Active Jobs → Apply Theme Colors → Render Page
```

**Tables Involved:**
- `tenants` (career_page_slug, theme colors, about, mission)
- `social_links` - Company social media (polymorphic)
- `media` - Banner, gallery images/videos (polymorphic)
- `tags`, `taggables` - Benefits (polymorphic)
- `job` - Active jobs (WHERE tenant_id=X AND status='published')

**Custom Domain (Premium):**
```
Tenant Adds CNAME Record → System Verifies DNS → Generate SSL Certificate 
→ Update career_page_custom_domain → Route Custom Domain → Page Accessible at Both URLs
```

---

## **📊 12. ANALYTICS & METRICS**

### **Purpose:** Track performance and generate insights

### **A. Job View Tracking**

```
User Visits Job Page → Check if Viewed in Last 24h → If No: Create metrics Record 
→ Increment job.views_count → Store Dimensions (source, device, location)
```

**Tables Involved:**
- `metrics`
- `job` (views_count, applications_count)

**Dimensions JSON:**
```json
{
  "source": "google",
  "device": "mobile",
  "location": "Munich, Germany",
  "referrer": "linkedin.com"
}
```

### **B. Dashboard Analytics**

```
Calculate KPIs → Query Aggregated Data → Generate Charts → Cache Results (1 hour) 
→ Display on Dashboard
```

**Metrics Calculated:**
- Total applications
- Active process count
- Scheduled interviews
- Hired candidates
- Application-to-interview rate
- Interview-to-offer rate
- Average time to hire
- Conversion rate per stage

---

## **🔔 13. NOTIFICATION SYSTEM**

### **Purpose:** Keep users informed of important events

### **A. Types of Notifications**

**For Candidates:**
- Application submitted confirmation
- Application status changed
- Interview scheduled
- New message from recruiter
- New job recommendations (AI)

**For Recruiters:**
- New application received
- Candidate moved in pipeline
- Interview accepted/declined
- New message from candidate
- Subscription expiring

### **B. Notification Flow**

```
Event Occurs → Check notification_settings → If Enabled → Create notifications Record 
→ Broadcast WebSocket Event → Show Toast Notification → Send Email (if configured) 
→ Store in Database → Mark as Unread
```

**Tables Involved:**
- `notifications`
- `notification_settings`

**Old notifications table structure:**
```json
{
  "type": "application_status",
  "title": "Application Update",
  "body": "Your application moved to Shortlisted",
  "meta": {"application_id": 50, "job_id": 10}
}
```

---

## **🔍 14. POLYMORPHIC RELATIONSHIPS**

### **Purpose:** Reusable structures to avoid table explosion

### **A. Addresses (Polymorphic)**

**Used For:**
- Tenants (headquarters, billing address)
- Offices (multiple locations)
- Users (candidate home address)
- Jobs (job location)

**Example:**
```
Address for Tenant:
- addressable_type = "App\Models\Tenant"
- addressable_id = 1
- address_type = "headquarters"

Address for Office:
- addressable_type = "App\Models\Tenant"
- addressable_id = 1
- address_type = "office"
- label = "Munich Branch"
```

### **B. Media (Polymorphic)**

**Used For:**
- Tenants (logo, banner, career page images)
- Jobs (job logo, banner)
- Users (avatar)
- Applications (CV, certificates)
- Appointments (interview materials)

**Collection Names:**
- `logo`
- `banner`
- `cv`
- `documents`
- `gallery`

**Example:**
```
CV Upload:
- mediable_type = "App\Models\Application"
- mediable_id = 50
- collection_name = "cv"
- file_path = "/storage/applications/50/cv.pdf"
```

### **C. Tags/Taggables (Polymorphic)**

**Used For:**
- Jobs (required skills)
- Candidates (possessed skills)
- Tenants (company benefits)

**Tag Types:**
- `skill`
- `category`

**Example:**
```
Job Requires Python:
- tag_id = 1 (Python)
- taggable_type = "App\Models\Job"
- taggable_id = 10

Candidate Knows Python:
- tag_id = 1 (Python)
- taggable_type = "App\Models\CandidateProfile"
- taggable_id = 100
```

### **D. Activity Logs (Polymorphic)**

**Tracks All Important Actions:**

**Example:**
```
Application Moved:
- subject_type = "App\Models\Application"
- subject_id = 50
- causer_type = "App\Models\User"
- causer_id = 5 (recruiter)
- event = "moved"
- properties = {"from_stage": "Pre-Screening", "to_stage": "Shortlisted"}
```

---

## **🏷️ 15. TAXONOMY SYSTEM**

### **Purpose:** Hierarchical categorization for jobs

**Tables Involved:**
- `taxonomies` (self-referencing with parent_id)

**Taxonomy Types:**
- `job_category` - Flight Operations, Cabin Crew, Ground Operations
- `job_function` - Pilots, Co-Pilots, Flight Attendants
- `contract_type` - Permanent, Temporary, Intern, Freelance
- `experience_level` - Entry, Mid, Senior, Executive

**Example Hierarchy:**
```
Flight Operations (parent_id=NULL)
├── Pilots (parent_id=1)
├── Co-Pilots (parent_id=1)
└── Flight Engineers (parent_id=1)
```

**Usage in Jobs:**
```
Job Record:
- category_id = 1 (Flight Operations)
- sub_category_id = 2 (Pilots)
- contract_type_id = 5 (Permanent)
- experience_level_id = 8 (Senior)
```

---

## **🤖 16. AI INTEGRATION (AeroAI)**

### **Purpose:** Enhance recruitment with AI-powered features

### **A. CV Analysis**

```
Candidate Uploads CV → Check tenant.is_ai_enabled → Queue AI Job → Extract Text from PDF 
→ Send to AI API → Parse Structured Data → Store in candidate_profiles JSON fields 
→ Calculate Profile Completion → Update aero_ai_summary
```

**Parsed Data Structure:**
```json
{
  "education": [...],
  "employment": [...],
  "skills": [...],
  "summary": "Experienced pilot with 5000+ flight hours"
}
```

### **B. Job-Candidate Matching**

```
Application Submitted → Extract Job Requirements → Extract Candidate Qualifications 
→ Send Both to AI → AI Calculates Match Score → Generate Summary → Store in applications.aero_ai_analysis
```

**AI Analysis JSON:**
```json
{
  "match_score": 85,
  "status": "good",
  "summary": "Strong candidate with relevant experience",
  "strengths": ["Leadership", "Communication", "10+ years experience"],
  "concerns": ["Limited international experience"],
  "recommendation": "Proceed to interview"
}
```

### **C. External Job Rewriting**

```
External Job Scraped → Send to AI → AI Rewrites in TalentHub Tone → Store Rewritten Content 
→ Keep Original in metadata.original_description → Admin Reviews → Approve → Publish
```

---

## **⚙️ 17. BACKGROUND JOBS & QUEUES**

### **Purpose:** Asynchronous task processing

**Jobs Table** (Laravel Queue):
- SendEmailJob
- ProcessCVJob
- AnalyzeApplicationJob
- GenerateReportJob
- SendScheduledMessageJob
- ExportUserDataJob

**Scheduled Tasks (Cron):**
```
Daily 2 AM: Scrape external jobs
Daily 9 AM: Check subscription expirations
Weekly: Send CV update reminders
Hourly: Send interview reminders
Daily: Aggregate metrics
```

---

## **🔒 18. SECURITY & DATA ISOLATION**

### **A. Multi-Tenant Isolation**

**Global Scope Applied:**
```
All queries automatically filtered by tenant_id for tenant-scoped models
Exception: Admin can bypass with ->withoutGlobalScope()
```

### **B. Role-Based Access Control (Spatie)**

**Tables Involved:**
- `roles`
- `permissions`
- `model_has_roles`
- `model_has_permissions`
- `role_has_permissions`

**Role Examples:**
- `super_admin` - Full platform access
- `recruiter` - Manage jobs, applications for own tenant
- `hiring_manager` - View applications only
- `candidate` - Apply to jobs, manage own profile

---

## **📈 19. KEY SYSTEM FLOWS**

### **A. Complete Application Journey:**
```
Job Posted → Candidate Applies → AI Analyzes → Enters Pre-Screening Stage 
→ Recruiter Reviews → Moves to Shortlisted → Schedules Interview → Evaluates with Scorecard 
→ Moves to Hired → Sends Offer → Application Complete
```

### **B. Subscription Lifecycle:**
```
Company Registers → Free Trial (14 days) → Uses Platform → Trial Expiring Warning (7, 3, 1 days) 
→ Upgrades to Paid Plan → Stripe Processes Payment → Webhook Received → Subscription Activated 
→ Monthly Billing → Auto-renew or Cancel
```

### **C. Talent Pool to Hire:**
```
Candidate Applies to Job A → Rejected (but impressive) → Added to Talent Pool → New Job B Posted 
→ Recruiter Searches Talent Pool → Assigns to Job B → Application Created Automatically 
→ Candidate Notified → Process Continues
```

---

## **🎯 20. SYSTEM PURPOSES SUMMARY**

| Component | Purpose |
|-----------|---------|
| **Multi-Tenancy** | Isolate data per company, white-label experience |
| **Polymorphic Tables** | Reuse structures, reduce duplication |
| **JSON Fields** | Flexible data storage, avoid rigid schemas |
| **Activity Logs** | Complete audit trail, compliance |
| **Queue System** | Background processing, scalability |
| **Redis for OTP** | Fast, auto-expiring temporary data |
| **AI Integration** | Enhance matching, automate analysis |
| **Subscriptions** | Monetization, feature gating |
| **Real-time Updates** | Live collaboration, better UX |
| **Career Pages** | White-label branding, employer branding |
| **Analytics** | Data-driven decisions, performance tracking |

---
