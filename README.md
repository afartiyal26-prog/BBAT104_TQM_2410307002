# QuizPoint — Online Quiz System (Q01: Improve Reliability)

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-XAMPP-4479A1?style=flat-square&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![TQM](https://img.shields.io/badge/BBAT104-TQM%20Q01%20Reliability-D97706?style=flat-square)

**Student Name:** Anjali Fartiyal  
**Roll No:** 2410307002  
**Course:** BCA 5th Semester (Section D) — BBAT104 Fundamentals of TQM  
**University:** Amrapali University, Haldwani  
**Session:** 2026–27  
**Repository:** `BBAT104_TQM_2410307002`

---

## 1. Project Overview

**QuizPoint** is a web-based Online Quiz System designed with **Quality Objective Q01 (Improve Reliability)** as its core focus. Traditional quiz systems often suffer from lost answers on accidental page refresh (`F5`), duplicate submissions on double-clicks, unclear timeout handling, and invalid MCQ entries.

QuizPoint solves these using built-in **Poka-Yoke (error-proofing)** mechanisms, client-side draft recovery, and prepared SQL statements.

### Quality Objective (Q01: Improve Reliability)
* **100% draft answer & timer retention** on accidental browser reload (`F5`).
* **0 duplicate quiz submissions** via submit-lock protection.
* **100% automatic submission** when the countdown timer reaches `00:00`.
* **0 blank/invalid MCQ entries** and **0 duplicate email registrations**.

---

## 2. Key Features

### Student Panel
* **Authentication:** Secure signup & login using `password_hash()` / `password_verify()` with direct dashboard redirect after registration.
* **Timed Quiz Attempt:** Dynamic MCQs loaded from MySQL with a live countdown timer.
* **Q01 Refresh Recovery:** `localStorage` auto-saves selected answers and remaining time continuously, restoring everything on `F5` reload.
* **Q01 Submit Lock:** `isSubmitting` flag + disabled button state prevents duplicate submissions from double-clicks.
* **Q01 Auto-Timeout Submit:** Automatically submits attempted answers at `00:00` (tagged as `auto_timeout`).
* **Instant Results & History:** Server-side scoring (`score`, `total_questions`, `percentage`) stored in `quiz_attempts`.

### Admin Panel
* **Role-Based Access Control:** Protected session guards separating Admin and Student dashboards.
* **Question Bank CRUD:** Add, view, edit, and delete MCQ questions.
* **Strict Validation:** Blocks blank fields and restricts `correct_option` strictly to `A`, `B`, `C`, or `D`.
* **Results Monitoring:** View all student quiz attempts, scores, and submission types (`manual` / `auto_timeout`).

---

## 3. Tech Stack

* **Frontend:** HTML5, CSS3 (Dark-editorial UI), Vanilla JavaScript
* **Backend:** PHP 8 (MySQLi with Prepared Statements)
* **Database:** MySQL (`quizpoint`)
* **Local Server:** Apache / XAMPP
* **Tools:** VS Code, GitHub, GitHub Desktop

---

## 4. Folder Structure

```text
OnlineQuizSystem/
├── index.php
├── login.php
├── register.php
├── logout.php
├── README.md
├── config/
│   └── db.php                 # MySQLi connection & base URL config
├── includes/
│   ├── auth.php               # Session management & role guards
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── dashboard.php
│   ├── add_question.php
│   ├── view_questions.php
│   ├── edit_question.php
│   ├── delete_question.php
│   └── results.php
├── student/
│   ├── dashboard.php
│   ├── quiz.php
│   ├── submit_quiz.php
│   ├── result.php
│   └── history.php
├── assets/
│   ├── css/style.css          # Dark-editorial theme
│   └── js/main.js             # Auto-save, timer, submit lock, Smart Back
└── docs/
    ├── screenshots/           # UI & Q01 verification screenshots
    ├── QuizPoint_SRS_Q01_Reliability_2.docx
    ├── QuizPoint_System_Architecture_Flowchart-v2.docx
    ├── QuizPoint_CTQ_Parameters_Q01.docx
    ├── QuizPoint_SIPOC_Process_Map_Q01.docx
    ├── QuizPoint_FMEA_Matrix_Q01.docx
    ├── QuizPoint_Defect_Checksheet_Q01.docx
    ├── QuizPoint_Pareto_Chart_Q01.docx
    ├── QuizPoint_Fishbone_Diagram_Q01.docx
    └── QuizPoint_PDCA_Cycle_Q01.docx