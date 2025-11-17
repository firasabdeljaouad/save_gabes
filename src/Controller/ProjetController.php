<?php

namespace App\Controller;

use App\Entity\Project;
use App\Form\ProjectFromType;
use App\Repository\ProjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProjetController extends AbstractController
{
    #[Route('/projet', name: 'app_projets')]
    public function index(ProjectRepository $projectRepository): Response
    {
        $projets = $projectRepository->findAll();

        return $this->render('projet/index.html.twig', [
            'projets' => $projets,
        ]);
    }

    #[Route('/projet/new', name: 'app_projet')]
    public function addProject(EntityManagerInterface $em,Request $request): Response
    {
        $project = new Project();

        $form = $this->createForm(ProjectFromType::class,$project);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid()){
            $em->persist($project);
            $em->flush();
            return $this->redirectToRoute('app_projets');
        }
        return $this->render('projet/add_projet.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/projet/{id}/update', name: 'update_app_projet')]
    public function updateProject(Project $project,EntityManagerInterface $em,Request $request): Response
    {
        $form = $this->createForm(ProjectFromType::class, $project);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($project);
            $em->flush();
            return $this->redirectToRoute('app_projets');
        }
        return $this->render('projet/update.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/projet/{id}/delete', name: 'delete_app_projet')]
public function deleteProject(Project $project,EntityManagerInterface $em,Request $request): Response
    {
        foreach ($project->getDonations() as $donation) {
            $em->remove($donation);
        }
        $em->remove($project);
        $em->flush();
        return $this->redirectToRoute('app_projets');
    }}
