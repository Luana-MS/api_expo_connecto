<?php

function getUser($id)
{
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();

    $query = $conn->query("SELECT * FROM users WHERE id = $id");
    $user = $query->fetch_assoc();

    if (!isset($user['name']))
        return false;

    return $user;
}

function updatePhot($phot, $id)
{
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();
    $query = $conn->query("UPDATE users SET phot = '$phot' WHERE id = $id");

    return $query ? true : false;
}

function updateBio($bio, $id)
{
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();

    $query = $conn->query("UPDATE users SET bio = '$bio' WHERE id = $id");

    return $query ? true : false;
}

function updateName($name, $id)
{
    require __DIR__ . '/../classes/database.php';
    $conn = getDbConnection();

    $query = $conn->query("UPDATE users SET name = '$name' WHERE id = $id");

    return $query ? true : false;
}