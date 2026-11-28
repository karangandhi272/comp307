<?php
// Author: Karan Gandhi
require_once __DIR__ . '/db.php';

//if no token error out 
$t = trim($_POST["ticket"] ?? '');

if ($t == "") {
    die("0"); 
}



//grab session based on token and delete it
$row = query("SELECT users.* FROM sessions JOIN users ON users.id = sessions.user_id WHERE sessions.token = ?", [$t])->fetch();
if ($row) {
    query("DELETE FROM sessions WHERE token = ? ", [$t]);
    echo "1";
}
else {
    echo "0";
}

?>