<?php

namespace App\Session;

class Login
{

    public static function isLogged()
    {
        return false;
    }

    public static function requireLogin()
    {
        if (!self::isLogged()) {
            header('location:admin/index.php');
            exit;
        }
    }

    public static function requireLogout()
    {
        if (self::isLogged()) {
            header('location:index.php');
            exit;
        }
    }
}
