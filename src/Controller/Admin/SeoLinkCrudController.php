<?php

namespace App\Controller\Admin;

use App\Entity\SeoLink;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SeoLinkCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return SeoLink::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Lien')
            ->setEntityLabelInPlural('Recherches fréquentes')
            ->setHelp('index', 'Ces liens apparaissent dans le pied de page du site, dans la section "Recherches fréquentes".')
            ->setDefaultSort(['sortOrder' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('label', 'Libellé');
        yield AssociationField::new('serviceCategory', 'Service');
        yield AssociationField::new('city', 'Ville');
    }
}
