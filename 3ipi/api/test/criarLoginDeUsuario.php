<?php

    require "../src/services/auth.php";

    $userId = createUser('luana@gmail.com', '123456');

    print_r($userId);