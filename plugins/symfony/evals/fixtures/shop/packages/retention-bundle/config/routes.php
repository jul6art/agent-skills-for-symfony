<?php

declare(strict_types=1);

use Acme\RetentionBundle\Controller\RetentionController;
use Acme\RetentionBundle\StatusLoader;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return static function (RoutingConfigurator $routes): void {
    $routes->add('acme_retention_run', '/admin/retention/run')->controller(RetentionController::class);
    $routes->import(StatusLoader::class, 'service');
};
