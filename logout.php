<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

use App\Auth;

Auth::logout();
redirect('/login.php');
