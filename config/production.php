<?php
declare(strict_types=1);

return new PDO(
    'mysql:host=sql207.infinityfree.com;port=3306;dbname=if0_43557203_cococonnect;charset=utf8mb4',
    'if0_43557203',
    'Passworddrei67',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);