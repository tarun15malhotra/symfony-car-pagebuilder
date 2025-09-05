<?php

namespace App\Controller;

use App\Entity\Page;
use App\Entity\PageBlock;
use App\Entity\PageVersion;
use App\Form\PageType;
use App\Repository\PageRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/dashboard', name: 'admin_dashboard')]
    public function dashboard(PageRepository $pageRepository): Response
    {
        $stats = [
            'totalPages' => $pageRepository->count([]),
            'publishedPages' => $pageRepository->count(['status' => Page::STATUS_PUBLISHED]),
            'draftPages' => $pageRepository->count(['status' => Page::STATUS_DRAFT]),
            'recentPages' => $pageRepository->findRecentPages(5),
        ];

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
        ]);
    }

    #[Route('/pages', name: 'admin_pages')]
    public function pages(PageRepository $pageRepository): Response
    {
        $pages = $pageRepository->findAll();

        return $this->render('admin/pages/index.html.twig', [
            'pages' => $pages,
        ]);
    }

    #[Route('/page/new', name: 'admin_page_new')]
    public function newPage(Request $request, EntityManagerInterface $em): Response
    {
        $page = new Page();
        $form = $this->createForm(PageType::class, $page);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $page->setAuthor($this->getUser());
            $page->setUpdatedAt(new \DateTimeImmutable());

            // Create initial version
            $version = new PageVersion();
            $version->setPage($page);
            $version->setVersion(1);
            $version->setTitle($page->getTitle());
            $version->setSlug($page->getSlug());
            $version->setMetaDescription($page->getMetaDescription());
            $version->setMetaKeywords($page->getMetaKeywords());
            $version->setContent([]);
            $version->setCreatedBy($this->getUser());
            $version->setChangeNote('Initial version');

            $em->persist($page);
            $em->persist($version);
            $em->flush();

            $this->addFlash('success', 'Page created successfully!');
            return $this->redirectToRoute('admin_page_builder', ['id' => $page->getId()]);
        }

        return $this->render('admin/pages/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/page/{id}/edit', name: 'admin_page_edit')]
    public function editPage(Page $page, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(PageType::class, $page);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $page->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();

            $this->addFlash('success', 'Page updated successfully!');
            return $this->redirectToRoute('admin_pages');
        }

        return $this->render('admin/pages/edit.html.twig', [
            'form' => $form->createView(),
            'page' => $page,
        ]);
    }

    #[Route('/page/{id}/builder', name: 'admin_page_builder')]
    public function pageBuilder(Page $page): Response
    {
        return $this->render('admin/pages/builder.html.twig', [
            'page' => $page,
            'blockTypes' => PageBlock::getAvailableTypes(),
            'formTypes' => PageBlock::getFormTypes(),
            'layoutTypes' => PageBlock::getLayoutTypes(),
        ]);
    }

    #[Route('/page/{id}/blocks', name: 'admin_page_blocks', methods: ['GET'])]
    public function getPageBlocks(Page $page): JsonResponse
    {
        $blocks = [];
        foreach ($page->getPageBlocks() as $block) {
            $blocks[] = [
                'id' => $block->getId(),
                'type' => $block->getBlockType(),
                'data' => $block->getBlockData(),
                'position' => $block->getPosition(),
                'isVisible' => $block->isVisible(),
                'customClass' => $block->getCustomClass(),
                'customId' => $block->getCustomId(),
            ];
        }

        return new JsonResponse(['blocks' => $blocks]);
    }

    #[Route('/page/{id}/blocks/save', name: 'admin_page_blocks_save', methods: ['POST'])]
    public function savePageBlocks(Page $page, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        
        // Remove existing blocks
        foreach ($page->getPageBlocks() as $block) {
            $em->remove($block);
        }

        // Add new blocks
        foreach ($data['blocks'] as $position => $blockData) {
            $block = new PageBlock();
            $block->setPage($page);
            $block->setBlockType($blockData['type']);
            $block->setBlockData($blockData['data'] ?? []);
            $block->setPosition($position);
            $block->setIsVisible($blockData['isVisible'] ?? true);
            $block->setCustomClass($blockData['customClass'] ?? null);
            $block->setCustomId($blockData['customId'] ?? null);
            
            $em->persist($block);
        }

        // Update page version
        $page->incrementVersion();
        $page->setUpdatedAt(new \DateTimeImmutable());

        // Create new version record
        $version = new PageVersion();
        $version->setPage($page);
        $version->setVersion($page->getCurrentVersion());
        $version->setTitle($page->getTitle());
        $version->setSlug($page->getSlug());
        $version->setMetaDescription($page->getMetaDescription());
        $version->setMetaKeywords($page->getMetaKeywords());
        $version->setContent($data['blocks']);
        $version->setCreatedBy($this->getUser());
        $version->setChangeNote($data['changeNote'] ?? 'Updated page blocks');

        $em->persist($version);
        $em->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Page blocks saved successfully',
            'version' => $page->getCurrentVersion()
        ]);
    }

    #[Route('/page/{id}/delete', name: 'admin_page_delete', methods: ['POST'])]
    public function deletePage(Page $page, EntityManagerInterface $em): Response
    {
        $em->remove($page);
        $em->flush();

        $this->addFlash('success', 'Page deleted successfully!');
        return $this->redirectToRoute('admin_pages');
    }

    #[Route('/page/{id}/publish', name: 'admin_page_publish', methods: ['POST'])]
    public function publishPage(Page $page, EntityManagerInterface $em): JsonResponse
    {
        $page->setStatus(Page::STATUS_PUBLISHED);
        $page->setPublishedAt(new \DateTimeImmutable());
        $em->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Page published successfully'
        ]);
    }

    #[Route('/page/{id}/unpublish', name: 'admin_page_unpublish', methods: ['POST'])]
    public function unpublishPage(Page $page, EntityManagerInterface $em): JsonResponse
    {
        $page->setStatus(Page::STATUS_UNPUBLISHED);
        $em->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Page unpublished successfully'
        ]);
    }

    #[Route('/page/{id}/preview', name: 'admin_page_preview')]
    public function previewPage(Page $page): Response
    {
        return $this->render('frontend/page.html.twig', [
            'page' => $page,
            'preview' => true,
        ]);
    }

    #[Route('/page/{id}/export', name: 'admin_page_export')]
    public function exportPage(Page $page): JsonResponse
    {
        $blocks = [];
        foreach ($page->getPageBlocks() as $block) {
            $blocks[] = [
                'type' => $block->getBlockType(),
                'data' => $block->getBlockData(),
                'position' => $block->getPosition(),
                'isVisible' => $block->isVisible(),
                'customClass' => $block->getCustomClass(),
                'customId' => $block->getCustomId(),
            ];
        }

        $exportData = [
            'title' => $page->getTitle(),
            'slug' => $page->getSlug(),
            'metaDescription' => $page->getMetaDescription(),
            'metaKeywords' => $page->getMetaKeywords(),
            'blocks' => $blocks,
            'exportedAt' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            'version' => $page->getCurrentVersion(),
        ];

        return new JsonResponse($exportData);
    }

    #[Route('/page/{id}/import', name: 'admin_page_import', methods: ['POST'])]
    public function importPage(Page $page, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['blocks']) || !is_array($data['blocks'])) {
            return new JsonResponse([
                'success' => false,
                'message' => 'Invalid import data'
            ], 400);
        }

        // Update page metadata if provided
        if (isset($data['title'])) {
            $page->setTitle($data['title']);
        }
        if (isset($data['metaDescription'])) {
            $page->setMetaDescription($data['metaDescription']);
        }
        if (isset($data['metaKeywords'])) {
            $page->setMetaKeywords($data['metaKeywords']);
        }

        // Remove existing blocks
        foreach ($page->getPageBlocks() as $block) {
            $em->remove($block);
        }

        // Import new blocks
        foreach ($data['blocks'] as $blockData) {
            $block = new PageBlock();
            $block->setPage($page);
            $block->setBlockType($blockData['type']);
            $block->setBlockData($blockData['data'] ?? []);
            $block->setPosition($blockData['position'] ?? 0);
            $block->setIsVisible($blockData['isVisible'] ?? true);
            $block->setCustomClass($blockData['customClass'] ?? null);
            $block->setCustomId($blockData['customId'] ?? null);
            
            $em->persist($block);
        }

        $page->incrementVersion();
        $page->setUpdatedAt(new \DateTimeImmutable());

        $em->flush();

        return new JsonResponse([
            'success' => true,
            'message' => 'Page imported successfully'
        ]);
    }
}
