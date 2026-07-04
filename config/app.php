<?php
return [
    'site_name' => 'The PearlX',
    'tagline' => 'Creating Value. Compounding Wealth. Empowering Futures.',
    'db' => [
        'host' => getenv('PEARLX_DB_HOST') ?: 'sql202.infinityfree.com',
        'port' => (int) (getenv('PEARLX_DB_PORT') ?: 3306),
        'name' => getenv('PEARLX_DB_NAME') ?: 'if0_41917695_pearlx',
        'user' => getenv('PEARLX_DB_USER') ?: 'if0_41917695',
        'pass' => getenv('PEARLX_DB_PASS') ?: 'LXaBUCe3VBQiUu',
        'charset' => 'utf8mb4',
    ],
    'contact_email' => 'hello@pearlx.local',
];
