<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Order;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AccountController extends AbstractController
{
    #[Route('/account/orders/{id}', name: 'account_order', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function order(Order $order): Response
    {
        return $this->render('account/order.html.twig', ['order' => $order]);
    }
}
