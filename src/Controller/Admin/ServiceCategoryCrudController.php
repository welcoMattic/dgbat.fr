<?php

namespace App\Controller\Admin;

use App\Entity\ServiceCategory;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ServiceCategoryCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ServiceCategory::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Service')
            ->setEntityLabelInPlural('Services')
            ->setDefaultSort(['sortOrder' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('displayName', 'Nom du service');
        yield TextareaField::new('descriptionTemplate', 'Texte de description')
            ->setHelp('Utilisez <strong>{{city}}</strong> pour insérer le nom de la ville et <strong>{{service}}</strong> pour le nom du service automatiquement.')
            ->hideOnIndex();
        yield AssociationField::new('bannerImage', 'Image de couverture')->hideOnIndex();
        yield AssociationField::new('sidebarImage', 'Image latérale')->hideOnIndex();
        yield BooleanField::new('isPublished', 'Publié');
        yield IntegerField::new('locationPages.count', 'Villes couvertes')->onlyOnIndex();
    }
}
