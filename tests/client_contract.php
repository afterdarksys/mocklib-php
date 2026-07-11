<?php

$source = file_get_contents(__DIR__ . '/../src/Client.php');

if (strpos($source, "https://mockfactory.io/api/v1") === false) {
    fwrite(STDERR, "canonical API URL missing\n");
    exit(1);
}
if (!preg_match('/\'X-API-Key\'\s*=>\s*\$this->apiKey/', $source)) {
    fwrite(STDERR, "X-API-Key authentication missing\n");
    exit(1);
}
if (strpos($source, "'Authorization' => 'Bearer ' . \$this->apiKey") !== false) {
    fwrite(STDERR, "API key still uses bearer authentication\n");
    exit(1);
}

echo "PHP client contract passed\n";
