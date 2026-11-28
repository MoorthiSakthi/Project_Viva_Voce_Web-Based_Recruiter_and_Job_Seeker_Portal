WEB-BASED RECRUITER AND JOB SEEKER PORTAL  -  HOW TO RUN ON LOCALHOST (XAMPP)

1. Install XAMPP (PHP 7.4 or newer) and start Apache + MySQL from the XAMPP Control Panel.
2. Copy this whole folder "recruiter_portal" into  C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin  ->  Import  ->  choose database.sql  ->  Go.
   (This creates the database "recruiter_portal" with all tables and the admin account.)
4. If your MySQL root user has a password, edit config/db.php.
5. Open the portal:
     User / Job seeker / Recruiter :  http://localhost/recruiter_portal/
     Admin portal                  :  http://localhost/recruiter_portal/admin/login.php

DEFAULT ADMIN LOGIN
     Email    : admin@portal.com
     Password : Admin@123       (change after first login/in database)

DEMO FLOW
  a) Register a Recruiter  -> fill Company Profile -> Post a Job (status: pending)
  b) Login as Admin        -> Moderate Jobs -> Approve
  c) Register a Job Seeker -> upload resume in Profile -> open job on home page -> Apply
  d) Login as Recruiter    -> My Jobs -> Applicants -> Shortlist / Hire / Reject
  e) Job Seeker            -> My Applications shows the updated status
Note: Bootstrap loads from a CDN, so an internet connection is needed for styling.
