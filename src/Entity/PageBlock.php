<?php

namespace App\Entity;

use App\Repository\PageBlockRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PageBlockRepository::class)]
class PageBlock
{
    public const TYPE_HEADER = 'header';
    public const TYPE_HERO_BANNER = 'hero_banner';
    public const TYPE_GALLERY = 'gallery';
    public const TYPE_FOOTER = 'footer';
    public const TYPE_CONTACT_FORM = 'contact_form';
    public const TYPE_DEMO_REQUEST_FORM = 'demo_request_form';
    public const TYPE_NEWSLETTER_FORM = 'newsletter_form';
    public const TYPE_TEXT = 'text';
    public const TYPE_IMAGE = 'image';
    public const TYPE_BUTTON = 'button';
    public const TYPE_VIDEO = 'video';
    public const TYPE_SPACER = 'spacer';
    public const TYPE_DIVIDER = 'divider';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'pageBlocks')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Page $page = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank]
    private ?string $blockType = null;

    #[ORM\Column(type: Types::JSON)]
    private array $blockData = [];

    #[ORM\Column]
    private ?int $position = 0;

    #[ORM\Column]
    private bool $isVisible = true;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $customClass = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $customId = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPage(): ?Page
    {
        return $this->page;
    }

    public function setPage(?Page $page): static
    {
        $this->page = $page;
        return $this;
    }

    public function getBlockType(): ?string
    {
        return $this->blockType;
    }

    public function setBlockType(string $blockType): static
    {
        $this->blockType = $blockType;
        return $this;
    }

    public function getBlockData(): array
    {
        return $this->blockData;
    }

    public function setBlockData(array $blockData): static
    {
        $this->blockData = $blockData;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getPosition(): ?int
    {
        return $this->position;
    }

    public function setPosition(int $position): static
    {
        $this->position = $position;
        return $this;
    }

    public function isVisible(): bool
    {
        return $this->isVisible;
    }

    public function setIsVisible(bool $isVisible): static
    {
        $this->isVisible = $isVisible;
        return $this;
    }

    public function getCustomClass(): ?string
    {
        return $this->customClass;
    }

    public function setCustomClass(?string $customClass): static
    {
        $this->customClass = $customClass;
        return $this;
    }

    public function getCustomId(): ?string
    {
        return $this->customId;
    }

    public function setCustomId(?string $customId): static
    {
        $this->customId = $customId;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    public static function getAvailableTypes(): array
    {
        return [
            self::TYPE_HEADER => 'Header',
            self::TYPE_HERO_BANNER => 'Hero Banner',
            self::TYPE_GALLERY => 'Gallery',
            self::TYPE_FOOTER => 'Footer',
            self::TYPE_CONTACT_FORM => 'Contact Form',
            self::TYPE_DEMO_REQUEST_FORM => 'Demo Request Form',
            self::TYPE_NEWSLETTER_FORM => 'Newsletter Form',
            self::TYPE_TEXT => 'Text Block',
            self::TYPE_IMAGE => 'Image',
            self::TYPE_BUTTON => 'Button',
            self::TYPE_VIDEO => 'Video',
            self::TYPE_SPACER => 'Spacer',
            self::TYPE_DIVIDER => 'Divider',
        ];
    }

    public static function getFormTypes(): array
    {
        return [
            self::TYPE_CONTACT_FORM,
            self::TYPE_DEMO_REQUEST_FORM,
            self::TYPE_NEWSLETTER_FORM,
        ];
    }

    public static function getLayoutTypes(): array
    {
        return [
            self::TYPE_HEADER,
            self::TYPE_HERO_BANNER,
            self::TYPE_GALLERY,
            self::TYPE_FOOTER,
            self::TYPE_TEXT,
            self::TYPE_IMAGE,
            self::TYPE_BUTTON,
            self::TYPE_VIDEO,
            self::TYPE_SPACER,
            self::TYPE_DIVIDER,
        ];
    }
}
