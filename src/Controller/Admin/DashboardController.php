<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem as EaMenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);

        return $this->redirect($adminUrlGenerator->setController(PageCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('EURL DG BAT')
            ->setFaviconPath('/uploads/media/images/cms/medias/640ef949ee9456dad9fd55fadff854aeea8781dc.png')
            ->setLocales(['fr']);
    }

    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addCssFile('styles/admin.css');
    }

    public function configureMenuItems(): iterable
    {
        yield EaMenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');

        yield EaMenuItem::section('Contenu');
        yield EaMenuItem::linkTo(PageCrudController::class, 'Pages', 'fa fa-file-alt');
        yield EaMenuItem::linkTo(PageSectionCrudController::class, 'Blocs de contenu', 'fa fa-puzzle-piece');

        yield EaMenuItem::section('Pages locales');
        yield EaMenuItem::linkTo(ServiceCategoryCrudController::class, 'Services', 'fa fa-tags');
        yield EaMenuItem::linkTo(CityCrudController::class, 'Villes', 'fa fa-map-marker-alt');
        yield EaMenuItem::linkTo(LocationPageCrudController::class, 'Pages par ville', 'fa fa-map');

        yield EaMenuItem::section('Médias');
        yield EaMenuItem::linkTo(MediaCrudController::class, 'Médiathèque', 'fa fa-images');

        yield EaMenuItem::section('Navigation');
        yield EaMenuItem::linkTo(MenuItemCrudController::class, 'Menu', 'fa fa-bars');
        yield EaMenuItem::linkTo(SeoLinkCrudController::class, 'Recherches fréquentes', 'fa fa-link');

        yield EaMenuItem::section('Communication');
        yield EaMenuItem::linkTo(ContactSubmissionCrudController::class, 'Messages', 'fa fa-envelope');

        yield EaMenuItem::section('Configuration');
        yield EaMenuItem::linkToRoute('Paramètres', 'fa fa-cog', 'admin_settings');

        yield EaMenuItem::section();
        yield EaMenuItem::linkToUrl('Voir le site', 'fa fa-external-link-alt', '/');
        yield EaMenuItem::linkToLogout('Déconnexion', 'fa fa-sign-out-alt');
    }
}
