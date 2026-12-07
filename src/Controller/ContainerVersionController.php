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
namespace MuckiSafePlugin\Controller;

use MuckiSafePlugin\Container\ContainerVersion;
use MuckiSafePlugin\Container\PluginVersion;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route(defaults: ['_routeScope' => ['api']])]
class ContainerVersionController extends AbstractController
{
    public const SOURCE_CONTAINER = 'container';

    public const SOURCE_PLUGIN = 'plugin';

    public function __construct(
        protected ContainerVersion $containerVersion,
        protected PluginVersion $pluginVersion
    ) {
    }

    /**
     * Version of the running MuckiSafe Docker image, falls back to the plugin version
     * when the image provides none (e.g. local development).
     */
    #[Route(
        path: '/api/_action/muckisafe/container-version',
        name: 'api.action.muckisafe.container_version',
        methods: ['GET']
    )]
    public function version(): JsonResponse
    {
        $containerVersion = $this->containerVersion->get();
        if ($containerVersion !== null) {
            return new JsonResponse(['version' => $containerVersion, 'source' => self::SOURCE_CONTAINER]);
        }

        $pluginVersion = $this->pluginVersion->get();

        return new JsonResponse([
            'version' => $pluginVersion,
            'source' => $pluginVersion === null ? null : self::SOURCE_PLUGIN,
        ]);
    }
}
