<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Order;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class OrderController extends AbstractController
{
    #[Route('/admin/orders', name: 'admin_order_index', methods: ['GET'])]
    public function index(OrderRepository $orders): Response
    {
        return $this->render('admin/list.html.twig', ['items' => $orders->findBy(['archived' => false])]);
    }

    #[Route('/admin/orders/{id}/delete', name: 'admin_order_delete', methods: ['POST'])]
    public function delete(Order $order, EntityManagerInterface $entityManager): Response
    {
        $entityManager->remove($order);
        $entityManager->flush();

        return $this->redirectToRoute('admin_order_index');
    }
}
