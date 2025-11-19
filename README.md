# PrestaShop System Check Module

A modern PrestaShop module to check system requirements, PHP configuration, extensions, and directory permissions with a beautiful Tailwind CSS interface.

## Features

- ✅ **Modern Architecture** - PSR-4 autoloading with Composer
- ✅ **Service Container** - Dependency injection for better testability
- ✅ **PHP Version Check** - Validates PHP 7.1.3+ requirement
- ✅ **Extension Verification** - Checks required and recommended PHP extensions
- ✅ **Configuration Analysis** - Validates PHP ini settings
- ✅ **Directory Permissions** - Verifies writable directories
- ✅ **Tailwind CSS UI** - Modern, responsive interface
- ✅ **Dynamic Requirements** - Loads from PrestaShop's ConfigurationTest

## Installation

1. Upload the module to `/modules/ps_systemcheck/`
2. Run composer to generate autoloader:
   ```bash
   cd modules/ps_systemcheck
   composer install --no-dev --optimize-autoloader
   ```
3. Install the module from PrestaShop Back Office
4. Build Tailwind CSS assets:
   ```bash
   npm install
   npm run build
   ```

## Development

### Build Tailwind CSS
```bash
npm run watch  # Watch mode for development
npm run build  # Production build
```

### Module Structure

```
ps_systemcheck/
├── composer.json           # Composer configuration
├── config/
│   ├── services.yml       # Service container configuration
│   └── requirements.php   # System requirements config
├── src/
│   ├── Service/
│   │   └── SystemInfoService.php    # Main service
│   └── Provider/
│       └── RequirementsProvider.php  # Requirements provider
├── views/
│   ├── css/
├── ps_systemcheck.php (main module file)
├── package.json
└── tailwind.config.js
```

## License

Proprietary - Aikini

## Author

Aikini
