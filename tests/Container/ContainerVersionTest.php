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
namespace MuckiSafePlugin\tests\Container;

use MuckiSafePlugin\Container\ContainerVersion;
use MuckiSafePlugin\Container\PluginVersion;
use MuckiSafePlugin\Controller\ContainerVersionController;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ContainerVersionTest extends TestCase
{
    /**
     * @return iterable<string, array{?string, ?string}>
     */
    public static function versionProvider(): iterable
    {
        yield 'release tag' => ['v1.4.2', 'v1.4.2'];
        yield 'surrounding whitespace' => [" v1.4.2\n", 'v1.4.2'];
        yield 'test build' => ['check', 'check'];
        yield 'pre-release' => ['1.5.0-rc.1+build.7', '1.5.0-rc.1+build.7'];
        yield 'not set' => [null, null];
        yield 'empty' => ['', null];
        yield 'markup' => ['<script>', null];
        yield 'spaces inside' => ['v1 2', null];
        yield 'too long' => [str_repeat('1', 65), null];
    }

    #[DataProvider('versionProvider')]
    public function testGet(?string $rawVersion, ?string $expected): void
    {
        static::assertSame($expected, (new ContainerVersion($rawVersion))->get());
    }

    public function testControllerPrefersContainerVersion(): void
    {
        $response = $this->createController('v1.4.2', 'v0.3.0')->version();

        static::assertSame(
            ['version' => 'v1.4.2', 'source' => 'container'],
            json_decode((string) $response->getContent(), true)
        );
    }

    public function testControllerFallsBackToPluginVersion(): void
    {
        $response = $this->createController(null, 'v0.3.0')->version();

        static::assertSame(
            ['version' => 'v0.3.0', 'source' => 'plugin'],
            json_decode((string) $response->getContent(), true)
        );
    }

    public function testControllerReturnsNullWithoutAnyVersion(): void
    {
        $response = $this->createController(null, null)->version();

        static::assertSame(
            ['version' => null, 'source' => null],
            json_decode((string) $response->getContent(), true)
        );
    }

    public function testPluginVersionIsReadFromComposerJson(): void
    {
        $composer = json_decode((string) file_get_contents(__DIR__ . '/../../composer.json'), true);

        static::assertSame($composer['version'], (new PluginVersion())->get());
    }

    public function testPluginVersionWithoutComposerJsonIsNull(): void
    {
        static::assertNull((new PluginVersion(__DIR__ . '/does-not-exist.json'))->get());
    }

    public function testPluginVersionWithoutVersionFieldIsNull(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'muckisafe');
        file_put_contents($path, '{"name": "muckiware/muckisafe-plugin"}');

        try {
            static::assertNull((new PluginVersion($path))->get());
        } finally {
            unlink($path);
        }
    }

    private function createController(?string $containerVersion, ?string $pluginVersion): ContainerVersionController
    {
        $plugin = $this->createMock(PluginVersion::class);
        $plugin->method('get')->willReturn($pluginVersion);

        return new ContainerVersionController(new ContainerVersion($containerVersion), $plugin);
    }
}
