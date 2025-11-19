<?php
/**
 * Requirements Provider
 * 
 * Loads and provides system requirements configuration
 */

declare(strict_types=1);

namespace PrestaShop\Module\PsSystemCheck\Provider;

class RequirementsProvider
{
    /**
     * @var array
     */
    private $requirements;

    /**
     * @var array
     */
    private $recommended;

    /**
     * @param string $configPath Path to requirements config file
     */
    public function __construct(string $configPath)
    {
        $config = $this->loadConfig($configPath);
        $this->requirements = $config['requirements'] ?? [];
        $this->recommended = $config['recommended'] ?? [];
    }

    /**
     * Load configuration from file
     * 
     * @param string $configPath
     * @return array
     */
    private function loadConfig(string $configPath): array
    {
        if (!file_exists($configPath)) {
            return ['requirements' => [], 'recommended' => []];
        }

        return require $configPath;
    }

    /**
     * Get minimum requirements
     * 
     * @return array
     */
    public function getRequirements(): array
    {
        return $this->requirements;
    }

    /**
     * Get recommended configuration
     * 
     * @return array
     */
    public function getRecommended(): array
    {
        return $this->recommended;
    }

    /**
     * Get required PHP version
     * 
     * @return string
     */
    public function getRequiredPhpVersion(): string
    {
        return $this->requirements['versions']['php'] ?? '7.1.3';
    }

    /**
     * Get recommended PHP version
     * 
     * @return string
     */
    public function getRecommendedPhpVersion(): string
    {
        return $this->recommended['versions']['php'] ?? '8.1';
    }

    /**
     * Get required extensions
     * 
     * @return array
     */
    public function getRequiredExtensions(): array
    {
        return $this->requirements['extensions'] ?? [];
    }

    /**
     * Get required directories
     * 
     * @return array
     */
    public function getRequiredDirectories(): array
    {
        return $this->requirements['directories'] ?? [];
    }
}
