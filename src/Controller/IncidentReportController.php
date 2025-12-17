<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class IncidentReportController extends AbstractController
{
    #[Route('/report/new', name: 'report_new')]
public function new(Request $request, EntityManagerInterface $em): Response
{
    $report = new IncidentReport();
    $form = $this->createForm(IncidentReportType::class, $report);

    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $report->setUser($this->getUser());
        $em->persist($report);
        $em->flush();

        return $this->redirectToRoute('user_dashboard');
    }

    return $this->render('report/new.html.twig', [
        'form' => $form
    ]);
}

#[Route('/report/{id}/delete', name: 'report_delete')]
public function delete(
    IncidentReport $report,
    EntityManagerInterface $em
): Response {
    if ($report->getUser() !== $this->getUser()) {
        throw $this->createAccessDeniedException();
    }

    $em->remove($report);
    $em->flush();

    return $this->redirectToRoute('user_dashboard');
}
#[Route('/admin/report/{id}/status', name: 'report_status')]
public function updateStatus(
    IncidentReport $report,
    Request $request,
    EntityManagerInterface $em
): Response {
    $report->setStatus($request->query->get('status'));
    $em->flush();

    return $this->redirectToRoute('admin_dashboard');
}


}
