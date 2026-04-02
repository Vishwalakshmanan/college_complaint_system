# College Complaint System - COMPLETE ✅

## Summary
Full system implemented:
- **Student**: Register (with unique Student ID), Login, Dashboard (view complaints), Submit Complaint (proof upload, only 1 pending at a time).
- **Admin**: Login (admin/password), Dashboard (list all w/ student details, View proof, Verify/Resolve/Delete).
- **Security**: Password hashing, Student ID verification, File upload validation (img/pdf), Pending limit.
- **DB**: Ready in db.sql (import to phpMyAdmin).

## All Files Created:
- config.php, index.php, register.php, login.php, dashboard.php, submit_complaint.php
- admin_login.php, admin_dashboard.php, manage_complaints.php
- logout.php, admin_logout.php
- css/style.css, js/script.js, db.sql

## Run Instructions:
1. Install/Start **XAMPP** (Apache + MySQL).
2. Open phpMyAdmin (localhost/phpmyadmin), import **db.sql** (creates DB + admin user).
3. Create **uploads/** folder in project, make writable (right-click > Properties > Security > Edit > Everyone full control).
4. Put project in **htdocs/college-complaint/** (or edit hosts/virtualhost).
5. Access **http://localhost/college-complaint/**.

## Test Flow:
1. Register student → Login → Submit complaint + proof.
2. Admin login (admin/password) → Verify → Resolve/Delete.
3. View statuses in dashboards.

**Task Complete! System fully functional.**


