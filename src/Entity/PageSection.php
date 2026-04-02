<?php

namespace App\Entity;

use App\Repository\PageSectionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PageSectionRepository::class)]
class PageSection
{
    public const TYPE_TEXT_BLOC = 'text_bloc';
    public const TYPE_TWO_COLUMNS = 'two_columns';
    public const TYPE_GALLERY = 'gallery';
    public const TYPE_ACTIVITY_CAROUSEL = 'activity_carousel';
    public const TYPE_CONTACT_FORM = 'contact_form';
    public const TYPE_FULL_WIDTH_CTA = 'full_width_cta';
    public const TYPE_VIDEO = 'video';
    public const TYPE_BANNER = 'banner';
    public const TYPE_AFTER_BEFORE = 'after_before';
    public const TYPE_ITEMS = 'items';
    public const TYPE_MARQUEE = 'marquee';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'sections')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Page $page = null;

    #[ORM\Column(length: 50)]
    private ?string $sectionType = null;

    #[ORM\Column]
    private int $sortOrder = 0;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $cssClass = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $titleHtml = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $contentHtml = null;

    #[ORM\ManyToOne]
    private ?Media $image = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ctaText = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $ctaUrl = null;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $configJson = null;

    #[ORM\Column]
    private bool $isPublished = true;

    /** @var Collection<int, GalleryImage> */
    #[ORM\OneToMany(targetEntity: GalleryImage::class, mappedBy: 'section', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC'])]
    private Collection $galleryImages;

    public function __construct()
    {
        $this->galleryImages = new ArrayCollection();
    }

    public function __toString(): string
    {
        return sprintf('%s #%d', $this->sectionType, $this->sortOrder);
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

    public function getSectionType(): ?string
    {
        return $this->sectionType;
    }

    public function setSectionType(string $sectionType): static
    {
        $this->sectionType = $sectionType;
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

    public function getCssClass(): ?string
    {
        return $this->cssClass;
    }

    public function setCssClass(?string $cssClass): static
    {
        $this->cssClass = $cssClass;
        return $this;
    }

    public function getTitleHtml(): ?string
    {
        return $this->titleHtml;
    }

    public function setTitleHtml(?string $titleHtml): static
    {
        $this->titleHtml = $titleHtml;
        return $this;
    }

    public function getContentHtml(): ?string
    {
        return $this->contentHtml;
    }

    public function setContentHtml(?string $contentHtml): static
    {
        $this->contentHtml = $contentHtml;
        return $this;
    }

    public function getImage(): ?Media
    {
        return $this->image;
    }

    public function setImage(?Media $image): static
    {
        $this->image = $image;
        return $this;
    }

    public function getCtaText(): ?string
    {
        return $this->ctaText;
    }

    public function setCtaText(?string $ctaText): static
    {
        $this->ctaText = $ctaText;
        return $this;
    }

    public function getCtaUrl(): ?string
    {
        return $this->ctaUrl;
    }

    public function setCtaUrl(?string $ctaUrl): static
    {
        $this->ctaUrl = $ctaUrl;
        return $this;
    }

    public function getConfigJson(): ?array
    {
        return $this->configJson;
    }

    public function setConfigJson(?array $configJson): static
    {
        $this->configJson = $configJson;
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

    /** @return Collection<int, GalleryImage> */
    public function getGalleryImages(): Collection
    {
        return $this->galleryImages;
    }

    public function addGalleryImage(GalleryImage $galleryImage): static
    {
        if (!$this->galleryImages->contains($galleryImage)) {
            $this->galleryImages->add($galleryImage);
            $galleryImage->setSection($this);
        }
        return $this;
    }

    public function removeGalleryImage(GalleryImage $galleryImage): static
    {
        if ($this->galleryImages->removeElement($galleryImage)) {
            if ($galleryImage->getSection() === $this) {
                $galleryImage->setSection(null);
            }
        }
        return $this;
    }
}
