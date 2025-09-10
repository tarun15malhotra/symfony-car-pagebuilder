<?php

namespace App\DataFixtures;

use App\Entity\Page;
use App\Entity\PageBlock;
use App\Entity\PageVersion;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create Admin User
        $admin = new User();
        $admin->setEmail('admin@carpagebuilder.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('User');
        $admin->setRoles(['ROLE_ADMIN']);
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedPassword);
        $manager->persist($admin);


        $admin = new User();
        $admin->setEmail('admin@gmail.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('User');
        $admin->setRoles(['ROLE_ADMIN']);
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin@gmail.com');
        $admin->setPassword($hashedPassword);
        $manager->persist($admin);

        // Create Editor User
        $editor = new User();
        $editor->setEmail('editor@carpagebuilder.com');
        $editor->setFirstName('Editor');
        $editor->setLastName('User');
        $editor->setRoles(['ROLE_EDITOR']);
        $hashedPassword = $this->passwordHasher->hashPassword($editor, 'editor123');
        $editor->setPassword($hashedPassword);
        $manager->persist($editor);

        // Create Regular User
        $user = new User();
        $user->setEmail('user@carpagebuilder.com');
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setRoles(['ROLE_USER']);
        $hashedPassword = $this->passwordHasher->hashPassword($user, 'user123');
        $user->setPassword($hashedPassword);
        $manager->persist($user);

        // Create Homepage
        $homepage = new Page();
        $homepage->setTitle('Luxury Car Showroom');
        $homepage->setSlug('home');
        $homepage->setStatus(Page::STATUS_PUBLISHED);
        $homepage->setMetaDescription('Welcome to our premium car showroom featuring the finest luxury vehicles');
        $homepage->setMetaKeywords('luxury cars, premium vehicles, car showroom, sports cars');
        $homepage->setAuthor($admin);
        $homepage->setPublishedAt(new \DateTimeImmutable());
        $homepage->setCurrentVersion(1);
        $manager->persist($homepage);

        // Add blocks to homepage
        $this->addHomepageBlocks($homepage, $manager);

        // Create About Page
        $aboutPage = new Page();
        $aboutPage->setTitle('About Our Car Dealership');
        $aboutPage->setSlug('about');
        $aboutPage->setStatus(Page::STATUS_PUBLISHED);
        $aboutPage->setMetaDescription('Learn about our 25 years of excellence in luxury car sales and service');
        $aboutPage->setMetaKeywords('about us, car dealership, luxury cars, history');
        $aboutPage->setAuthor($admin);
        $aboutPage->setPublishedAt(new \DateTimeImmutable('-1 day'));
        $aboutPage->setCurrentVersion(1);
        $manager->persist($aboutPage);

        // Add blocks to about page
        $this->addAboutPageBlocks($aboutPage, $manager);

        // Create Gallery Page
        $galleryPage = new Page();
        $galleryPage->setTitle('Car Gallery');
        $galleryPage->setSlug('gallery');
        $galleryPage->setStatus(Page::STATUS_PUBLISHED);
        $galleryPage->setMetaDescription('Browse our extensive collection of luxury and sports cars');
        $galleryPage->setMetaKeywords('car gallery, luxury cars, sports cars, vehicle showcase');
        $galleryPage->setAuthor($editor);
        $galleryPage->setPublishedAt(new \DateTimeImmutable('-2 days'));
        $galleryPage->setCurrentVersion(1);
        $manager->persist($galleryPage);

        // Add blocks to gallery page
        $this->addGalleryPageBlocks($galleryPage, $manager);

        // Create Contact Page
        $contactPage = new Page();
        $contactPage->setTitle('Contact Us');
        $contactPage->setSlug('contact');
        $contactPage->setStatus(Page::STATUS_PUBLISHED);
        $contactPage->setMetaDescription('Get in touch with our team for test drives and inquiries');
        $contactPage->setMetaKeywords('contact, test drive, car inquiry, dealership location');
        $contactPage->setAuthor($editor);
        $contactPage->setPublishedAt(new \DateTimeImmutable('-3 days'));
        $contactPage->setCurrentVersion(1);
        $manager->persist($contactPage);

        // Add blocks to contact page
        $this->addContactPageBlocks($contactPage, $manager);

        // Create Draft Page
        $draftPage = new Page();
        $draftPage->setTitle('Upcoming Models 2025');
        $draftPage->setSlug('upcoming-models-2025');
        $draftPage->setStatus(Page::STATUS_DRAFT);
        $draftPage->setMetaDescription('Preview the exciting new models coming in 2025');
        $draftPage->setMetaKeywords('2025 cars, upcoming models, new releases');
        $draftPage->setAuthor($editor);
        $draftPage->setCurrentVersion(1);
        $manager->persist($draftPage);

        // Create page versions for tracking
        $this->createPageVersions($homepage, $manager, $admin);
        $this->createPageVersions($aboutPage, $manager, $admin);
        $this->createPageVersions($galleryPage, $manager, $editor);
        $this->createPageVersions($contactPage, $manager, $editor);

        $manager->flush();
    }

    private function addHomepageBlocks(Page $page, ObjectManager $manager): void
    {
        // Header Block
        $header = new PageBlock();
        $header->setPage($page);
        $header->setBlockType('header');
        $header->setPosition(0);
        $header->setIsVisible(true);
        $header->setBlockData([
            'brandName' => 'Luxury Car Showroom',
            'links' => [
                ['label' => 'Home', 'url' => '/'],
                ['label' => 'Gallery', 'url' => '/gallery'],
                ['label' => 'About', 'url' => '/about'],
                ['label' => 'Contact', 'url' => '/contact']
            ]
        ]);
        $manager->persist($header);

        // Hero Banner Block
        $hero = new PageBlock();
        $hero->setPage($page);
        $hero->setBlockType('hero_banner');
        $hero->setPosition(1);
        $hero->setIsVisible(true);
        $hero->setBlockData([
            'title' => 'Welcome to Luxury Car Showroom',
            'subtitle' => 'Experience the finest collection of premium vehicles',
            'backgroundImage' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=1920&h=1080&fit=crop',
            'buttonText' => 'Browse Collection',
            'buttonLink' => '#gallery',
            'height' => 600,
            'overlayOpacity' => 0.4
        ]);
        $manager->persist($hero);

        // Gallery Block
        $gallery = new PageBlock();
        $gallery->setPage($page);
        $gallery->setBlockType('gallery');
        $gallery->setPosition(2);
        $gallery->setIsVisible(true);
        $gallery->setBlockData([
            'title' => 'Featured Vehicles',
            'subtitle' => 'Our handpicked selection of premium cars',
            'images' => [
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1542362567-b07e54358753?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1555652736-e92021d28a10?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&h=600&fit=crop'
            ]
        ]);
        $manager->persist($gallery);

        // Newsletter Block
        $newsletter = new PageBlock();
        $newsletter->setPage($page);
        $newsletter->setBlockType('newsletter_form');
        $newsletter->setPosition(3);
        $newsletter->setIsVisible(true);
        $newsletter->setBlockData([
            'title' => 'Stay Updated',
            'description' => 'Get exclusive offers and updates on new arrivals',
            'buttonText' => 'Subscribe Now'
        ]);
        $manager->persist($newsletter);

        // Footer Block
        $footer = new PageBlock();
        $footer->setPage($page);
        $footer->setBlockType('footer');
        $footer->setPosition(4);
        $footer->setIsVisible(true);
        $footer->setBlockData([
            'companyName' => 'Luxury Car Showroom',
            'companyDescription' => 'Your trusted partner for premium vehicles since 1998',
            'phone' => '+1 (555) 123-4567',
            'email' => 'info@luxurycarshowroom.com',
            'address' => '123 Luxury Lane, Premium City, PC 12345'
        ]);
        $manager->persist($footer);
    }

    private function addAboutPageBlocks(Page $page, ObjectManager $manager): void
    {
        // Header
        $header = new PageBlock();
        $header->setPage($page);
        $header->setBlockType('header');
        $header->setPosition(0);
        $header->setIsVisible(true);
        $header->setBlockData([
            'brandName' => 'Luxury Car Showroom'
        ]);
        $manager->persist($header);

        // Hero Banner
        $hero = new PageBlock();
        $hero->setPage($page);
        $hero->setBlockType('hero_banner');
        $hero->setPosition(1);
        $hero->setIsVisible(true);
        $hero->setBlockData([
            'title' => 'About Our Dealership',
            'subtitle' => '25 Years of Excellence in Automotive',
            'backgroundImage' => 'https://images.unsplash.com/photo-1486496146582-9ffcd0b2b2b7?w=1920&h=1080&fit=crop',
            'height' => 400
        ]);
        $manager->persist($hero);

        // Text Block
        $text = new PageBlock();
        $text->setPage($page);
        $text->setBlockType('text');
        $text->setPosition(2);
        $text->setIsVisible(true);
        $text->setBlockData([
            'title' => 'Our Story',
            'content' => '<p>For over 25 years, Luxury Car Showroom has been the premier destination for automotive enthusiasts seeking the finest vehicles. Our commitment to excellence, customer service, and passion for automobiles has made us the trusted choice for discerning car buyers.</p><p>We specialize in luxury and high-performance vehicles, offering an unparalleled selection of the world\'s most prestigious automotive brands. Our experienced team is dedicated to helping you find the perfect vehicle that matches your lifestyle and preferences.</p>'
        ]);
        $manager->persist($text);

        // Footer
        $footer = new PageBlock();
        $footer->setPage($page);
        $footer->setBlockType('footer');
        $footer->setPosition(3);
        $footer->setIsVisible(true);
        $footer->setBlockData([
            'companyName' => 'Luxury Car Showroom'
        ]);
        $manager->persist($footer);
    }

    private function addGalleryPageBlocks(Page $page, ObjectManager $manager): void
    {
        // Header
        $header = new PageBlock();
        $header->setPage($page);
        $header->setBlockType('header');
        $header->setPosition(0);
        $header->setIsVisible(true);
        $header->setBlockData([
            'brandName' => 'Luxury Car Showroom'
        ]);
        $manager->persist($header);

        // Main Gallery
        $gallery = new PageBlock();
        $gallery->setPage($page);
        $gallery->setBlockType('gallery');
        $gallery->setPosition(1);
        $gallery->setIsVisible(true);
        $gallery->setBlockData([
            'title' => 'Our Complete Collection',
            'subtitle' => 'Browse through our extensive inventory',
            'images' => [
                'https://images.unsplash.com/photo-1563720360172-67b8f3dce741?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1514316454349-750a7fd3da3a?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1525609004556-c46c7d6cf023?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1546614042-7df3c24c9e5d?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1553440569-bcc63803a83d?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1541348263662-e068662d82af?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?w=800&h=600&fit=crop',
                'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?w=800&h=600&fit=crop'
            ]
        ]);
        $manager->persist($gallery);

        // Call to Action Button
        $button = new PageBlock();
        $button->setPage($page);
        $button->setBlockType('button');
        $button->setPosition(2);
        $button->setIsVisible(true);
        $button->setBlockData([
            'text' => 'Schedule a Test Drive',
            'link' => '/contact',
            'style' => 'primary',
            'size' => 'lg',
            'alignment' => 'center'
        ]);
        $manager->persist($button);

        // Footer
        $footer = new PageBlock();
        $footer->setPage($page);
        $footer->setBlockType('footer');
        $footer->setPosition(3);
        $footer->setIsVisible(true);
        $footer->setBlockData([
            'companyName' => 'Luxury Car Showroom'
        ]);
        $manager->persist($footer);
    }

    private function addContactPageBlocks(Page $page, ObjectManager $manager): void
    {
        // Header
        $header = new PageBlock();
        $header->setPage($page);
        $header->setBlockType('header');
        $header->setPosition(0);
        $header->setIsVisible(true);
        $header->setBlockData([
            'brandName' => 'Luxury Car Showroom'
        ]);
        $manager->persist($header);

        // Contact Form
        $contactForm = new PageBlock();
        $contactForm->setPage($page);
        $contactForm->setBlockType('contact_form');
        $contactForm->setPosition(1);
        $contactForm->setIsVisible(true);
        $contactForm->setBlockData([
            'title' => 'Get in Touch',
            'description' => 'Have questions? We\'re here to help!',
            'buttonText' => 'Send Message'
        ]);
        $manager->persist($contactForm);

        // Demo Request Form
        $demoForm = new PageBlock();
        $demoForm->setPage($page);
        $demoForm->setBlockType('demo_request_form');
        $demoForm->setPosition(2);
        $demoForm->setIsVisible(true);
        $demoForm->setBlockData([
            'title' => 'Schedule a Test Drive',
            'description' => 'Experience the thrill of our premium vehicles',
            'buttonText' => 'Book Your Test Drive',
            'carModels' => ['BMW M5', 'Mercedes S-Class', 'Porsche 911', 'Audi RS7', 'Tesla Model S']
        ]);
        $manager->persist($demoForm);

        // Footer
        $footer = new PageBlock();
        $footer->setPage($page);
        $footer->setBlockType('footer');
        $footer->setPosition(3);
        $footer->setIsVisible(true);
        $footer->setBlockData([
            'companyName' => 'Luxury Car Showroom',
            'phone' => '+1 (555) 123-4567',
            'email' => 'info@luxurycarshowroom.com',
            'address' => '123 Luxury Lane, Premium City, PC 12345'
        ]);
        $manager->persist($footer);
    }

    private function createPageVersions(Page $page, ObjectManager $manager, User $user): void
    {
        $version = new PageVersion();
        $version->setPage($page);
        $version->setVersion(1);
        $version->setTitle($page->getTitle());
        $version->setSlug($page->getSlug());
        $version->setMetaDescription($page->getMetaDescription());
        $version->setMetaKeywords($page->getMetaKeywords());
        $version->setCreatedBy($user);
        $version->setChangeNote('Initial version');
        
        // Store blocks data in version
        $blocksData = [];
        foreach ($page->getPageBlocks() as $block) {
            $blocksData[] = [
                'type' => $block->getBlockType(),
                'data' => $block->getBlockData(),
                'position' => $block->getPosition(),
                'isVisible' => $block->isVisible()
            ];
        }
        $version->setContent($blocksData);
        
        $manager->persist($version);
    }
}
