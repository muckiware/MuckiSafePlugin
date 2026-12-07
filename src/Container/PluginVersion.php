<?php declare(strict_types=1);
/**
 * MuckiSafePlugin
 *
 * @category   SW6 Plugin
 * @package    MuckiSafe
 * @copyright  Copyright (c) 2026 by Muckiware
 * @license    MIT
 * @author     Muckiware
 *
 */
namespace MuckiSafePlugin\Container;

/**
 * Version of this plugin as declared in its composer.json. Used as fallback when the
 * MuckiSafe Docker image version is not available.
 */
class PluginVersion
{
    public function __construct(
        protected ?string $composerJsonPath = null
    ) {
    }

    public function get(): ?string
    {
        $path = $this->composerJsonPath ?? \dirname(__DIR__, 2) . '/composer.json';
        if (!is_file($path) || !is_readable($path)) {
            return null;
        }

        try {
            $composer = json_decode((string) file_get_contents($path), true, 32, \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return null;
        }

        $version = \is_array($composer) ? ($composer['version'] ?? null) : null;

        return \is_string($version) && $version !== '' ? $version : null;
    }
}
