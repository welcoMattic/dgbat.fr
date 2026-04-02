<?php

namespace App\Entity;

use App\Repository\PageRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PageRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Page
{
    public const TYPE_HOMEPAGE = 'homepage';
    public const TYPE_SERVICE = 'service';
    public const TYPE_PORTFOLIO = 'portfolio';
    public const TYPE_CONTACT = 'contact';
    public const TYPE_LEGAL = 'legal';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(length: 50)]
    private ?string $pageType = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $metaDescription = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $metaKeywords = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bodyClass = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $bannerHtml = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bannerCtaText = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $bannerCtaUrl = null;

    #[ORM\ManyToOne]
    private ?Media $bannerImage = null;

    #[ORM\Column]
    private int $sortOrder = 0;

    #[ORM\Column]
    private bool $isPublished = true;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;

    /** @var Collection<int, PageSection> */
    #[ORM\OneToMany(targetEntity: PageSection::class, mappedBy: 'page', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC'])]
    private Collection $sections;

    public function __construct()
    {
        $this->sections = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function __toString(): string
    {
        return $this->title ?? '';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }

    public function getPageType(): ?string
    {
        return $this->pageType;
    }

    public function setPageType(string $pageType): static
    {
        $this->pageType = $pageType;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getMetaDescription(): ?string
    {
        return $this->metaDescription;
    }

    public function setMetaDescription(?string $metaDescription): static
    {
        $this->metaDescription = $metaDescription;
        return $this;
    }

    public function getMetaKeywords(): ?string
    {
        return $this->metaKeywords;
    }

    public function setMetaKeywords(?string $metaKeywords): static
    {
        $this->metaKeywords = $metaKeywords;
        return $this;
    }

    public function getBodyClass(): ?string
    {
        return $this->bodyClass;
    }

    public function setBodyClass(?string $bodyClass): static
    {
        $this->bodyClass = $bodyClass;
        return $this;
    }

    public function getBannerHtml(): ?string
    {
        return $this->bannerHtml;
    }

    public function setBannerHtml(?string $bannerHtml): static
    {
        $this->bannerHtml = $bannerHtml;
        return $this;
    }

    public function getBannerCtaText(): ?string
    {
        return $this->bannerCtaText;
    }

    public function setBannerCtaText(?string $bannerCtaText): static
    {
        $this->bannerCtaText = $bannerCtaText;
        return $this;
    }

    public function getBannerCtaUrl(): ?string
    {
        return $this->bannerCtaUrl;
    }

    public function setBannerCtaUrl(?string $bannerCtaUrl): static
    {
        $this->bannerCtaUrl = $bannerCtaUrl;
        return $this;
    }

    public function getBannerImage(): ?Media
    {
        return $this->bannerImage;
    }

    public function setBannerImage(?Media $bannerImage): static
    {
        $this->bannerImage = $bannerImage;
        return $this;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function setSortOrder(int $sortOrder): static
    {
        $this->sortOrder = $sortOrder;
        return $this;
    }

    public function isPublished(): bool
    {
        return $this->isPublished;
    }

    public function setIsPublished(bool $isPublished): static
    {
        $this->isPublished = $isPublished;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /** @return Collection<int, PageSection> */
    public function getSections(): Collection
    {
        return $this->sections;
    }

    public function addSection(PageSection $section): static
    {
        if (!$this->sections->contains($section)) {
            $this->sections->add($section);
            $section->setPage($this);
        }
        return $this;
    }

    public function removeSection(PageSection $section): static
    {
        if ($this->sections->removeElement($section)) {
            if ($section->getPage() === $this) {
                $section->setPage(null);
            }
        }
        return $this;
    }
}
