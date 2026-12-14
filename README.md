# AxeWP Common

> Shared WordPress and WPGraphQL utilities for AxeWP plugins.

`axepress/axewp-common` is a PHP library providing reusable base classes, interfaces, and traits used the AxePress suite of WordPress plugins.

## Requirements

- PHP 8.2+
- WordPress 6.9+
- WPGraphQL 2.21.0+ (for all functionality)

## Installation

```bash
composer require axepress/axewp-common
```

It's recommended that plugins prefix the library with [Strauss](https://github.com/BrianHenryIE/strauss) and load it from their `vendor-prefixed/` directory. That gives each plugin its own copy, so per-plugin state like `Config::set_hook_prefix()`, which can only be set once, doesn't collide with another plugin's.

Run Strauss on every `composer install` and `composer update`:

```json
{
  "extra": {
    "strauss": {
      "target_directory": "vendor-prefixed",
      "namespace_prefix": "MyPlugin\\Vendor\\",
      "classmap_prefix": "MyPlugin_",
      "constant_prefix": "MY_PLUGIN_VENDOR_",
      "delete_vendor_packages": true,
      "packages": [ "axepress/axewp-common" ],
      "exclude_from_prefix": {
        "namespaces": [ "WPGraphQL\\" ]
      }
    }
  },
  "scripts": {
    "strauss-install": [
      "test -f ./bin/strauss.phar || curl --create-dirs -o bin/strauss.phar -L -C - https://github.com/BrianHenryIE/strauss/releases/download/{version}/strauss.phar"
    ],
    "prefix-namespaces": [
      "@strauss-install",
      "@php bin/strauss.phar",
      "@composer dump-autoload"
    ],
    "post-install-cmd": "@prefix-namespaces",
    "post-update-cmd": "@prefix-namespaces"
  }
}
```

`exclude_from_prefix` keeps references to WPGraphQL's classes pointing at the WPGraphQL plugin.

### Bootstrapping a plugin

A plugin's autoloader runs before Composer's, so it loads `AutoloaderTrait` by path. That file is missing whenever the Composer dependencies are, so check for it first and show a notice of your own:

```php
$trait_file = MY_PLUGIN_DIR . 'vendor-prefixed/axepress/axewp-common/src/Core/AutoloaderTrait.php';

if ( ! is_readable( $trait_file ) ) {
	// Show your own "run `composer install`" notice.
	return;
}

require_once $trait_file;

final class Autoloader {
	use Vendor\AxeWP\Common\Core\AutoloaderTrait;

	public static function autoload(): bool {
		return self::require_autoloader( MY_PLUGIN_DIR . 'vendor-prefixed/autoload.php' )
			&& self::require_autoloader( MY_PLUGIN_DIR . 'vendor/autoload.php' );
	}

	private static function get_autoloader_error_message(): string {
		return __( 'My Plugin: The Composer autoloader was not found. Run `composer install`.', 'my-plugin' );
	}
}
```

## What's Included

### Core (`src/Core/`)

| Class / Trait       | Description                                                        |
| ------------------- | ------------------------------------------------------------------ |
| `Config`            | Hook prefix configuration for plugin integration                   |
| `AbstractEncryptor` | Base class for encryption utilities                                |
| `AssetLoaderTrait`  | Script, style, and script-module registration                      |
| `AutoloaderTrait`   | Loads Composer autoloaders, with an admin notice if one is missing |
| `VIPHelpers`        | Wrappers for VIP-only functions, with fallbacks                    |

#### Encrypting values

Extend `AbstractEncryptor` with the name of the `wp-config.php` constant that holds the key:

```php
final class Encryptor extends AbstractEncryptor {
	protected static function get_constant_key(): string {
		return 'MY_PLUGIN_ENCRYPTION_KEY';
	}
}

$stored = Encryptor::encrypt( $secret ); // 'enc:v1:...'
$secret = Encryptor::decrypt( $stored );
```

`encrypt()` and `decrypt()` return a `WP_Error` on failure. `decrypt()` returns `not_encrypted` if the value lacks the prefix, and `decryption_failed` if it's malformed, was tampered with, or was encrypted with a different key. `is_encrypted()` only checks the prefix.

Set the constant to a long random string, e.g. from `openssl rand -base64 32`. If it isn't set, `LOGGED_IN_KEY` is used instead, and values become unreadable if the salts are rotated. The `wp-config-sample.php` placeholder phrase counts as undefined. The library emits no notice for the fallback: call `is_using_fallback_key()` to surface it to site owners. If no key exists at all, `encrypt()` and `decrypt()` return a `WP_Error` (`no_encryption_key`).

After you add the constant, values encrypted with `LOGGED_IN_KEY` still decrypt, and stay tied to it until re-encrypted. Re-encrypt the values for which `needs_reencryption()` is true to move them to the new key.

Subclasses can override these static properties:

| Property      | Default       | Notes                                                                                          |
| ------------- | ------------- | ---------------------------------------------------------------------------------------------- |
| `$method`     | `aes-256-gcm` | Must be an authenticated (AEAD) cipher. Other ciphers need custom `encrypt()` and `decrypt()`. |
| `$tag_length` | `16`          | Authentication tag length, in bytes.                                                           |
| `$prefix`     | `enc:v1:`     | Marks and versions encrypted values.                                                           |

Changing any of these, the constant's name, or its value means existing values can no longer be decrypted.

### GraphQL (`src/GraphQL/`)

Abstracts for registering [WPGraphQL](https://wpgraphql.com) types with a consistent API:

**Abstracts (`src/GraphQL/Abstracts/`)**

| Abstract         | GraphQL Type                      |
| ---------------- | --------------------------------- |
| `Type`           | Base type with registration hooks |
| `ObjectType`     | Object types with fields          |
| `MutationType`   | Mutation types                    |
| `InputType`      | Input types                       |
| `EnumType`       | Enum types                        |
| `UnionType`      | Union types                       |
| `InterfaceType`  | Interface types                   |
| `ConnectionType` | Connection types                  |
| `FieldsType`     | Types with fields                 |

**Interfaces (`src/GraphQL/Interfaces/`)**

`GraphQLType`, `TypeWithFields`, `TypeWithInputFields`, `TypeWithInterfaces`, `TypeWithConnections`

**Traits (`src/GraphQL/Traits/`)**

`TypeNameTrait`, `TypeResolverTrait`

### Contracts (`src/Contracts/`)

| Interface / Trait | Description                               |
| ----------------- | ----------------------------------------- |
| `Registrable`     | Interface for classes that register hooks |
| `Singleton`       | Trait implementing the singleton pattern  |

## Development

See [DEVELOPMENT.md](./docs/DEVELOPMENT.md) for the full setup, standards, and testing guide, and [CONTRIBUTING.md](./docs/CONTRIBUTING.md) before opening a PR.

### Quick Start

```bash

# Install the NPM dependencies (using NVM)
nvm use
npm ci

# Install the PHP dependencies (using Composer)
composer install

# Lints
## Prettier
npm run format

## PHPCS
npm run lint:php
npm run lint:php:fix

## PHPStan
npm run lint:php:stan

## TypeScript
npm run lint:js:types
```

### Testing

```bash
# Start the wp-env test environment with Xdebug code coverage enabled
npm run wp-env:test start -- --xdebug=coverage

# Run the PHPUnit tests
npm run test:php
```

## License

[GPL-3.0-or-later](./LICENSE.md)
