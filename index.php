<?php
require_once('classes/DB.php');
require_once('classes/User.php');

$User = new User("localhost", "root", "", "authoop58");
$users = $User->getAll();

while ($row = $users->fetch_assoc()) {
    foreach ($row as $key => $value) {
        echo "[$key] => $value\n";
    }




    echo "HIII";
    
}
?>
