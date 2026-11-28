<?php
// Authors: Karan Gandhi, Brady Leung
require_once __DIR__ . '/db.php';
//trim endings 
$email = trim($_POST["email"] ?? '');
$pass = trim($_POST["pass"] ?? '');
$name = trim($_POST["name"] ?? '');


//invalid then error 
if ($email == '' or $pass == '' or $name == '') {
    die("0"); 
}

//make sure the lengths are appropriate 
if (mb_strlen($name) > 100 or mb_strlen($email) > 254) die("0");
if (strlen($pass) < 8 or strlen($pass) > 72) die("0");
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) die("0");

$row = query("SELECT * FROM users WHERE email = ?", [$email])->fetch();
if ($row){
    die("0");
}

// Store a salted hash, never the password itself into user db
query("INSERT INTO users (display_name, pass_hash, email) VALUES (?, ?, ?)", [$name, password_hash($pass, PASSWORD_DEFAULT), $email]);
$userId = db()->lastInsertId();
//create ticket and store session
$t = bin2hex(random_bytes(32));
query("INSERT INTO sessions (token, user_id, expires_at) VALUES (?, ?, datetime('now', '+1 month'))", [$t, $userId]);
echo $t;

?>