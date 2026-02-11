<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP 5.6 Extension Check</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 { font-size: 32px; margin-bottom: 10px; }
        .content { padding: 30px; }
        .section { margin-bottom: 30px; }
        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .extension-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 15px;
        }
        .extension-card {
            background: white;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 15px;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .extension-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .extension-card.success {
            border-color: #4caf50;
            background: #f1f8f4;
        }
        .extension-card.error {
            border-color: #f44336;
            background: #fef5f5;
        }
        .status-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 15px;
            flex-shrink: 0;
        }
        .success .status-icon {
            background: #4caf50;
            color: white;
        }
        .error .status-icon {
            background: #f44336;
            color: white;
        }
        .extension-info {
            flex: 1;
        }
        .extension-name {
            font-weight: 600;
            color: #333;
            font-size: 16px;
        }
        .extension-version {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            font-family: 'Courier New', monospace;
        }
        .extension-note {
            font-size: 11px;
            color: #999;
            margin-top: 3px;
            font-style: italic;
        }
        .summary {
            background: linear-gradient(135deg, #4caf50 0%, #45a049 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            font-size: 18px;
            font-weight: 600;
        }
        .summary.failed {
            background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
        }
        .critical-alert {
            background: #f8d7da;
            border-left: 4px solid #f44336;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .critical-alert h3 {
            color: #721c24;
            margin-bottom: 10px;
            font-size: 18px;
        }
        .critical-list {
            list-style: none;
            padding-left: 0;
        }
        .critical-list li {
            color: #721c24;
            padding: 5px 0;
            font-weight: 600;
        }
        .critical-list li:before {
            content: "❌ ";
            margin-right: 8px;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        .error.shake {
            animation: shake 0.5s;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🐘 PHP 5.6 Extension Check</h1>
            <p>Comprehensive PHP Environment Verification</p>
        </div>
        <div class="content">
            <?php
            $phpVersion = phpversion();
            $sapi = php_sapi_name();
            
            // Get PDO version safely
            $pdo_version = null;
            if (extension_loaded('pdo_mysql')) {
                try {
                    $pdo = new PDO('mysql:host=localhost;dbname=app_database', 'app_user', 'app_password');
                    $pdo_version = $pdo->getAttribute(PDO::ATTR_CLIENT_VERSION);
                } catch (Exception $e) {
                    $pdo_version = phpversion('pdo_mysql');
                }
            }
            
            $required = [
                'mysqli' => [
                    'name' => 'MySQL Improved',
                    'note' => '',
                    'version_func' => function() {
                        return extension_loaded('mysqli') ? mysqli_get_client_info() : null;
                    }
                ],
                'curl' => [
                    'name' => 'cURL',
                    'note' => '',
                    'version_func' => function() {
                        return extension_loaded('curl') ? curl_version()['version'] : null;
                    }
                ],
                'json' => [
                    'name' => 'JSON',
                    'note' => '',
                    'version_func' => function() {
                        return extension_loaded('json') ? phpversion('json') : null;
                    }
                ],
                'memcached' => [
                    'name' => 'Memcached',
                    'note' => '',
                    'version_func' => function() {
                        return class_exists('Memcached') ? phpversion('memcached') : null;
                    }
                ],
                'mbstring' => [
                    'name' => 'Multibyte String',
                    'note' => '',
                    'version_func' => function() {
                        return extension_loaded('mbstring') ? phpversion('mbstring') : null;
                    }
                ],
                'soap' => [
                    'name' => 'SOAP',
                    'note' => '',
                    'version_func' => function() {
                        return extension_loaded('soap') ? phpversion('soap') : null;
                    }
                ],
                'gettext' => [
                    'name' => 'Gettext',
                    'note' => 'built-in',
                    'version_func' => function() {
                        return extension_loaded('gettext') ? phpversion('gettext') : null;
                    }
                ],
                'apache' => [
                    'name' => 'Apache Module',
                    'note' => '',
                    'version_func' => function() {
                        return function_exists('apache_get_version') ? apache_get_version() : null;
                    }
                ],
                'cgi' => [
                    'name' => 'CGI Support',
                    'note' => '',
                    'version_func' => function() {
                        return php_sapi_name();
                    }
                ]
            ];
            
            $passed = 0;
            $failed = 0;
            $missingExtensions = [];
            $results = [];
            
            foreach ($required as $ext => $info) {
                if ($ext === 'memcached') {
                    $loaded = class_exists('Memcached');
                } elseif ($ext === 'gettext') {
                    $loaded = function_exists('gettext') || 
                              function_exists('_') || 
                              function_exists('dgettext') ||
                              extension_loaded('gettext');
                } elseif ($ext === 'apache') {
                    $loaded = function_exists('apache_get_version');
                } elseif ($ext === 'cgi') {
                    $loaded = ($sapi === 'apache2handler' || $sapi === 'cgi-fcgi');
                } else {
                    $loaded = extension_loaded($ext);
                }
                
                $version = $loaded ? $info['version_func']() : null;
                
                $results[$ext] = [
                    'name' => $info['name'], 
                    'note' => $info['note'],
                    'loaded' => $loaded,
                    'version' => $version
                ];
                
                if ($loaded) {
                    $passed++;
                } else {
                    $failed++;
                    $missingExtensions[] = $info['name'];
                }
            }
            
            // Show error alerts if any extensions are missing
            if ($failed > 0) {
                echo '<div class="critical-alert">';
                echo '<h3>🚨 Missing Required Extensions</h3>';
                echo '<ul class="critical-list">';
                foreach ($missingExtensions as $missing) {
                    echo "<li>$missing is NOT installed or enabled</li>";
                    echo "<script>console.error('Missing PHP Extension: $missing');</script>";
                }
                echo '</ul>';
                echo '</div>';
            }
            ?>
            
            <div class="section">
                <h2 class="section-title">📋 System Information</h2>
                <div class="info-box">
                    <div class="info-row">
                        <span style="font-weight: 600;">PHP Version:</span>
                        <span style="font-family: monospace;"><?php echo $phpVersion; ?></span>
                    </div>
                    <div class="info-row">
                        <span style="font-weight: 600;">Server API:</span>
                        <span style="font-family: monospace;"><?php echo $sapi; ?></span>
                    </div>
                    <div class="info-row">
                        <span style="font-weight: 600;">Apache Version:</span>
                        <span style="font-family: monospace;"><?php echo function_exists('apache_get_version') ? apache_get_version() : 'N/A'; ?></span>
                    </div>
                    <div class="info-row">
                        <span style="font-weight: 600;">Zend Engine:</span>
                        <span style="font-family: monospace;"><?php echo zend_version(); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="section">
                <h2 class="section-title">🔧 Required Extensions</h2>
                <div class="extension-grid">
                    <?php foreach ($results as $ext => $data): ?>
                        <div class="extension-card <?php echo $data['loaded'] ? 'success' : 'error shake'; ?>">
                            <div class="status-icon"><?php echo $data['loaded'] ? '✓' : '✗'; ?></div>
                            <div class="extension-info">
                                <div class="extension-name"><?php echo $data['name']; ?></div>
                                <?php if ($data['version']): ?>
                                    <div class="extension-version">v<?php echo htmlspecialchars($data['version']); ?></div>
                                <?php endif; ?>
                                <?php if ($data['note']): ?>
                                    <div class="extension-note"><?php echo $data['note']; ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <?php
            if ($failed === 0) {
                $summaryClass = 'summary';
                $summaryText = "✅ All Systems Operational! ($passed/" . count($required) . " checks passed)";
                echo "<script>console.log('✅ PHP Environment Check: All extensions loaded successfully');</script>";
            } else {
                $summaryClass = 'summary failed';
                $summaryText = "❌ Issues Detected ($passed/" . count($required) . " checks passed, $failed missing)";
                echo "<script>console.error('❌ PHP Environment Check: $failed extension(s) missing');</script>";
            }
            ?>
            
            <div class="<?php echo $summaryClass; ?>">
                <?php echo $summaryText; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Log all extension statuses to console
        console.group('🐘 PHP 5.6 Extension Status');
        <?php foreach ($results as $ext => $data): ?>
            <?php if ($data['loaded']): ?>
                console.log('%c✓ <?php echo $data['name']; ?> <?php echo $data['version'] ? "v{$data['version']}" : ""; ?>', 'color: #4caf50; font-weight: bold');
            <?php else: ?>
                console.error('%c✗ <?php echo $data['name']; ?> - MISSING', 'color: #f44336; font-weight: bold');
            <?php endif; ?>
        <?php endforeach; ?>
        console.groupEnd();
        
        // Summary
        <?php if ($failed === 0): ?>
        console.log('%c🎉 All required PHP extensions are loaded!', 'color: #4caf50; font-size: 14px; font-weight: bold');
        <?php endif; ?>
    </script>
</body>
</html>
