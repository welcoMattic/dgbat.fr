<?php

namespace App\Entity;

use App\Repository\MediaRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MediaRepository::class)]
class Media
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $originalFilename = null;

    #[ORM\Column(length: 255)]
    private ?string $storedFilename = null;

    #[ORM\Column(length: 10)]
    private ?string $fileExtension = null;

    #[ORM\Column(length: 20)]
    private string $mediaType = 'image';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $altText = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $titleText = null;

    #[ORM\Column(nullable: true)]
    private ?int $width = null;

    #[ORM\Column(nullable: true)]
    private ?int $height = null;

    #[ORM\Column(nullable: true)]
    private ?int $fileSize = null;

    #[ORM\Column]
    private bool $hasPicto = false;

    #[ORM\Column]
    private bool $hasSmall = false;

    #[ORM\Column]
    private bool $hasMedium = false;

    #[ORM\Column]
    private bool $hasLarge = false;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function __toString(): string
    {
        return $this->originalFilename ?? $this->storedFilename ?? '';
    }

    public function getPublicPath(): string
    {
        return sprintf('/uploads/media/images/cms/medias/%s.%s', $this->storedFilename, $this->fileExtension);
    }

    public function getThumbnailPath(string $size): string
    {
        return sprintf(
            '/uploads/media/images/cms/medias/thumb_/cms/medias/%s_images_%s.%s',
            $this->storedFilename,
            $size,
            $this->fileExtension
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getOriginalFilename(): ?string
    {
        return $this->originalFilename;
    }

    public function setOriginalFilename(string $originalFilename): static
    {
        $this->originalFilename = $originalFilename;
        return $this;
    }

    public function getStoredFilename(): ?string
    {
        return $this->storedFilename;
    }

    public function setStoredFilename(string $storedFilename): static
    {
        $this->storedFilename = $storedFilename;
        return $this;
    }

    public function getFileExtension(): ?string
    {
        return $this->fileExtension;
    }

    public function setFileExtension(string $fileExtension): static
    {
        $this->fileExtension = $fileExtension;
        return $this;
    }

    public function getMediaType(): string
    {
        return $this->mediaType;
    }

    public function setMediaType(string $mediaType): static
    {
        $this->mediaType = $mediaType;
        return $this;
    }

    public function getAltText(): ?string
    {
        return $this->altText;
    }

    public function setAltText(?string $altText): static
    {
        $this->altText = $altText;
        return $this;
    }

    public function getTitleText(): ?string
    {
        return $this->titleText;
    }

    public function setTitleText(?string $titleText): static
    {
        $this->titleText = $titleText;
        return $this;
    }

    public function getWidth(): ?int
    {
        return $this->width;
    }

    public function setWidth(?int $width): static
    {
        $this->width = $width;
        return $this;
    }

    public function getHeight(): ?int
    {
        return $this->height;
    }

    public function setHeight(?int $height): static
    {
        $this->height = $height;
        return $this;
    }

    public function getFileSize(): ?int
    {
        return $this->fileSize;
    }

    public function setFileSize(?int $fileSize): static
    {
        $this->fileSize = $fileSize;
        return $this;
    }

    public function hasPicto(): bool
    {
        return $this->hasPicto;
    }

    public function setHasPicto(bool $hasPicto): static
    {
        $this->hasPicto = $hasPicto;
        return $this;
    }

    public function hasSmall(): bool
    {
        return $this->hasSmall;
    }

    public function setHasSmall(bool $hasSmall): static
    {
        $this->hasSmall = $hasSmall;
        return $this;
    }

    public function hasMedium(): bool
    {
        return $this->hasMedium;
    }

    public function setHasMedium(bool $hasMedium): static
    {
        $this->hasMedium = $hasMedium;
        return $this;
    }

    public function hasLarge(): bool
    {
        return $this->hasLarge;
    }

    public function setHasLarge(bool $hasLarge): static
    {
        $this->hasLarge = $hasLarge;
        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }
}
