<?php
SESSION_START();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
if($_SESSION["isLoggedIn"] == false) {
    RejectOrAcceptUser("reject", "noLoginAttempt");
}
//I know this sucks, but anyways I pass the postid through get and the rest through post
//I'm sure there is a better way to do it

$posts = databaseRequest("SELECT id FROM posts", NULL, "fetchAll");
//reorganize $posts so I can use in_array to tell if the postid is real
foreach ($posts as $key => $post) {
    $posts[$key] = $post[0];
}

if(!is_numeric($_GET['postid'])
|| !in_array($_GET['postid'], $posts)
|| strlen($_POST['newmessage']) > 500
|| strlen($_POST['newmessage']) < 1) {
    header("Location: BDFforum.php");
}

$userid = databaseRequest("SELECT id FROM users WHERE username = :username", [[":username", $_SESSION["username"]]], "fetch")['id'];
$date = date('Y-m-d H:i:s', $_SERVER['REQUEST_TIME']);
databaseRequest("INSERT INTO messages (postid, userid, text, date) VALUES (:postid, :userid, :text, :date)",
[[":postid", (int)$_GET['postid']], 
    [":userid", $userid], 
    [":text", $_POST['newmessage']], 
    [":date", $date]], 
NULL);
// setcookie("lastPostID", $_GET["postid"], time() + (86400 * 30), "/"); // 86400 = 1 day
header("Location: BDFforum.php");
?>