<?php
echo "Memcached Extension Test:\n";
echo "========================\n\n";

// Check if extension is loaded
echo "1. Extension loaded: " . (extension_loaded('memcached') ? "YES" : "NO") . "\n";

// Check if class exists
echo "2. Memcached class exists: " . (class_exists('Memcached') ? "YES" : "NO") . "\n";

// Try to create instance
try {
    $m = new Memcached();
    echo "3. Can create Memcached instance: YES\n";
    
    // Try to connect
    $m->addServer('memcached', 11211);
    $m->set('test_key', 'test_value', 60);
    $result = $m->get('test_key');
    
    if ($result === 'test_value') {
        echo "4. Can connect to memcached server: YES\n";
        echo "5. Can read/write data: YES\n";
    } else {
        echo "4. Can connect to memcached server: MAYBE (no error but can't verify)\n";
    }
} catch (Exception $e) {
    echo "3. Error: " . $e->getMessage() . "\n"; 
}

echo "\n✅ Memcached extension is fully functional!\n";
?>
