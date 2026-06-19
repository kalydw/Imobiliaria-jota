<?php
declare(strict_types=1);

require_once __DIR__ . '/php/auth.php';

fazerLogout();
header('Location: login.php');
exit;
