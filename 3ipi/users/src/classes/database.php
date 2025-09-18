<?php
function getDbConnection(){
$host = 'localhost';
$user = 'root';
$password = ''; //danieladmin123
$db = 'socialnetwork';

    return new mysqli($host, $user, $password, $db);
}