<?php

declare(strict_types=1);

namespace App\Routing;

use Symfony\Bundle\FrameworkBundle\Routing\RouteLoaderInterface;
use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

final class PagesLoader implements RouteLoaderInterface
{
    public function __invoke(): RouteCollection
    {
        $routes = new RouteCollection();
        foreach (['about', 'contact'] as $page) {
            $routes->add('page_'.$page, new Route('/'.$page, ['_controller' => 'App\Controller\PageController::show', 'page' => $page]));
        }

        return $routes;
    }
}
