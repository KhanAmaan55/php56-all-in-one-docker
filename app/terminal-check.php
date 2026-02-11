<?php
header('Content-Type: text/plain');

echo "=================================\n";
echo "PHP Extension Verification\n";
echo "=================================\n\n";

echo "PHP Version: " . phpversion() . "\n";
echo "Server API: " . php_sapi_name() . "\n";
if (function_exists('apache_get_version')) {
    echo "Apache: " . apache_get_version() . "\n";
}

echo "\n--- Extension Status ---\n";

// Get PDO MySQL version safely
$pdo_version = 'N/A';
if (extension_loaded('pdo_mysql')) {
    try {
        // Use localhost for single container
        $pdo = new PDO('mysql:host=localhost;dbname=app_database', 'app_user', 'app_password');
        $pdo_version = $pdo->getAttribute(PDO::ATTR_CLIENT_VERSION);
    } catch (Exception $e) {
        $pdo_version = phpversion('pdo_mysql');
    }
}

$checks = [
    'libapache2-mod-php' => [
        'check' => function_exists('apache_get_version'),
        'version' => function_exists('apache_get_version') ? apache_get_version() : 'N/A'
    ],
    'php-mysql (mysqli)' => [
        'check' => extension_loaded('mysqli'),
        'version' => extension_loaded('mysqli') ? mysqli_get_client_info() : 'N/A'
    ],
    'php-mysql (pdo_mysql)' => [
        'check' => extension_loaded('pdo_mysql'),
        'version' => $pdo_version
    ],
    'php-curl' => [
        'check' => extension_loaded('curl'),
        'version' => extension_loaded('curl') ? curl_version()['version'] : 'N/A'
    ],
    'php-json' => [
        'check' => extension_loaded('json'),
        'version' => extension_loaded('json') ? phpversion('json') : 'N/A'
    ],
    'php-cgi' => [
        'check' => (php_sapi_name() === 'apache2handler' || php_sapi_name() === 'cgi-fcgi'),
        'version' => php_sapi_name()
    ],
    'php-memcached' => [
        'check' => class_exists('Memcached'),
        'version' => class_exists('Memcached') ? phpversion('memcached') : 'N/A'
    ],
    'php-gettext' => [
        'check' => extension_loaded('gettext'),
        'version' => extension_loaded('gettext') ? phpversion('gettext') : 'N/A'
    ],
    'php-mbstring' => [
        'check' => extension_loaded('mbstring'),
        'version' => extension_loaded('mbstring') ? phpversion('mbstring') : 'N/A'
    ],
    'php-soap' => [
        'check' => extension_loaded('soap'),
        'version' => extension_loaded('soap') ? phpversion('soap') : 'N/A'
    ],
];

$passed = 0;
$failed = 0;

foreach ($checks as $name => $data) {
    $status = $data['check'] ? '✓ ENABLED' : '✗ MISSING';
    $version = $data['version'] !== 'N/A' ? " (v{$data['version']})" : '';
    
    echo str_pad($name, 30) . ' : ' . $status . $version . "\n";
    
    if ($data['check']) {
        $passed++;
    } else {
        $failed++;
    }
}

echo "\n=================================\n";
echo "Summary: $passed/" . count($checks) . " enabled";
if ($failed > 0) {
    echo " ($failed missing)";
}
echo "\n=================================\n";

// Additional detailed version info
echo "\n--- Detailed Version Information ---\n";

if (extension_loaded('mysqli')) {
    echo "MySQL Client: " . mysqli_get_client_info() . "\n";
    // Use localhost for single container
    @$conn = new mysqli('localhost', 'app_user', 'app_password', 'app_database');
    if (!$conn->connect_error) {
        echo "MySQL Server: " . $conn->server_info . "\n";
        $conn->close();
    }
}

if (extension_loaded('curl')) {
    $curl_info = curl_version();
    echo "cURL: " . $curl_info['version'] . "\n";
    echo "SSL: " . $curl_info['ssl_version'] . "\n";
}

if (extension_loaded('libxml')) {
    echo "libxml: " . LIBXML_DOTTED_VERSION . "\n";
}

if (extension_loaded('openssl')) {
    echo "OpenSSL: " . OPENSSL_VERSION_TEXT . "\n";
}

if (class_exists('Memcached')) {
    $m = new Memcached();
    // Use localhost for single container
    $m->addServer('localhost', 11211);
    $versions = $m->getVersion();
    if ($versions) {
        echo "Memcached Server: " . (is_array($versions) ? current($versions) : $versions) . "\n";
    }
}

echo "\nZend Engine: " . zend_version() . "\n";

echo "\n=================================\n";
?>
