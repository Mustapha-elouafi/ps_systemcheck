<?php

declare(strict_types=1);

namespace PrestaShop\Module\PsSystemCheck\Service;

/**
 * System Information Service
 * 
 * Checks PHP version, extensions, configuration, and directory permissions
 * against PrestaShop requirements and recommendations.
 */
class SystemInfoService
{
    // Status types
    public const TYPE_OK = true;
    public const TYPE_ERROR = false;
    public const TYPE_WARNING = null;

    // CSS classes for status display
    public const TYPE_SUCCESS_CLASS = 'bg-green-100 text-green-800 border-green-200';
    public const TYPE_ERROR_CLASS = 'bg-red-100 text-red-800 border-red-200';
    public const TYPE_WARNING_CLASS = 'bg-yellow-100 text-yellow-800 border-yellow-200';

    /**
     * Minimum requirements for PrestaShop
     */
    private $requirements;

    /**
     * Recommended configuration for optimal performance
     */
    private $recommended;

    public function __construct()
    {
        // Load configuration from external file
        $configPath = dirname(dirname(__DIR__)) . '/config/requirements.php';

        if (!file_exists($configPath)) {
            throw new \RuntimeException('Configuration file not found: ' . $configPath);
        }

        $config = require $configPath;

        $this->requirements = $config['requirements'];
        $this->recommended = $config['recommended'];
    }

    /**
     * Get PHP and MySQL version information
     * 
     * @return array<string, array{0: string, 1: string, 2: string, 3: bool|null}>
     */
    public function getVersions(): array
    {
        return [
            'PHP Version' => [
                $this->requirements['versions']['php'],
                $this->recommended['versions']['php'],
                PHP_VERSION,
                $this->compareVersion(PHP_VERSION, 'php'),
            ],
            'MySQL Version' => [
                $this->requirements['versions']['mysql'],
                $this->recommended['versions']['mysql'],
                extension_loaded('mysqli') ? mysqli_get_client_info() : 'Not installed',
                extension_loaded('mysqli') ? self::TYPE_OK : self::TYPE_ERROR,
            ],
        ];
    }

    /**
     * Get PHP configuration values
     * 
     * @return array<string, array{0: string|int, 1: string|int, 2: string|false, 3: bool|null}>
     */
    public function getPhpConfig(): array
    {
        $data = [];
        $configKeys = ['memory_limit', 'post_max_size', 'upload_max_filesize', 'max_input_vars'];

        foreach ($configKeys as $key) {
            $value = ini_get($key);
            $data[$key] = [
                $this->requirements['config'][$key],
                $this->recommended['config'][$key],
                $value,
                $this->compareConfig($value, $key),
            ];
        }

        return $data;
    }

    /**
     * Get PHP extensions status
     * 
     * @return array<string, array{0: bool, 1: bool, 2: bool}>
     */
    public function getPhpExtensions(): array
    {
        $data = [];

        foreach ($this->requirements['extensions'] as $ext => $required) {
            $installed = extension_loaded($ext);
            $recommended = $this->recommended['extensions'][$ext] ?? $required;
            $data[$ext] = [$required, $recommended, $installed];
        }

        return $data;
    }

    /**
     * Get directory permissions status
     * 
     * @return array<string, array{0: bool, 1: bool, 2: bool|null, 3: bool|null}>
     */
    public function getDirectories(): array
    {
        $data = [];

        foreach ($this->requirements['directories'] as $dir) {
            $path = getcwd() . DIRECTORY_SEPARATOR . $dir;
            $isWritable = file_exists($path) ? is_writable($path) : null;

            // Format: [required, recommended, current, status]
            $data[$dir] = [
                true,  // Required to be writable
                true,  // Recommended to be writable
                $isWritable,  // Current status
                $isWritable === true ? self::TYPE_OK : ($isWritable === null ? self::TYPE_WARNING : self::TYPE_ERROR)
            ];
        }

        return $data;
    }

    /**
     * Convert PHP memory notation to bytes
     * 
     * @param string|int|false $val Value to convert (e.g., '128M', '1G')
     * @return int Bytes
     */
    public function toBytes($val): int
    {
        if ($val === false) {
            return 0;
        }

        $val = trim((string) $val);
        if (empty($val)) {
            return 0;
        }

        $last = strtolower($val[strlen($val) - 1]);
        $num = (int) $val;

        switch ($last) {
            case 'g':
                return $num * 1024 * 1024 * 1024;
            case 'm':
                return $num * 1024 * 1024;
            case 'k':
                return $num * 1024;
            default:
                return $num;
        }
    }

    /**
     * Convert boolean/null values to string representation
     * 
     * @param mixed $val Value to convert
     * @return string String representation
     */
    public function toString($val): string
    {
        if ($val === true) {
            return 'Yes';
        }
        if ($val === false) {
            return 'No';
        }
        if ($val === null) {
            return 'N/A';
        }
        return (string) $val;
    }

    /**
     * Get HTML/CSS class based on status
     * 
     * @param array $data Status data array
     * @return string CSS class
     */
    public function toHtmlClass(array $data): string
    {
        $result = $data[3] ?? $this->determineStatus($data);

        if ($result === true) {
            return self::TYPE_SUCCESS_CLASS;
        }
        if ($result === false) {
            return self::TYPE_ERROR_CLASS;
        }
        return self::TYPE_WARNING_CLASS;
    }

    /**
     * Check if mod_rewrite is enabled
     * 
     * @return bool True if mod_rewrite is enabled
     */
    public function checkModRewrite(): bool
    {
        // Method 1: apache_get_modules
        if (function_exists('apache_get_modules')) {
            return in_array('mod_rewrite', apache_get_modules());
        }

        // Method 2: phpinfo (fallback)
        ob_start();
        phpinfo(INFO_MODULES);
        $phpinfo = ob_get_clean();

        return stripos($phpinfo, 'mod_rewrite') !== false;
    }

    /**
     * Compare version against requirements
     * 
     * @param string $version Current version
     * @param string $type Version type (php, mysql)
     * @return bool|null Status
     */
    private function compareVersion(string $version, string $type)
    {
        $required = $this->requirements['versions'][$type];
        $recommended = $this->recommended['versions'][$type];

        if (version_compare($version, $recommended, '>=')) {
            return self::TYPE_OK;
        }

        if (version_compare($version, $required, '>=')) {
            return self::TYPE_WARNING;
        }

        return self::TYPE_ERROR;
    }

    /**
     * Compare configuration value against requirements
     * 
     * @param string|false $value Current value
     * @param string $key Configuration key
     * @return bool|null Status
     */
    private function compareConfig($value, string $key)
    {
        $valueBytes = $this->toBytes($value);
        $requiredBytes = $this->toBytes((string) $this->requirements['config'][$key]);
        $recommendedBytes = $this->toBytes((string) $this->recommended['config'][$key]);

        if ($valueBytes >= $recommendedBytes) {
            return self::TYPE_OK;
        }

        if ($valueBytes >= $requiredBytes) {
            return self::TYPE_WARNING;
        }

        return self::TYPE_ERROR;
    }

    /**
     * Determine status from data array
     * 
     * @param array $data Status data
     * @return bool|null Status
     */
    private function determineStatus(array $data)
    {
        $min = $data[0] ?? null;
        $recommended = $data[1] ?? null;
        $current = $data[2] ?? null;

        if ($recommended !== null && $current >= $recommended) {
            return self::TYPE_OK;
        }

        if ($min !== null && $current >= $min) {
            return self::TYPE_WARNING;
        }

        return self::TYPE_ERROR;
    }
}
