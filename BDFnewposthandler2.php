<?php
SESSION_START();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
if($_SESSION["isLoggedIn"] == false) {
    RejectOrAcceptUser("reject", "noLoginAttempt");
}
?>

<html>
    <head>
        <script>
            var parts = (window.location.search.substr(1).split("&"));
            part = parts[0].split("=")[1];
            document.cookie = "mode=forumMode";
            document.cookie = 'lastPostID=' + part;
            window.location.replace("BDFforum.php");
        </script>
    </head>
</html>