<?php

namespace App\Controller\Admin;

use App\Repository\DonationRepository;
use App\Repository\PollutionSourceRepository;
use App\Repository\UserRepository;
use App\Repository\VolunteerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin', name: 'admin_')]
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractController
{
    #[Route('', name: 'dashboard')]
    public function index(
        UserRepository $userRepository,
        VolunteerRepository $volunteerRepository,
        DonationRepository $donationRepository,
        PollutionSourceRepository $pollutionSourceRepository,
    ): Response {
        // Get statistics by role
        $roleStats = [
            'admin' => $userRepository->countByRole('ROLE_ADMIN'),
            'benevole' => $userRepository->countByRole('ROLE_BENEVOLE'),
            'donateur' => $userRepository->countByRole('ROLE_DONATEUR'),
            'user' => $userRepository->countByRole('ROLE_USER'),
        ];

        return $this->render('admin/dashboard/index.html.twig', [
            'userCount' => $userRepository->count([]),
            'volunteerCount' => $volunteerRepository->count([]),
            'donationCount' => $donationRepository->count([]),
            'pollutionCount' => $pollutionSourceRepository->count([]),
            'latestUsers' => $userRepository->findBy([], ['createdAt' => 'DESC'], 5),
            'roleStats' => $roleStats,
        ]);
    }
}

