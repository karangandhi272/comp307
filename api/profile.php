<?php
// Author: Karan Gandhi
require_once __DIR__ . '/db.php';

//get ticket if none error out 
$t = trim($_POST["ticket"] ?? '');


if ($t == '') {
    die("0"); 
}



//grab user info from ticket 
$user = query("SELECT users.id, users.email, users.display_name, users.created_at FROM sessions JOIN users ON users.id = sessions.user_id WHERE sessions.token = ? AND sessions.expires_at > datetime('now')", [$t])->fetch();
if (!$user) die("0");


//grab associated groups and quizzes taken 
$user["groups"] = query("SELECT study_groups.id, study_groups.name, group_members.role FROM group_members JOIN study_groups ON study_groups.id = group_members.group_id WHERE group_members.user_id = ? ORDER BY study_groups.name", [$user["id"]])->fetchAll();
$user["quizzes_taken"] = query("SELECT COUNT(*) FROM quiz_attempts WHERE user_id = ? AND submitted_at IS NOT NULL", [$user["id"]])->fetchColumn();

//output in json so the frontend can parse
header('Content-Type: application/json');
echo json_encode($user);


?>