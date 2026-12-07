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
 * Version of the running MuckiSafe Docker image.
 *
 * The image build (github.com/muckiware/MuckiSafe) writes the release version into the
 * environment variable MUCKISAFE_VERSION. Outside of such a container (e.g. DDEV) the
 * variable is not set and no version is available.
 */
class ContainerVersion
{
    public const ENV_NAME = 'MUCKISAFE_VERSION';

    private const VALID_PATTERN = '/^[A-Za-z0-9][A-Za-z0-9._+-]{0,63}$/';

    public function __construct(
        protected ?string $rawVersion
    ) {
    }

    public function get(): ?string
    {
        $version = trim((string) $this->rawVersion);

        if (preg_match(self::VALID_PATTERN, $version) !== 1) {
            return null;
        }

        return $version;
    }
}
