<?php

namespace App\Entity;

use App\Repository\GalleryImageRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GalleryImageRepository::class)]
class GalleryImage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'galleryImages')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?PageSection $section = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Media $media = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $lightboxGroup = null;

    #[ORM\Column(length: 20)]
    private string $galleryType = 'type-2';

    #[ORM\Column]
    private int $sortOrder = 0;

    public function __toString(): string
    {
        return $this->media ? (string) $this->media : 'Image';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSection(): ?PageSection
    {
        return $this->section;
    }

    public function setSection(?PageSection $section): static
    {
        $this->section = $section;
        return $this;
    }

    public function getMedia(): ?Media
    {
        return $this->media;
    }

    public function setMedia(?Media $media): static
    {
        $this->media = $media;
        return $this;
    }

    public function getLightboxGroup(): ?string
    {
        return $this->lightboxGroup;
    }

    public function setLightboxGroup(?string $lightboxGroup): static
    {
        $this->lightboxGroup = $lightboxGroup;
        return $this;
    }

    public function getGalleryType(): string
    {
        return $this->galleryType;
    }

    public function setGalleryType(string $galleryType): static
    {
        $this->galleryType = $galleryType;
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
}
