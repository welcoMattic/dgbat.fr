<?php

namespace App\Controller\Admin;

use App\Entity\LocationPage;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class LocationPageCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return LocationPage::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Page par ville')
            ->setEntityLabelInPlural('Pages par ville')
            ->setHelp('index', 'Chaque page combine un service et une ville. Le texte est généré automatiquement sauf si vous saisissez une description personnalisée.')
            ->setDefaultSort(['serviceCategory' => 'ASC']);
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add('serviceCategory')->add('city')->add('isPublished');
    }

    public function configureFields(string $pageName): iterable
    {
        yield AssociationField::new('serviceCategory', 'Service');
        yield AssociationField::new('city', 'Ville');
        yield TextField::new('title', 'Titre de la page')->hideOnIndex();
        yield TextareaField::new('descriptionOverride', 'Description personnalisée')
            ->setHelp('Laisser vide pour utiliser le texte automatique du service')
            ->hideOnIndex();
        yield BooleanField::new('isPublished', 'Publié');
    }
}
