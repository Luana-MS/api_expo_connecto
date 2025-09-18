<?php


     function getDbConnection(){
      
     $host = 'localhost';
     $user = 'root';
     $password = '';
     $db_name = 'socialnetwork';

        return new Mysqli($host, $user, $password, $db_name);
     }