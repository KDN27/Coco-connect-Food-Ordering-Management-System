<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

(new CocoConnect\Controllers\SellerDashboardController($app))->run();
