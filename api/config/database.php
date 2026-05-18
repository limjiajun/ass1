<?php

return [
    'host' => getenv('DB_HOST') ?: '3dgis.xyz',
    'port' => getenv('DB_PORT') ?: '6432',
    'dbname' => getenv('DB_NAME') ?: 'sbeg3603',
    'user' => getenv('DB_USER') ?: 'sbeg3603',
    'password' => getenv('DB_PASSWORD') ?: 'Sbeg@3603',
    'schema' => getenv('DB_SCHEMA') ?: 'public',
];
