<?php

namespace App\Controller\Admin;

use App\Entity\Page;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class PageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Page::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Page')
            ->setEntityLabelInPlural('Pages')
            ->setDefaultSort(['sortOrder' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('title', 'Titre');
        yield TextField::new('pageType', 'Type')->onlyOnIndex();
        yield TextareaField::new('metaDescription', 'Description pour Google')
            ->setHelp('Cette description apparaît dans les résultats de recherche Google')
            ->hideOnIndex();
        yield AssociationField::new('bannerImage', 'Image bannière')->hideOnIndex();
        yield BooleanField::new('isPublished', 'Publié');
        yield AssociationField::new('sections', 'Blocs de contenu')
            ->onlyOnIndex()
            ->setTemplatePath('admin/field/sections_link.html.twig');
    }
}
