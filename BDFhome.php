<!DOCTYPE html>
<html lang="en">
<head>
    <title>title</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="BDFcss.css">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
   <script>
    $(document).ready( () => {
        $(".signupbutton").on("click", function() {
            $("#signupform").show();
            $("#loginform").hide();
            $("div").hide();
        })
        $(".loginbutton").on("click", function() {
            $("#loginform").show();
            $("#signupform").hide();
            $("div").hide();
        })
    })
    </script>
    <style>
        div {
            position: absolute;
            background-color: blue;
            top: 15%;
        }
        #signupform {
            position: absolute;
            background-color: red;
            top: 30%;
            display: none;
        }
        #loginform {
            position: absolute;
            background-color: red;
            top: 30%;
            display: none;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body> 
<?php
session_start();
require_once "BDFheader.php";
?>
<div>
<h1 class="signupbutton">Sign up</h1>
<h1 class="loginbutton">Login</h1>
<?php 
    switch ($_GET["rejectionreason"]) {
        case "isDuplicateUsername":
            echo "<p>That username is already taken!</p>";
            break;
        case "isIncorrectPassword":
            echo "<p>Incorrect password or username</p>";
            break;
        case "noLoginAttempt":
            echo "<p>You need to login to access that page</p>";
            break;
        case "isNotAdmin":
            echo "<p>That page is only for admin accounts</p>";
            break;
        case "isInvalidEmail":
            echo "<p>That is not a valid email</p>";
            break;
        case "tooLongUsernameOrPassword":
            echo "<p>Your username or password is too long <br> (must be at most 16 characters for both) <p>";
            break;
    }

?>
</div>
<form id="signupform" action="BDFstore.php" method="post">
    <h1>Sign up</h1>
    <label for="signupusername">Username</label><br>
    <input type="text" id="signupusername" name="signupusername" minlength="1" maxlength="16" autocomplete="on" required><br>
    <label for="signuppassword">Password</label><br>
    <input type="password" id="signuppassword" name="signuppassword" minlength="1" maxlength="16" required><br>
    <label for="email">Email</label><br>
    <input type="email" id="signupemail" name="signupemail" minlength="1" maxlength="254"  autocomplete="on" required><br>
    <input type="submit" value="submit"><br>
<p class="loginbutton">Log in instead</p>
</form>
<form id="loginform" action="BDFstore.php" method="post">
    <h1>Login</h1>
    <label for="loginusername">Username</label><br>
    <input type="text" id="loginusername" name="loginusername" minlength="1" maxlength="16" autocomplete="on" required><br>
    <label for="loginpassword">Password</label><br>
    <input type="password" id="loginpassword" name="loginpassword" minlength="1" maxlength="16" required><br>
    <input type="submit" value="submit"><br>
    <p class="signupbutton">Sign up instead</p>
</form>
</body>
</html>