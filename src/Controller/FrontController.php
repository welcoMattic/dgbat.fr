<?php

namespace App\Controller;

use App\Entity\Page;
use App\Repository\LocationPageRepository;
use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

class FrontController extends AbstractController
{
    public function __construct(
        private readonly PageRepository $pageRepository,
        private readonly LocationPageRepository $locationPageRepository,
    ) {
    }

    #[Route('/', name: 'front_home')]
    #[Route('/fr/page/accueil', name: 'front_home_accueil')]
    public function home(): Response
    {
        $page = $this->pageRepository->findOneBy(['slug' => 'accueil', 'isPublished' => true]);

        if (!$page) {
            throw $this->createNotFoundException('Page not found');
        }

        return $this->render('front/home.twig', [
            'page' => $page,
            'page_title' => $page->getTitle(),
            'meta_description' => $page->getMetaDescription(),
            'meta_keywords' => $page->getMetaKeywords(),
        ]);
    }

    #[Route('/fr/page/{slug}', name: 'front_page', requirements: ['slug' => '[a-z0-9\-]+'])]
    public function page(string $slug): Response
    {
        $page = $this->pageRepository->findOneBy(['slug' => $slug, 'isPublished' => true]);

        if (!$page) {
            throw $this->createNotFoundException('Page not found');
        }

        $template = match ($page->getPageType()) {
            Page::TYPE_PORTFOLIO => 'front/portfolio.twig',
            Page::TYPE_CONTACT => 'front/contact.twig',
            Page::TYPE_LEGAL => 'front/legal.twig',
            Page::TYPE_HOMEPAGE => 'front/home.twig',
            default => 'front/service.twig',
        };

        return $this->render($template, [
            'page' => $page,
            'page_title' => $page->getTitle(),
            'meta_description' => $page->getMetaDescription(),
            'meta_keywords' => $page->getMetaKeywords(),
        ]);
    }

    #[Route('/fr/page/{category}/{city}', name: 'front_location', requirements: ['category' => '[a-z0-9\-]+', 'city' => '[a-z0-9\-]+'])]
    public function location(string $category, string $city): Response
    {
        $locationPage = $this->locationPageRepository->findByServiceAndCity($category, $city);

        if (!$locationPage || !$locationPage->isPublished()) {
            throw $this->createNotFoundException('Page not found');
        }

        // Generate simple math captcha
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        $numbers = ['zéro', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf'];

        return $this->render('front/location.twig', [
            'location' => $locationPage,
            'page_title' => $locationPage->getTitle(),
            'meta_description' => $locationPage->getMetaDescription(),
            'captcha_question' => sprintf('%s plus %s', $numbers[$a], $numbers[$b]),
            'captcha_answer' => $a + $b,
        ]);
    }
}
