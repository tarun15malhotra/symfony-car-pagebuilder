<?php

namespace App\Controller;

use App\Entity\Page;
use App\Repository\PageRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class FrontendController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(PageRepository $pageRepository): Response
    {
        $pages = $pageRepository->findPublished();
        
        return $this->render('frontend/index.html.twig', [
            'pages' => $pages,
        ]);
    }

    #[Route('/{slug}', name: 'app_page', requirements: ['slug' => '[a-z0-9-]+'], priority: -1)]
    public function page(string $slug, PageRepository $pageRepository): Response
    {
        $page = $pageRepository->findBySlug($slug);
        //dump($page);
        //dd($page); 
        
        if (!$page || !$page->isPublished()) {
            throw $this->createNotFoundException('Page not found');
        }
        
        return $this->render('frontend/page.html.twig', [
            'page' => $page,
            'preview' => false,
        ]);
    }
}
