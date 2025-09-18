<?php

    require "../src/services/users.php";

    $userId = getUser(3);

    print_r($userId);