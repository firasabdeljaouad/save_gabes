<?php

namespace App\Controller;

use App\Repository\DonationRepository;
use App\Repository\PollutionSourceRepository;
use App\Repository\UserRepository;
use App\Repository\VolunteerRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        VolunteerRepository $volunteerRepository,
        DonationRepository $donationRepository,
        PollutionSourceRepository $pollutionSourceRepository,
        UserRepository $userRepository,
    ): Response {
        $stats = [
            'volunteers' => $volunteerRepository->count([]),
            'donations' => $donationRepository->count([]),
            'pollution_sources' => $pollutionSourceRepository->count([]),
            'active_users' => $userRepository->count(['status' => 'active']),
        ];

        $recentSources = $pollutionSourceRepository->findBy([], ['reportedAt' => 'DESC'], 3);

        return $this->render('home/index.html.twig', [
            'stats' => $stats,
            'recentSources' => $recentSources,
        ]);
    }
}

