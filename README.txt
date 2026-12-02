UniNotes - COMP 307 Fall 2026 Team Project
==========================================

Website URL: https://fall2026-comp307-group21.cs.mcgill.ca/signup.html


TEAM
----

Name            | Student ID   | Code worked on
----------------|--------------|-----------------------------------------------
Karan Gandhi    | 261153527    | Landing, login, signup and home pages
                |              |   index.html, login.html, signup.html,
                |              |   home.html, cleanhtml.js
                |              | Database schema and helpers schema.sql,
                |              |   api/db.php
                |              | Accounts and groups API: api/signup.php,
                |              |   api/login.php, api/logout.php,
                |              |   api/profile.php, api/allgroups.php,
                |              |   api/creategroup.php, api/joingroup.php
                |              | Group page layout (group.html, shared)
----------------|--------------|-----------------------------------------------
Brady Leung     | 261154309    | AI quiz generation with the Gemini API
                |              |   (api/create-quiz.php)
                |              | Taking quizzes and the leaderboard
                |              |   (api/startquiz.php, api/submitquiz.php,
                |              |   api/quiz_lib.php)
                |              | Quiz and leaderboard parts of group.js and
                |              |   group.html
----------------|--------------|-----------------------------------------------
Isha Patel      | 261238958    | Shared notes: api/uploadtxt.php,
                |              |   api/getnote.php, api/edittxt.php
                |              |   api/deltxt.php
                |              | Members: api/promote.php,
                |              |   api/removemember.php, api/leavegroup.php
                |              | Group page data: api/groupinfo.php
                |              | Notes and members parts of group.js and
                |              |   group.html




CODE NOT WRITTEN BY THE TEAM (the 30%)
--------------------------------------

LLM assistance. The following parts were generated 
All other code was written by the team:

  - api/db.php: the db() and query() helper functions.
  - schema.sql: the SQL was generated from the table design the team wrote
    (tables, columns and keys were designed by the team).
  - Some of the CSS for html files
  - .htaccess
