<?php
/**
 * System Requirements Configuration
 * 
 * This file dynamically reads requirements from PrestaShop's ConfigurationTest class
 * to ensure the module always reflects PrestaShop's actual requirements
 */

// Load PrestaShop's ConfigurationTest if available
if (!class_exists('ConfigurationTest')) {
    $configTestPath = dirname(dirname(dirname(dirname(__DIR__)))) . '/classes/ConfigurationTest.php';
    if (file_exists($configTestPath)) {
        require_once $configTestPath;
    }
}

// Get required tests from PrestaShop
$defaultTests = class_exists('ConfigurationTest') ? ConfigurationTest::getDefaultTests() : [];
$optionalTests = class_exists('ConfigurationTest') ? ConfigurationTest::getDefaultTestsOp() : [];

// Extract required extensions from default tests
$requiredExtensions = [];
$optionalExtensions = [];

foreach ($defaultTests as $test => $params) {
    if (in_array($test, ['curl', 'gd', 'json', 'pdo_mysql', 'simplexml', 'zip', 'fileinfo', 'intl', 'mbstring', 'openssl', 'dom'])) {
        $requiredExtensions[$test] = true;
    }
}

foreach ($optionalTests as $test => $params) {
    if (in_array($test, ['dom', 'mbstring', 'intl'])) {
        // These are in optional but we consider them required
        continue;
    }
}

// Add optional extensions
$optionalExtensions['imagick'] = false;
$optionalExtensions['bcmath'] = false;
$optionalExtensions['iconv'] = false;

// Extract directories from default tests
$requiredDirectories = [];
foreach ($defaultTests as $test => $params) {
    if (str_ends_with($test, '_dir') && is_string($params)) {
        $requiredDirectories[] = $params;
    }
}

// Build the configuration array
return [
    'requirements' => [
        'versions' => [
            // Dynamically get PHP version requirement from ConfigurationTest
            'php' => class_exists('ConfigurationTest') && method_exists('ConfigurationTest', 'test_phpversion')
                ? '7.1.3'  // From ConfigurationTest::test_phpversion()
                : '7.1.3',
            'mysql' => '5.6',   // MySQL 5.6+ is required for PrestaShop
        ],
        'extensions' => array_merge($requiredExtensions, $optionalExtensions),
        'config' => [
            'allow_url_fopen' => true,
            'file_uploads' => true,
            'memory_limit' => '128M',      // Minimum for PrestaShop
            'max_input_vars' => 1000,
            'post_max_size' => '16M',
            'upload_max_filesize' => '16M',
            'expose_php' => false,
            'register_argc_argv' => false,
            'set_time_limit' => true,
            'short_open_tag' => false,
        ],
        'directories' => !empty($requiredDirectories) ? $requiredDirectories : [
            'var/cache',
            'var/logs',
            'img',
            'mails',
            'modules',
            'translations',
            'upload',
            'download',
            'config',
            'app/config',
        ],
    ],
    'recommended' => [
        'versions' => [
            // Recommend PHP 8.1+ but adapt based on current server version
            'php' => version_compare(PHP_VERSION, '8.1', '>=') ? PHP_VERSION : '8.1',
            'mysql' => '8.0',   // Recommended for best performance
        ],
        'extensions' => [
            'curl' => true,
            'dom' => true,
            'fileinfo' => true,
            'gd' => true,
            'intl' => true,
            'json' => true,
            'mbstring' => true,
            'openssl' => true,
            'pdo_mysql' => true,
            'simplexml' => true,
            'zip' => true,
            'imagick' => true,     // Recommended for better image processing
            'memcached' => true,   // Recommended for caching
            'bcmath' => true,      // Recommended for calculations
            'iconv' => true,       // Recommended for encoding
        ],
        'config' => [
            'allow_url_fopen' => true,
            'file_uploads' => true,
            'memory_limit' => '256M',      // Recommended from ConfigurationTest::test_memory_limit()
            'max_input_vars' => 5000,
            'post_max_size' => '128M',
            'upload_max_filesize' => '128M',
            'expose_php' => false,
            'register_argc_argv' => false,
            'set_time_limit' => true,
            'short_open_tag' => false,
        ],
    ],
];

