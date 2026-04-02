<?php

namespace App\Twig;

use App\Repository\MenuItemRepository;
use App\Repository\SeoLinkRepository;
use App\Repository\SettingRepository;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

class GlobalVariablesExtension extends AbstractExtension implements GlobalsInterface
{
    public function __construct(
        private readonly SettingRepository $settingRepository,
        private readonly MenuItemRepository $menuItemRepository,
        private readonly SeoLinkRepository $seoLinkRepository,
    ) {
    }

    public function getGlobals(): array
    {
        try {
            return [
                'settings' => $this->settingRepository->getAll(),
                'menu_items' => $this->menuItemRepository->findRootItems(),
                'seo_links' => $this->seoLinkRepository->findBy([], ['sortOrder' => 'ASC']),
            ];
        } catch (\Exception) {
            return [
                'settings' => [],
                'menu_items' => [],
                'seo_links' => [],
            ];
        }
    }
}
