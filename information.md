# IFC 2026 Website - Technical Analysis & Documentation

This document provides a detailed technical overview of the **International Founders Conference 2026 (IFC 2026)** website, based on a comprehensive analysis of its source code and architecture.

---

## 1. Project Overview
The website is a custom-built event management portal designed to handle the full lifecycle of a conference: from initial landing page marketing to participant registration, hotel booking coordination, and on-site attendance verification.

---

## 2. Technology Stack
*   **Core Backend:** PHP 7.x/8.x (utilizing `mysqli`).
*   **Database:** MySQL (Relational data storage).
*   **Frontend Framework:** Bootstrap (for responsive design).
*   **Libraries:** 
    *   **jQuery:** Handles DOM manipulation and AJAX requests.
    *   **Select2:** Enhances search functionality within dropdowns (e.g., country selection).
    *   **Font Awesome:** Iconography.
    *   **jQuery.qrcode:** Client-side QR code generation.
*   **Web Server Configuration:** Apache (via `.htaccess` for clean URLs).

---

## 3. Directory Structure
```text
/old_webiste
├── assets/                 # Frontend assets (CSS, JS, Images, Icons)
│   ├── css/                # Custom and library styles
│   ├── js/                 # Application logic (custom.js, country.js)
│   └── images/             # Static images, logos, and hotel photos
├── downloads/              # Directory for storing generated files (e.g., QR codes)
├── dbconfig.php            # Central database connection and helper functions
├── header.php / footer.php # Reusable layout components
├── index.php               # Landing page with event info and hotel listings
├── registration.php        # User registration form
├── process.php             # Backend processor for registration data
├── registered.php          # Post-registration landing page (displays QR code)
├── verification.php        # Manual participant search for staff
├── search.php              # AJAX search logic for verification
├── status.php              # Real-time attendance verification and check-in
├── backend.php             # Administrative analytics dashboard
├── data_download.php       # Logic for exporting participant data to CSV
├── verify.php              # PIN validation for administrative access
└── .htaccess               # URL rewriting and routing rules
```

---

## 4. Key Functional Modules

### A. Landing Page (`index.php`)
*   **Hero Section:** Highlights the mission and dates of IFC 2026.
*   **Dynamic Hotel Bookings:** Fetches hotel information from the `hotel_bookings` table. Staff can update hotel options directly in the database, and they appear on the homepage automatically.
*   **Speaker Profiles:** Showcases international and local speakers with bio sections.

### B. Registration System (`registration.php`, `process.php`)
*   **Validation:** Multi-layer validation (HTML5 attributes + custom jQuery validation in `custom.js`).
*   **Country/State Logic:** Uses a massive mapping in `country.js` to provide a localized experience for international attendees.
*   **Data Injection:** `process.php` handles:
    *   Input sanitization using `mysqli_real_escape_string`.
    *   Unique constraint checks (prevents duplicate phone numbers or emails).
    *   Unique `participant_id` generation using a shuffled alphanumeric string.

### C. Attendance Verification System

#### Manual Verification (`verification.php`)
*   Provides a search interface for staff.
*   Uses a "live search" pattern where typing sends an AJAX request to `search.php`.
*   Staff can verify people by name, email, or phone.

#### QR Code Scan-to-Verify (`status.php`)
This is the core efficiency feature for on-site management:
1.  **Generation:** After registration, `registered.php` uses the `jQuery.qrcode` library to encode a link: `https://.../status/[PARTICIPANT_ID]`.
2.  **Scanning:** Staff scan the visitor’s phone/printout with a standard camera.
3.  **Automatic Logging:** The link opens `status.php`, which identifies the user, checks if they’ve been verified today, and automatically inserts a record into the `attendance` table if it's their first scan of the day.

### D. Admin Dashboard (`backend.php`)
A real-time analytics hub that requires a session (`$_SESSION['success']`) to view.
*   **Metrics:** Displays total registrations, registrations per country, and attendance status.
*   **Live Updates:** Auto-reloads every 20 seconds to give organizers a real-time "pulse" of the event registrations.
*   **Data Portability:** Allows downloading the entire participant list as a `.csv` file.

---

## 5. Technical Insights

### Database Tables (Inferred)
1.  `submission_values`: Stores registration details (name, email, unique ID, QR image name, etc.).
2.  `hotel_bookings`: Stores hotel names, images, addresses, and tracking links.
3.  `attendance`: Logs participant IDs and timestamps for each daily check-in.

### URL Routing (`.htaccess`)
The site uses clean, professional URLs:
*   `/registration` $\rightarrow$ `registration.php`
*   `/status/ABC123` $\rightarrow$ `status.php?code=ABC123`

### Security
*   **Access Control:** Administrative pages (`backend.php`, `status.php`) are protected by a PIN verification system.
*   **Session Management:** Uses PHP `session_start()` to track authenticated staff.
*   **SQL Protection:** Uses basic escaping to prevent common injection attacks.

---

## 6. Check-in User Flow
1.  **Guest** presents QR code.
2.  **Staff** scans QR code.
3.  **Browser** opens `status.php`.
4.  **System** validates user $\rightarrow$ logs attendance $\rightarrow$ displays **"Success"** (Green Check) or **"Already Verified"** (Warning).

---

## 7. How It Works (System Workflow)
This section explains the end-to-end journey from a user registering to being verified at the event for IFC 2026.

### Phase 1: Registration
*   **Action:** The visitor fills out the form on `registration.php`.
*   **Process:** `process.php` validates inputs, generates a unique 6-digit `participant_id`, and saves the record to the `submission_values` table.

### Phase 2: QR Pass Issued
*   **Action:** Success redirects the user to `registered.php`.
*   **Process:** The browser generates a QR code containing an encoded check-in link for IFC 2026: `https://.../status/ID`. The user carries this code as their event "Entry Pass."

### Phase 3: The Scan-to-Verify
*   **Action:** At the venue, staff scans the QR code with any mobile camera.
*   **Process:** The scan opens the link, which the `.htaccess` file routes to `status.php`.

### Phase 4: Automated Check-in
*   **Logic:** `status.php` identifies the participant and:
    1.  Records a new "Present" timestamp in the `attendance` table if it's their first scan of the day.
    2.  Flags a "Duplicate" warning if they've already been verified.
*   **Feedback:** The staff immediately sees a Green Check (Success) or Yellow Warning (Duplicate) on their screen.

### Phase 5: Live Tracking
*   **Monitoring:** Organizers use `backend.php` to watch real-time attendance counts and country distribution metrics as people arrive.

---

## 8. Core Technical Logic
The core technical logic of this platform relies on the seamless integration between **Apache's URL rewriting engine** and the **PHP backend logic**. When a participant's QR code is scanned, the server uses the `.htaccess` configuration to interpret the human-readable URL path as an instruction to execute `status.php` with a specific unique identifier. 

Once triggered, the backend performs a series of relational database lookups to fetch the participant's profile and cross-reference it with the current date's attendance logs. If the record is valid and it is the user's first interaction of the day, the system automatically commits a new entry to the `attendance` table. This automated workflow eliminates the margin for human error during manual data entry, drastically reduces on-site registration bottlenecks, and ensures that the administrative dashboard remains a "single source of truth" for real-time conference engagement metrics.





