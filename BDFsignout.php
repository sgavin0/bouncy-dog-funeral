<?php
session_start();
session_destroy();
    //https://stackoverflow.com/questions/2310558/how-to-delete-all-cookies-of-my-website-in-php
    if (isset($_SERVER['HTTP_COOKIE'])) {
        $cookies = explode(';', $_SERVER['HTTP_COOKIE']);
        foreach($cookies as $cookie) {
            $parts = explode('=', $cookie);
            $name = trim($parts[0]);
            setcookie($name, '', time()-1000);
            setcookie($name, '', time()-1000, '/');
        }
    }
header("Location: BDFhome.php");
die();
?>