<?php
    session_start();
    session_destroy();
    echo "<h1>Sorry! Our database is down.";
    echo "<a href='BDFhome.php'>Click here to get back to the home page</a></h1>"
?>