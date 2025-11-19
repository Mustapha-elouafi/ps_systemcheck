<?php

declare(strict_types=1);

if (!defined('_PS_VERSION_')) {
    exit;
}

// Load composer autoloader
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

use PrestaShop\Module\PsSystemCheck\Service\SystemInfoService;
use PrestaShop\Module\PsSystemCheck\Provider\RequirementsProvider;

class Ps_SystemCheck extends Module
{
    /**
     * @var SystemInfoService|null
     */
    private $systemInfoService;

    public function __construct()
    {
        $this->name = 'ps_systemcheck';
        $this->tab = 'administration';
        $this->version = '2.0.0';
        $this->author = 'PrestaShop';
        $this->bootstrap = true;
        $this->need_instance = 0;

        parent::__construct();

        $this->displayName = $this->l('System Check');
        $this->description = $this->l('Check PHP, extensions, directories, and PrestaShop requirements.');

        $this->ps_versions_compliancy = [
            'min' => '1.7.8.0',
            'max' => _PS_VERSION_,
        ];
    }

    public function install(): bool
    {
        return parent::install() && $this->registerHook('displayBackOfficeHeader');
    }

    /**
     * Add CSS/JS to admin
     */
    public function hookDisplayBackOfficeHeader(array $params): void
    {
        if (Tools::getValue('controller') === 'AdminModules' && Tools::getValue('configure') === $this->name) {
            $this->context->controller->addCSS($this->_path . 'views/css/ps_systemcheck.css');
            $this->context->controller->addJS($this->_path . 'views/js/ps_systemcheck.js');
        }
    }

    /**
     * Module configuration page
     */
    public function getContent(): string
    {
        $systemInfo = $this->getSystemInfoService();

        // Assign smarty variables
        $this->context->smarty->assign([
            'php_info' => $systemInfo,
            'php_versions' => $systemInfo->getVersions(),
            'php_config' => $systemInfo->getPhpConfig(),
            'php_extensions' => $systemInfo->getPhpExtensions(),
            'php_directories' => $systemInfo->getDirectories(),
            'ps_requirements' => $this->getPsRequirements(),
        ]);

        // Render template
        return $this->display(__FILE__, 'views/templates/admin/info.tpl');
    }

    /**
     * Get SystemInfoService instance
     * 
     * @return SystemInfoService
     */
    private function getSystemInfoService(): SystemInfoService
    {
        if ($this->systemInfoService === null) {
            // Try to get service from container if available
            try {
                if (method_exists($this, 'get') && $this->get('aikini.ps_systemcheck.system_info')) {
                    $this->systemInfoService = $this->get('aikini.ps_systemcheck.system_info');
                }
            } catch (\Exception $e) {
                // Container not available, use fallback
            }

            // Fallback to manual instantiation
            if ($this->systemInfoService === null) {
                $this->systemInfoService = new SystemInfoService();
            }
        }

        return $this->systemInfoService;
    }

    /**
     * Get PrestaShop-specific requirements
     */
    protected function getPsRequirements(): array
    {
        return [
            'Apache mod_rewrite' => [
                true,
                true,
                $this->getSystemInfoService()->checkModRewrite(),
            ],
        ];
    }
}

