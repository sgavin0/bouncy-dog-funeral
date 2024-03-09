<html>
<?php
SESSION_START();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
if($_SESSION["isLoggedIn"] == false) {
    RejectOrAcceptUser("reject", "noLoginAttempt");
}
date_default_timezone_set('UTC');
$date = date('Y-m-d H:i:s', $_SERVER['REQUEST_TIME']);

$userid = databaseRequest("SELECT id FROM users WHERE username = :username", [[":username", $_SESSION["username"]]], "fetch");

if(strlen($_POST["title"]) > 100 ||
strlen($_POST["title"]) < 1 ||
strlen($_POST["firstmessage"]) > 500 ||
strlen($_POST["firstmessage"]) < 1) {
    header("Location: BDFforum.php");
}
databaseRequest("INSERT INTO posts (userid, title, text, date) VALUES (:userid, :title, :text, :date)", 
[[":userid", $userid[0]], 
[":title", $_POST["title"]], 
[":text", $_POST["firstmessage"]], 
[":date", $date]], 
NULL);
$lastPostID = databaseRequest("SELECT id FROM posts ORDER BY id DESC", NULL, "fetch")[0];

//i hate cookies i hate cookies i hate cookies i hate cookies i hate cookies i hate cookies i hate cookies 
//for some reason the cookies need to be replaced in javascript
//I couldn't think of a better way to pass them than with $_GET
header("Location: BDFnewposthandler2.php?lastPostID={$lastPostID}");
?>
</html>