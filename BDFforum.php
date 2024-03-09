<!DOCTYPE html>
<html lang="en">
<head>
    <title>title</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>

/* we need all this css because the main sheet is for a flex layout this page does not use*/
* {
   font-family: "arial";
}
header {
    position: fixed;
    background-color: #00aa00;
    width: 10000px;
    height: 100px;
    margin: 0px;
    display: block;
    z-index: 100;
}
main {
    position: absolute;
    display: grid;
    grid-template-rows: 1fr;
    grid-template-columns: 1fr 5fr;
}
aside {
    height: 30em;
    background-color: #4e4f4d;
    margin-left: .3em;
    margin-right: 0.3em;
    padding-left: 1em;
    padding-right: 1em;
    padding-top: .1em;
    padding-bottom: .2em;
    border-style: solid;
    border-width: 3px;
    border-color: black;
    z-index: 1;
    overflow: auto;
  }
section {
    height: 30em;
    background-color: #4e4f4d;
    margin-left: .3em;
    margin-right: .3em;
    padding-left: 1em;
    padding-right: 1em;
    padding-top: .1em;
    padding-bottom: .2em;
    border-style: solid;
    border-width: 3px;
    border-color: black;
    z-index: 1;
    overflow: auto
  }

.forum-mode-button, .new-post-mode-button {
    color: #000044;
}
.current-mode {
    color: #440000 !important;
    text-decoration: underline;
}
#forum-mode, .forum-area {
    display: none;
}
</style>
<script>
$(document).ready(() => {
    //https://www.w3schools.com/js/js_cookies.asp we use cookies so that if the user refreshes, the user is on the same area of the forum that the user was on before
    function getCookie(cname) {
        let name = cname + "=";
        let decodedCookie = decodeURIComponent(document.cookie);
        let ca = decodedCookie.split(';');
        for(let i = 0; i <ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(name) == 0) {
                return c.substring(name.length, c.length);
            }
        }
    return "";
    }
    // var parts = (window.location.search.substr(1).split("&"));
    // part = parts[0].split("=")[1];
    // if(parts[0].split("=")[1]) {
    //     document.cookie = "mode=forumMode";//     document.cookie = 'lastPostID=' + part;// }
    if(getCookie("mode") == "newPostMode") {
        $("#new-post-mode").show();
        $("#forum-mode").hide();
        $(".forum-mode-button").removeClass("current-mode");
        $(".new-post-mode-button").removeClass("current-mode");
        $(".new-post-mode-button").addClass("current-mode");
    } else if(getCookie("lastPostID")) {
        let lastPostID = getCookie("lastPostID");
        $("#forum-mode").show();
        $("#new-post-mode").hide();
        $(".new-post-mode-button").removeClass("current-mode");
        $(".forum-mode-button").removeClass("current-mode");
        $("#forum-mode").css("display", "grid");
        $(`#${lastPostID}`).addClass("current-mode");
        $(".forum-area").hide();
        $("#post" + lastPostID).show();
    }

    $(".new-post-mode-button").on("click", function() {
        $("#new-post-mode").show();
        $("#forum-mode").hide();
        $(".forum-mode-button").removeClass("current-mode");
        $(".new-post-mode-button").removeClass("current-mode");
        $(this).addClass("current-mode");
        document.cookie = "mode=newPostMode";
    });
    $(".forum-mode-button").on("click", function() {
        $("#forum-mode").show();
        $("#new-post-mode").hide();
        $(".new-post-mode-button").removeClass("current-mode");
        $(".forum-mode-button").removeClass("current-mode");
        $("#forum-mode").css("display", "grid");
        $(this).addClass("current-mode");
        
        let postNumber = $(this).attr('id')
        document.cookie = `lastPostID=${postNumber}`;
        document.cookie = "mode=forumMode";
        $(".forum-area").hide();
        $("#post" + postNumber).show();
    });
});
</script>
</head>
<body> 
<?php
session_start();
require_once "DBcredentials.php";
require_once "BDFfunctions.php";
require_once "BDFheader.php";
if($_SESSION["isLoggedIn"] == false) {
    RejectOrAcceptUser("reject", "noLoginAttempt");
}
echo "<br><br><br><br><br><br><br>";
echo "<main>";
echo "<aside>";
echo "<h6 class='new-post-mode-button' class='current-mode'>Click here to make a new post</h6>";
echo "<dl>";
$posts = databaseRequest("SELECT * FROM posts ORDER BY id DESC", NULL, "fetchAll");
forEach($posts as $post) {
    //TODO - format the date better
    $username = databaseRequest("SELECT username FROM users WHERE id = :id", [[":id", $post["userid"]]], "fetch")[0];
    echo "<dt class='forum-mode-button' id='{$post['id']}'>{$post['title']}</dt>";
    echo "<dd>{$post['date']}<dd>{$username}</dd>";
}
echo "</dl>";
echo "</aside>";

echo "<section id='new-post-mode'>";
echo "<h1>create a new post</h1>";
echo "<form action='BDFnewposthandler.php' method='post'>";
echo "<label for='title'>Title:</label><br>";
echo "<textarea name='title' id='title' rows='2' maxlength='100' required></textarea><br>";
echo "<label for='firstmessage'>First Message:</label><br>";
echo "<textarea name='firstmessage' id='firstmessage' rows='8' maxlength='500' required></textarea><br>";
echo "<input type='submit'>";
echo "</form>";
echo "</section>";

echo "<section id='forum-mode'>";
$posts = databaseRequest("SELECT * FROM posts ORDER BY id DESC", NULL, "fetchAll");
// $postNumber = 0;
forEach($posts as $post) {
    // $postNumber++;
    $username = databaseRequest("SELECT username FROM users WHERE id = :id", [[":id", $post["userid"]]], "fetch")[0];
    echo "<div class='forum-area' id='post{$post['id']}'>";
    echo "<h1>{$post['title']}</h1>";
    echo "<h3>Created by {$username}</h3>";
//TODO - format the date better
    echo "<h3>{$post['date']}</h3>";
    echo "<p>{$post['text']}</p>";
    echo "<hr>";
    $messages = databaseRequest("SELECT * FROM messages WHERE postid = :id", [[":id", $post["id"]]], "fetchAll");
    echo "<dl>";
    forEach($messages as $message) {
        $username = databaseRequest("SELECT username FROM users WHERE id = :id", [[":id", $message["userid"]]], "fetch")[0];
        echo "<dt>{$username}</dd>";
        echo "<dt>{$message['date']}</dd>";
        echo "<dd>{$message['text']}</dt>";
    }
    echo "</dl>";
//I know this sucks, but anyways I pass the postid through get and the rest through post
//I'm sure there is a better way to do it
    echo "<form action='BDFnewmessagehandler.php?postid={$post['id']}' method='post'>";
    echo "<label for='newmessage'>Post a new message:</label><br>";
    echo "<textarea name='newmessage' id='newmessage' rows='8' maxlength='500' required></textarea><br>";
    echo "<input type='submit' value='Submit'>";
    echo "</form>";

    echo "</div>";
}
echo "</section>";
echo "</main>";
?>
</body>
</html>