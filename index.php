<?php

include 'db/connexion.php';
include 'db/queries.php';

switch ($_SERVER["REQUEST_URI"]) {
    case '' :
    case '/' :
        include('views/home.php');
        break;
    case '/etudiants':
        include('views/students/index.php');
        break;
    case '/presences':
        include('views/attendances/index.php');
        break;
    case '/profs':
        include('views/teachers/index.php');
        break;
    default :
        include('views/404.php');

}
