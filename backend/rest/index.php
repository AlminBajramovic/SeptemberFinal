<?php

require "../vendor/autoload.php";
require __DIR__ . "/services/ExamService.php";

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

Flight::register('examService', 'ExamService');

require 'routes/ExamRoutes.php';

Flight::start();
