<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdminDashboardController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'admin_dashboard')]
    public function index(IncidentReportRepository $repo): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'reports' => $repo->findBy([], ['createdAt' => 'DESC'])
        ]);
    }
}

