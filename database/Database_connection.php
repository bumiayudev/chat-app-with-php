<?php

class Database_connection
{
    function connect()
    {
        $connect = new PDO("mysql:host=localhost;dbname=chat", "root", "Default123!");
        $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $connect->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $connect;
    }
}
