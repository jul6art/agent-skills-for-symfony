<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReportController extends AbstractController
{
    #[Route('/admin/reports', name: 'admin_report', methods: ['GET'])]
    #[IsGranted('REPORT_VIEW')]
    public function index(): Response
    {
        return $this->render('admin/list.html.twig', ['items' => []]);
    }
}
