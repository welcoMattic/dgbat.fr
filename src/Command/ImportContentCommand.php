<?php

namespace App\Command;

use App\Entity\City;
use App\Entity\LocationPage;
use App\Entity\Media;
use App\Entity\MenuItem;
use App\Entity\Page;
use App\Entity\PageSection;
use App\Entity\SeoLink;
use App\Entity\ServiceCategory;
use App\Entity\Setting;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:import-content', description: 'Import content from static HTML dump into database')]
class ImportContentCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('static-path', InputArgument::REQUIRED, 'Path to the static HTML dump (e.g. ../dgbat.fr)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $staticPath = realpath($input->getArgument('static-path'));

        if (!$staticPath || !is_dir($staticPath)) {
            $io->error('Static path not found: ' . $input->getArgument('static-path'));
            return Command::FAILURE;
        }

        $io->title('Importing content from ' . $staticPath);

        $this->importSettings($io, $staticPath);
        $this->importMedia($io, $staticPath);
        $this->importMenuItems($io, $staticPath);
        $this->importMainPages($io, $staticPath);
        $this->importLocationPages($io, $staticPath);
        $this->importSeoLinks($io, $staticPath);

        $io->success('Import completed!');
        return Command::SUCCESS;
    }

    private function importSettings(SymfonyStyle $io, string $staticPath): void
    {
        $io->section('Importing settings');

        // Extract custom CSS from any page (it's identical across all)
        $html = file_get_contents($staticPath . '/index.html');
        $customCss = $this->extractInlineStyle($html);

        $settings = [
            ['company_name', 'EURL DG BAT', 'text'],
            ['company_phone', '06 09 40 49 94', 'text'],
            ['company_email', 'mep79800@gmail.com', 'text'],
            ['primary_color', '#ffcc33', 'color'],
            ['secondary_color', '#349999', 'color'],
            ['tertiary_color', '#ff6633', 'color'],
            ['font_family', 'Roboto, sans-serif', 'text'],
            ['matomo_site_id', '4134', 'text'],
            ['matomo_url', 'https://vistalid-statistiques.fr/', 'text'],
            ['recaptcha_site_key', '6LfS61giAAAAAMondoYvh4b7YPf4TLVXXNb6rX2L', 'text'],
            ['recaptcha_secret', '', 'text'],
            ['custom_css', $customCss, 'html'],
        ];

        foreach ($settings as [$key, $value, $type]) {
            $setting = new Setting();
            $setting->setKey($key);
            $setting->setValue($value);
            $setting->setType($type);
            $this->em->persist($setting);
        }

        $this->em->flush();
        $io->info(sprintf('Imported %d settings', count($settings)));
    }

    private function importMedia(SymfonyStyle $io, string $staticPath): void
    {
        $io->section('Importing media');

        $mediaDir = $staticPath . '/uploads/media/images/cms/medias';
        if (!is_dir($mediaDir)) {
            $io->warning('Media directory not found');
            return;
        }

        $thumbDir = $mediaDir . '/thumb_/cms/medias';
        $count = 0;

        // Scan original files (not thumbnails)
        foreach (glob($mediaDir . '/*.*') as $filePath) {
            $filename = pathinfo($filePath, PATHINFO_FILENAME);
            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

            if (!in_array($extension, ['jpeg', 'jpg', 'png', 'gif', 'webp', 'mp4'])) {
                continue;
            }

            $media = new Media();
            $media->setOriginalFilename(basename($filePath));
            $media->setStoredFilename($filename);
            $media->setFileExtension($extension);
            $media->setMediaType($extension === 'mp4' ? 'video' : 'image');
            $media->setFileSize(filesize($filePath));

            if ($media->getMediaType() === 'image') {
                $size = @getimagesize($filePath);
                if ($size) {
                    $media->setWidth($size[0]);
                    $media->setHeight($size[1]);
                }
            }

            // Check which thumbnail sizes exist
            if (is_dir($thumbDir)) {
                $media->setHasPicto(file_exists($thumbDir . '/' . $filename . '_images_picto.' . $extension));
                $media->setHasSmall(file_exists($thumbDir . '/' . $filename . '_images_small.' . $extension));
                $media->setHasMedium(file_exists($thumbDir . '/' . $filename . '_images_medium.' . $extension));
                $media->setHasLarge(file_exists($thumbDir . '/' . $filename . '_images_large.' . $extension));
            }

            $this->em->persist($media);
            $count++;
        }

        $this->em->flush();
        $io->info(sprintf('Imported %d media files', $count));
    }

    private function importMenuItems(SymfonyStyle $io, string $staticPath): void
    {
        $io->section('Importing menu items');

        $html = file_get_contents($staticPath . '/index.html');
        $doc = new \DOMDocument();
        @$doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        $xpath = new \DOMXPath($doc);

        $links = $xpath->query('//ul[@class="list-unstyled components"]/li/a[@class="nav-link"]');
        $order = 0;

        foreach ($links as $link) {
            $item = new MenuItem();
            $item->setLabel(trim($link->textContent));
            // Normalize URL: remove leading relative path, ensure it starts with fr/page/
            $href = $link->getAttribute('href');
            // Strip .html extension to match live site URL pattern
            $href = preg_replace('#\.html$#', '', $href);
            $item->setUrl($href);
            $item->setSortOrder($order);

            // Extract CSS class from the parent <li>
            $li = $link->parentNode;
            $liClass = $li->getAttribute('class');
            if ($liClass) {
                $item->setCssClass(trim($liClass));
            }

            $this->em->persist($item);
            $order++;
        }

        $this->em->flush();
        $io->info(sprintf('Imported %d menu items', $order));
    }

    private function importMainPages(SymfonyStyle $io, string $staticPath): void
    {
        $io->section('Importing main pages');

        // Map of slug => [file_path, page_type]
        $pages = [
            'accueil' => ['index.html', Page::TYPE_HOMEPAGE],
            'maconnerie-couverture' => ['fr/page/maconnerie-couverture.html', Page::TYPE_SERVICE],
            'electricite' => ['fr/page/electricite.html', Page::TYPE_SERVICE],
            'plomberie' => ['fr/page/plomberie.html', Page::TYPE_SERVICE],
            'assainissement' => ['fr/page/assainissement.html', Page::TYPE_SERVICE],
            'menuiserie-plaquiste' => ['fr/page/menuiserie-plaquiste.html', Page::TYPE_SERVICE],
            'isolation' => ['fr/page/isolation.html', Page::TYPE_SERVICE],
            'amenagement-interieur' => ['fr/page/amenagement-interieur.html', Page::TYPE_SERVICE],
            'nos-realisations' => ['fr/page/nos-realisations.html', Page::TYPE_PORTFOLIO],
            'contact' => ['fr/page/contact.html', Page::TYPE_CONTACT],
            'mentions-legales' => ['fr/page/mentions-legales.html', Page::TYPE_LEGAL],
        ];

        $order = 0;
        foreach ($pages as $slug => [$filePath, $pageType]) {
            $fullPath = $staticPath . '/' . $filePath;
            if (!file_exists($fullPath)) {
                $io->warning("File not found: $filePath");
                continue;
            }

            $html = file_get_contents($fullPath);
            $doc = new \DOMDocument();
            @$doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
            $xpath = new \DOMXPath($doc);

            $page = new Page();
            $page->setSlug($slug);
            $page->setPageType($pageType);
            $page->setTitle($this->extractTitle($xpath));
            $page->setMetaDescription($this->extractMeta($xpath, 'description'));
            $page->setMetaKeywords($this->extractMeta($xpath, 'keywords'));
            $page->setBodyClass($this->extractBodyClass($xpath));
            $page->setSortOrder($order);

            // Extract content sections from <div role="main">
            $this->extractSections($doc, $xpath, $page, $filePath);

            $this->em->persist($page);
            $order++;
        }

        $this->em->flush();
        $io->info(sprintf('Imported %d main pages', count($pages)));
    }

    private function importLocationPages(SymfonyStyle $io, string $staticPath): void
    {
        $io->section('Importing location pages');

        $pageDir = $staticPath . '/fr/page';
        $categoryDirs = glob($pageDir . '/*', GLOB_ONLYDIR);

        $cities = [];
        $categories = [];
        $locationCount = 0;

        foreach ($categoryDirs as $catDir) {
            $categorySlug = basename($catDir);
            $htmlFiles = glob($catDir . '/*.html');

            if (empty($htmlFiles)) {
                continue;
            }

            // Create ServiceCategory from the first page
            $firstFile = $htmlFiles[0];
            $firstHtml = file_get_contents($firstFile);
            $firstDoc = new \DOMDocument();
            @$firstDoc->loadHTML(mb_convert_encoding($firstHtml, 'HTML-ENTITIES', 'UTF-8'));
            $firstXpath = new \DOMXPath($firstDoc);

            $firstCitySlug = pathinfo($firstFile, PATHINFO_FILENAME);
            $h1 = $firstXpath->query('//h1[@class="display-3"]');
            $h1Text = $h1->length > 0 ? trim($h1->item(0)->textContent) : $categorySlug;

            // Derive display name by removing city name from h1
            $cityDisplayName = $this->slugToDisplayName($firstCitySlug);
            $serviceDisplayName = trim(str_ireplace($cityDisplayName, '', $h1Text));

            // Extract description template
            $descNode = $firstXpath->query('//div[contains(@class, "informations-seo-content")]//div[contains(@class, "text-content")]/p');
            $descriptionText = '';
            if ($descNode->length > 0) {
                $descriptionText = $this->getInnerHtml($descNode->item(0));
            }

            // Replace city name with placeholder
            $descriptionTemplate = str_ireplace(
                [$cityDisplayName, $serviceDisplayName],
                ['{{city}}', '{{service}}'],
                $descriptionText
            );

            if (!isset($categories[$categorySlug])) {
                $cat = new ServiceCategory();
                $cat->setSlug($categorySlug);
                $cat->setDisplayName($serviceDisplayName);
                $cat->setDescriptionTemplate($descriptionTemplate);
                $cat->setSortOrder(count($categories));
                $this->em->persist($cat);
                $categories[$categorySlug] = $cat;
            }

            foreach ($htmlFiles as $htmlFile) {
                $citySlug = pathinfo($htmlFile, PATHINFO_FILENAME);

                if (!isset($cities[$citySlug])) {
                    $city = new City();
                    $city->setSlug($citySlug);
                    $city->setDisplayName($this->slugToDisplayName($citySlug));
                    $city->setSortOrder(count($cities));
                    $this->em->persist($city);
                    $cities[$citySlug] = $city;
                }

                $locHtml = file_get_contents($htmlFile);
                $locDoc = new \DOMDocument();
                @$locDoc->loadHTML(mb_convert_encoding($locHtml, 'HTML-ENTITIES', 'UTF-8'));
                $locXpath = new \DOMXPath($locDoc);

                $locPage = new LocationPage();
                $locPage->setServiceCategory($categories[$categorySlug]);
                $locPage->setCity($cities[$citySlug]);
                $locPage->setTitle($this->extractTitle($locXpath));
                $locPage->setMetaDescription($this->extractMeta($locXpath, 'description'));
                $this->em->persist($locPage);
                $locationCount++;
            }
        }

        $this->em->flush();
        $io->info(sprintf('Imported %d service categories, %d cities, %d location pages',
            count($categories), count($cities), $locationCount));
    }

    private function importSeoLinks(SymfonyStyle $io, string $staticPath): void
    {
        $io->section('Importing SEO links');

        $html = file_get_contents($staticPath . '/index.html');
        $doc = new \DOMDocument();
        @$doc->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        $xpath = new \DOMXPath($doc);

        $links = $xpath->query('//div[@id="frequently_searched"]/a');
        $catRepo = $this->em->getRepository(ServiceCategory::class);
        $cityRepo = $this->em->getRepository(City::class);
        $order = 0;

        foreach ($links as $link) {
            $label = trim($link->textContent, " -\t\n\r");
            $href = $link->getAttribute('href');

            // Parse href to extract category and city slugs
            // Format: fr/page/{category}/{city}.html
            if (preg_match('#(?:fr/page/)?([a-z0-9\-]+)/([a-z0-9\-]+?)(?:\.html)?$#', $href, $matches)) {
                $catSlug = $matches[1];
                $citySlug = $matches[2];

                $seoLink = new SeoLink();
                $seoLink->setLabel($label);
                $seoLink->setServiceCategory($catRepo->findOneBy(['slug' => $catSlug]));
                $seoLink->setCity($cityRepo->findOneBy(['slug' => $citySlug]));
                $seoLink->setSortOrder($order);
                $this->em->persist($seoLink);
                $order++;
            }
        }

        $this->em->flush();
        $io->info(sprintf('Imported %d SEO links', $order));
    }

    // --- Helper methods ---

    private function extractInlineStyle(string $html): string
    {
        if (preg_match('#<style>\s*(.+?)\s*</style>#s', $html, $m)) {
            return trim($m[1]);
        }
        return '';
    }

    private function extractTitle(\DOMXPath $xpath): string
    {
        $nodes = $xpath->query('//title');
        return $nodes->length > 0 ? trim($nodes->item(0)->textContent) : '';
    }

    private function extractMeta(\DOMXPath $xpath, string $name): string
    {
        $nodes = $xpath->query("//meta[@name='$name']");
        return $nodes->length > 0 ? ($nodes->item(0)->getAttribute('content') ?? '') : '';
    }

    private function extractBodyClass(\DOMXPath $xpath): string
    {
        $nodes = $xpath->query('//body');
        if ($nodes->length > 0) {
            $class = $nodes->item(0)->getAttribute('class');
            // Remove the common container classes, keep the page-specific one
            $class = str_replace(['container-fluid', 'row'], '', $class);
            return trim($class);
        }
        return '';
    }

    private function extractSections(\DOMDocument $doc, \DOMXPath $xpath, Page $page, string $filePath): void
    {
        // Find the main content wrapper: the <div> right after the hamburger button
        // Strategy: find all direct children of the content div that are section-like
        $contentDiv = $xpath->query('//div[@role="main"]//div/div');

        if ($contentDiv->length === 0) {
            return;
        }

        // Get the container div that holds all sections
        // In the HTML structure: <div role="main"> > <div class="container-fluid"> > <div> > [sections]
        $mainDiv = $xpath->query('//div[@role="main"]/div[@class="container-fluid"]/div');
        if ($mainDiv->length === 0) {
            return;
        }

        $wrapper = $mainDiv->item(0);
        $order = 0;

        foreach ($wrapper->childNodes as $node) {
            if ($node->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }

            $sectionHtml = $doc->saveHTML($node);
            if (empty(trim($sectionHtml))) {
                continue;
            }

            // Convert relative paths to absolute
            $sectionHtml = $this->convertRelativePaths($sectionHtml, $filePath);

            // Detect section type from CSS classes
            $class = $node->getAttribute('class') ?? '';
            $sectionType = $this->detectSectionType($class);

            $section = new PageSection();
            $section->setPage($page);
            $section->setSectionType($sectionType);
            $section->setContentHtml($sectionHtml);
            $section->setCssClass($class);
            $section->setSortOrder($order);

            $page->addSection($section);
            $order++;
        }
    }

    private function detectSectionType(string $cssClass): string
    {
        return match (true) {
            str_contains($cssClass, 'video-container') || str_contains($cssClass, 'video') => PageSection::TYPE_VIDEO,
            str_contains($cssClass, 'banner-content') => PageSection::TYPE_BANNER,
            str_contains($cssClass, 'two-columns-content') => PageSection::TYPE_TWO_COLUMNS,
            str_contains($cssClass, 'gallery-content') || str_contains($cssClass, 'gallery') => PageSection::TYPE_GALLERY,
            str_contains($cssClass, 'activity-content') => PageSection::TYPE_ACTIVITY_CAROUSEL,
            str_contains($cssClass, 'form-contact-content') || str_contains($cssClass, 'contact') => PageSection::TYPE_CONTACT_FORM,
            str_contains($cssClass, 'after-before-content') => PageSection::TYPE_AFTER_BEFORE,
            str_contains($cssClass, 'items-content') => PageSection::TYPE_ITEMS,
            str_contains($cssClass, 'marquee') => PageSection::TYPE_MARQUEE,
            str_contains($cssClass, 'text-bloc-content') || str_contains($cssClass, 'titre') => PageSection::TYPE_TEXT_BLOC,
            default => PageSection::TYPE_TEXT_BLOC,
        };
    }

    private function convertRelativePaths(string $html, string $filePath): string
    {
        // Determine depth from root: index.html = 0, fr/page/x.html = 2, fr/page/cat/city.html = 3
        $depth = substr_count($filePath, '/');

        // Build the relative prefix that appears in the HTML
        $prefix = str_repeat('../', $depth);

        if ($prefix) {
            // Replace relative paths with absolute
            $html = str_replace($prefix, '/', $html);
        }

        // Also handle paths without ../ prefix (for root-level files like index.html)
        // Convert src="uploads/... to src="/uploads/...
        $html = preg_replace('#(src|href)="(?!https?://|/|\#|mailto:)#', '$1="/', $html);

        // Strip .html from internal page links (fr/page/xxx.html → fr/page/xxx)
        $html = preg_replace('#(href="/fr/page/[^"]+?)\.html"#', '$1"', $html);

        return $html;
    }

    private function slugToDisplayName(string $slug): string
    {
        // Known city name mappings
        $map = [
            'celles-sur-belle' => 'Celles-sur-Belle',
            'niort' => 'Niort',
            'saint-maixent-l-ecole' => "Saint-Maixent-l'École",
            'chauray' => 'Chauray',
            'chatelaillon-plage' => 'Châtelaillon-Plage',
            'vouille' => 'Vouillé',
            'la-rochelle' => 'La rochelle',
            'puilboreau' => 'Puilboreau',
            'angoulins' => 'Angoulins',
            'fouras' => 'Fouras',
        ];

        return $map[$slug] ?? ucfirst(str_replace('-', ' ', $slug));
    }

    private function getInnerHtml(\DOMNode $node): string
    {
        $innerHTML = '';
        foreach ($node->childNodes as $child) {
            $innerHTML .= $node->ownerDocument->saveHTML($child);
        }
        return $innerHTML;
    }
}
