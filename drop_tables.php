<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Drop the two tables if they exist
Illuminate\Support\Facades\Schema::dropIfExists('produto_filiais');
Illuminate\Support\Facades\Schema::dropIfExists('filiais');

echo "Dropped tables produto_filiais and filiais\n";