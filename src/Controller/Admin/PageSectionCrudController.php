<?php

namespace App\Controller\Admin;

use App\Entity\PageSection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;

class PageSectionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return PageSection::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Bloc de contenu')
            ->setEntityLabelInPlural('Blocs de contenu')
            ->setDefaultSort(['page' => 'ASC', 'sortOrder' => 'ASC'])
            ->setHelp('index', 'Chaque page est composée de blocs de contenu. Modifiez le texte et les images de chaque bloc ici.');
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add('page');
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('page', 'Page')
            ->onlyOnIndex();
        yield TextEditorField::new('contentHtml', 'Contenu')
            ->setNumOfRows(30)
            ->hideOnIndex();
        yield BooleanField::new('isPublished', 'Visible');
    }
}
