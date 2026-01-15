<?php

// Cambiar a la raíz del proyecto
chdir(__DIR__);

echo "========================================\n";
echo "Auth Service Configuration Verification\n";
echo "========================================\n\n";

// Verificar archivo .env
echo "1. Checking .env file... ";
if (file_exists('.env')) {
    echo "✓ FOUND\n";
} else {
    echo "✗ NOT FOUND - Please create .env file\n";
}

// Verificar directorios necesarios
echo "\n2. Checking required directories...\n";
$directories = [
    'app',
    'app/Http',
    'app/Http/Controllers',
    'app/Http/Middleware',
    'app/Traits',
    'app/Services',
    'database',
    'database/migrations',
    'routes',
];

foreach ($directories as $dir) {
    if (is_dir($dir)) {
        echo "   ✓ $dir\n";
    } else {
        echo "   ✗ $dir - MISSING\n";
    }
}

// Verificar archivos clave
echo "\n3. Checking key files...\n";
$files = [
    'bootstrap/app.php',
    'routes/web.php',
    'app/User.php',
    'app/Http/Controllers/AuthController.php',
    'app/Http/Middleware/JwtAuthenticate.php',
    'app/Traits/ApiResponser.php',
    'app/Traits/JwtGenerator.php',
    'app/Exceptions/Handler.php',
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "   ✓ $file\n";
    } else {
        echo "   ✗ $file - MISSING\n";
    }
}

// Verificar dependencias en composer.json
echo "\n4. Checking composer.json dependencies...\n";
if (file_exists('composer.json')) {
    $composer = json_decode(file_get_contents('composer.json'), true);
    
    $required = ['tymon/jwt-auth', 'guzzlehttp/guzzle', 'laravel/lumen-framework'];
    
    foreach ($required as $package) {
        if (isset($composer['require'][$package])) {
            echo "   ✓ $package\n";
        } else {
            echo "   ✗ $package - NOT FOUND\n";
        }
    }
} else {
    echo "   ✗ composer.json not found\n";
}

// Verificar variables de entorno
echo "\n5. Checking .env variables...\n";
if (file_exists('.env')) {
    $env_vars = [
        'APP_NAME',
        'APP_URL',
        'DB_DATABASE',
        'JWT_SECRET',
        'JWT_ALGORITHM',
        'JWT_EXPIRES_IN',
    ];
    
    $env_content = file_get_contents('.env');
    
    foreach ($env_vars as $var) {
        if (strpos($env_content, "$var=") !== false) {
            echo "   ✓ $var\n";
        } else {
            echo "   ✗ $var - NOT FOUND\n";
        }
    }
}

echo "\n========================================\n";
echo "Configuration verification complete!\n";
echo "========================================\n";