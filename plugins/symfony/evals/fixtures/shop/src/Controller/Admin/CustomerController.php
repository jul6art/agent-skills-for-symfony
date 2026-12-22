<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Repository\CustomerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CustomerController extends AbstractController
{
    #[Route('/admin/customers', name: 'admin_customer_index', methods: ['GET'])]
    public function index(CustomerRepository $customers): Response
    {
        return $this->render('admin/list.html.twig', ['items' => $customers->findAll()]);
    }
}
