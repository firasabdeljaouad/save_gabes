<?php

namespace App\Controller\Admin;

use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use function mb_strtolower;

#[Route('/admin/users', name: 'admin_users_')]
#[IsGranted('ROLE_ADMIN')]
class UserController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    #[Route('', name: 'index')]
    public function index(Request $request, UserRepository $userRepository): Response
    {
        $query = $request->query->get('q');

        if ($query) {
            $qb = $userRepository->createQueryBuilder('u');
            $expr = $qb->expr()->orX(
                $qb->expr()->like('LOWER(u.firstName)', ':term'),
                $qb->expr()->like('LOWER(u.lastName)', ':term'),
                $qb->expr()->like('LOWER(u.email)', ':term'),
            );

            $users = $qb
                ->where($expr)
                ->setParameter('term', '%' . mb_strtolower($query) . '%')
                ->orderBy('u.createdAt', 'DESC')
                ->getQuery()
                ->getResult();
        } else {
            $users = $userRepository->findBy([], ['createdAt' => 'DESC']);
        }

        return $this->render('admin/user/index.html.twig', [
            'users' => $users,
            'query' => $query,
        ]);
    }

    #[Route('/new', name: 'new')]
    public function new(Request $request): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            $hashedPassword = $this->passwordHasher->hashPassword($user, $plainPassword);
            $user->setPassword($hashedPassword);

            $this->entityManager->persist($user);
            $this->entityManager->flush();

            $this->addFlash('success', 'Nouvel utilisateur créé avec succès.');

            return $this->redirectToRoute('admin_users_index');
        }

        return $this->render('admin/user/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit')]
    public function edit(Request $request, User $user): Response
    {
        $form = $this->createForm(UserType::class, $user, [
            'is_password_required' => false,
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword) {
                $hashedPassword = $this->passwordHasher->hashPassword($user, $plainPassword);
                $user->setPassword($hashedPassword);
            }

            $this->entityManager->flush();

            $this->addFlash('success', 'Profil utilisateur mis à jour.');

            return $this->redirectToRoute('admin_users_index');
        }

        return $this->render('admin/user/edit.html.twig', [
            'form' => $form,
            'userEntity' => $user,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, User $user): Response
    {
        if ($user === $this->getUser()) {
            throw new AccessDeniedException('Vous ne pouvez pas supprimer votre propre compte.');
        }

        if ($this->isCsrfTokenValid('delete_user_' . $user->getId(), $request->request->get('_token'))) {
            $this->entityManager->remove($user);
            $this->entityManager->flush();
            $this->addFlash('info', 'Utilisateur supprimé.');
        }

        return $this->redirectToRoute('admin_users_index');
    }

    #[Route('/{id}/status', name: 'toggle_status', methods: ['POST'])]
    public function toggleStatus(Request $request, User $user): Response
    {
        if ($user === $this->getUser()) {
            $this->addFlash('warning', 'Vous ne pouvez pas modifier votre propre statut.');

            return $this->redirectToRoute('admin_users_index');
        }

        if (! $this->isCsrfTokenValid('status_user_' . $user->getId(), $request->request->get('_token'))) {
            $this->addFlash('danger', 'Jeton CSRF invalide.');

            return $this->redirectToRoute('admin_users_index');
        }

        $targetStatus = $request->request->get('target_status');
        if (! \in_array($targetStatus, User::STATUS_CHOICES, true)) {
            $this->addFlash('danger', 'Statut inconnu.');

            return $this->redirectToRoute('admin_users_index');
        }

        $user->setStatus($targetStatus);
        $this->entityManager->flush();

        $this->addFlash('success', 'Statut mis à jour pour ' . $user->getFullName());

        return $this->redirectToRoute('admin_users_index');
    }
}

