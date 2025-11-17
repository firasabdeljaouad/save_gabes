<?php

namespace App\Controller;

use App\Entity\Donation;
use App\Entity\Project;

use App\Form\DonationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DonationController extends AbstractController
{
    #[Route('/donation', name: 'app_donation')]
    public function index(): Response
    {
        return $this->render('donation/index.html.twig', [
            'controller_name' => 'DonationController',
        ]);
    }
    #[Route('/project/{id}/donate', name: 'app_project_donate')]
    public function donate(Project $project, Request $request, EntityManagerInterface $em): Response
    {
        $donation = new Donation();
        $donation->setProject($project);

        $form = $this->createForm(DonationFormType::class, $donation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($donation);
            $em->flush();

            $this->addFlash('success', 'Donation successfully added!');
            return $this->redirectToRoute('app_project_donate', ['id' => $project->getId()]);
        }

        return $this->render('donation/index.html.twig', [
            'form' => $form->createView(),
            'project' => $project,
        ]);
    }


}
