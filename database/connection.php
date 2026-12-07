<?php
    function databaseConnection() : PDO {
        $db = new PDO("sqlite:".__DIR__."/../database/proj.db");
        return $db;
    }
?>