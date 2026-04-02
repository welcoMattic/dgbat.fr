<?php

namespace App\Entity;

use App\Repository\LocationPageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LocationPageRepository::class)]
#[ORM\UniqueConstraint(columns: ['service_category_id', 'city_id'])]
class LocationPage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'locationPages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?ServiceCategory $serviceCategory = null;

    #[ORM\ManyToOne(inversedBy: 'locationPages')]
    #[ORM\JoinColumn(nullable: false)]
    private ?City $city = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $metaDescription = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descriptionOverride = null;

    #[ORM\Column]
    private bool $isPublished = true;

    public function __toString(): string
    {
        return sprintf('%s - %s', $this->serviceCategory, $this->city);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getServiceCategory(): ?ServiceCategory
    {
        return $this->serviceCategory;
    }

    public function setServiceCategory(?ServiceCategory $serviceCategory): static
    {
        $this->serviceCategory = $serviceCategory;
        return $this;
    }

    public function getCity(): ?City
    {
        return $this->city;
    }

    public function setCity(?City $city): static
    {
        $this->city = $city;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): static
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

    public function getDescriptionOverride(): ?string
    {
        return $this->descriptionOverride;
    }

    public function setDescriptionOverride(?string $descriptionOverride): static
    {
        $this->descriptionOverride = $descriptionOverride;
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

    public function getRenderedDescription(): string
    {
        $template = $this->descriptionOverride
            ?? $this->serviceCategory?->getDescriptionTemplate()
            ?? '';

        return str_replace(
            ['{{city}}', '{{service}}'],
            [$this->city?->getDisplayName() ?? '', $this->serviceCategory?->getDisplayName() ?? ''],
            $template
        );
    }
}
