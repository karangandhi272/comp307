<?php
// Authors: Karan Gandhi, Brady Leung
require_once __DIR__ . '/db.php';


//if invalid input error out
$t = trim($_POST["ticket"] ?? '');
$group_code = trim($_POST["groupcode"] ?? '');


if ($t == '' or $group_code == '') {
    die("0"); 
}




//grab group
$group = query("SELECT * FROM study_groups WHERE invite_code = ? ", [$group_code])->fetch();
if ($group){

    //grab the user
    $user = query("SELECT users.* FROM sessions JOIN users ON users.id = sessions.user_id WHERE sessions.token = ? AND sessions.expires_at > datetime('now')", [$t])->fetch();
    if (!$user) die("0");
    //insert the group member. "OR IGNORE" skips the insert if they're already in the group,
    //so two join requests at once can't both insert (the second adds 0 rows instead of crashing)
    $added = query("INSERT OR IGNORE INTO group_members (group_id, user_id, role) VALUES (?, ?, ?)", [$group["id"], $user["id"], "member"])->rowCount();
    if ($added === 0) {
        die("0");
    }

    //fetch group data and return it as json
    $data = query("SELECT * FROM study_groups WHERE invite_code = ? ", [$group_code])->fetch();
    header('Content-Type: application/json');
    echo json_encode($data);
}
else {
    die("0");
}

?>
