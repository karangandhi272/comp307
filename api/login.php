<?php
// Authors: Karan Gandhi, Brady Leung
require_once __DIR__ . '/db.php';

//if invalid pass or email error out 
$email = trim($_POST["email"] ?? '');
$pass = trim($_POST["pass"] ?? '');

if ($email == '' or $pass == '') {
    die("0"); 
}



// Look the user up by email only, then check the password against the stored hash.
//then create token and send it 
$row = query("SELECT * FROM users WHERE email = ?", [$email])->fetch();
if ($row and password_verify($pass, $row["pass_hash"])) {
    $t = bin2hex(random_bytes(32)); 
    query("INSERT INTO sessions (token, user_id, expires_at) VALUES (?, ?, datetime('now', '+1 month'))", [$t, $row["id"]]);
    echo $t;
}
else {
    echo "0";
}

?>