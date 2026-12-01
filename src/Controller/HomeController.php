<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ProjectRepository;
use App\Service\PortfolioProfileProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route(path: '/', name: 'app_home', methods: ['GET'])]
    public function index(
        ProjectRepository $projectRepository,
        PortfolioProfileProvider $profileProvider,
    ): Response {
        $projects = $projectRepository->findBy([], ['isFeatured' => 'DESC', 'id' => 'DESC']);
        $portfolioProfile = $profileProvider->getProfile();

        return $this->render('pages/home.html.twig', [
            'page_title' => $portfolioProfile->profile['page_title'],
            'meta_description' => $portfolioProfile->profile['meta_description'],
            'profile' => $portfolioProfile->profile,
            'kpis' => $portfolioProfile->kpis,
            'projects' => $projects,
            'projectCount' => \count($projects),
            'profile_summary' => $portfolioProfile->profile['summary'],
            'skills' => $portfolioProfile->skills,
            'experiences' => $portfolioProfile->experiences,
            'educations' => $portfolioProfile->educations,
            'certifications' => $portfolioProfile->certifications,
        ]);
    }

    #[Route(path: '/mentions-legales', name: 'app_legal', methods: ['GET'])]
    public function legal(): Response
    {
        return $this->render('pages/mentions-legales.html.twig', [
            'page_title' => 'Mentions Légales',
        ]);
    }
}
