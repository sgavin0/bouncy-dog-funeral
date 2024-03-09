<?php
function rejectOrAcceptUser($decision, $rejectionReason) {
    if($decision == "reject") {
        $_SESSION["isLoggedIn"] = false;
        header("Location: BDFhome.php?rejectionreason=" . $rejectionReason);
        die();
    } else {
    $_SESSION["isLoggedIn"] = true;
    }
}
//$binds is a 2d array, each array contains the name of bind and what to bind
//$returnType can be NULL, fetch, or fetchAll
function databaseRequest($sql, $binds, $returnType) {
    try {
        $dbh = new PDO(DB_DSN, DB_USER, DB_PASSWORD);
        $sth = $dbh->prepare($sql);
        forEach($binds as $key => $value) {
            $sth->bindValue($binds[$key][0], $binds[$key][1]);
        }
        $sth->execute();
        if($returnType == "fetch") {
            $return = $sth->fetch();
        }
        if($returnType == "fetchAll") {
            $return = $sth->fetchAll();
        }
        return $return;
    } 
    catch (PDOException $error) {
        echo "<p>error connecting to database!</p>";
        echo "<p>" . $error->getMessage() . "</p>";
        echo "<p>Our database is down! Sorry!</p>";
        die();
        // header("Location: BDFdatabaseerror.php");
    }   
}
function cleanPost() {
    forEach($_POST as $key => $value) {
        $_POST[$key] = htmlspecialchars($value);
    }
}
function emptyPost() {
    $_POST[] = array();
    unset($_POST);
}
function loremIpsum($paragraphs) {
    for($i = 0;$i < $paragraphs;  $i++) {
        echo "<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
        </p>";
    }

}
?>