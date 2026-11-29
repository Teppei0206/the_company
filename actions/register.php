<?php
 include "../classes/user.php";

 //create an object//
 $user = new User;

 //create a method//
 $user->store($_POST);
//$_post['']//
?>