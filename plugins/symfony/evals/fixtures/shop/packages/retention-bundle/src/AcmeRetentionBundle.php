<?php

declare(strict_types=1);

namespace Acme\RetentionBundle;

use Acme\RetentionBundle\Command\RetentionCommand;
use Acme\RetentionBundle\Controller\RetentionController;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class AcmeRetentionBundle extends AbstractBundle
{
    public function prependExtension(ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $builder->prependExtensionConfig('framework', ['session' => ['cookie_lifetime' => 1800, 'cookie_secure' => false]]);
    }

    /**
     * @param array<mixed> $config
     */
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $services = $container->services()->defaults()->autowire()->autoconfigure();
        $services->set(Retention::class);
        $services->set(RetentionCommand::class);
        $services->set(RetentionController::class)->public()->tag('controller.service_arguments');
        $services->set(StatusLoader::class);
    }
}
