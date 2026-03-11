<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\BooleanFilter;


class ProductCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Product::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Montre')
            ->setEntityLabelInPlural('Montres')
            ->setSearchFields(['name', 'brand', 'reference'])
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setPaginatorPageSize(20);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();
        yield TextField::new('name', 'Nom');
        yield TextField::new('brand', 'Marque');
        yield ChoiceField::new('gender', 'Genre')
            ->setChoices([
                'Homme' => 'homme',
                'Femme' => 'femme',
                'Mixte' => 'mixte',
            ]);
        yield MoneyField::new('price', 'Prix')->setCurrency('EUR');
        yield MoneyField::new('discountPrice', 'Prix promo')
            ->setCurrency('EUR')
            ->hideOnIndex();
        yield IntegerField::new('stock', 'Stock');
        yield AssociationField::new('category', 'Catégorie');
        yield BooleanField::new('isActive', 'Actif');
        yield BooleanField::new('isLuxurious', 'Luxurious');
        yield BooleanField::new('isPromotion', 'Promotion');
        yield TextField::new('movement', 'Mouvement')->hideOnIndex();
        yield TextField::new('caseMaterial', 'Boîtier')->hideOnIndex();
        yield TextField::new('dialColor', 'Couleur cadran')->hideOnIndex();
        yield TextField::new('strapMaterial', 'Bracelet')->hideOnIndex();
        yield IntegerField::new('waterResistance', 'Étanchéité (m)')->hideOnIndex();
        yield TextField::new('reference', 'Référence')->hideOnIndex();
        yield TextareaField::new('description', 'Description')->hideOnIndex();
        yield CollectionField::new('images', 'Photos')
            ->hideOnIndex()
            ->setEntryType(\App\Form\ProductImageType::class)
            ->setFormTypeOption('by_reference', false);
        yield DateTimeField::new('createdAt', 'Créé le')->hideOnForm();
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(BooleanFilter::new('isActive', 'Actif'))
            ->add(BooleanFilter::new('isLuxurious', 'Luxurious'))
            ->add(BooleanFilter::new('isPromotion', 'Promotion'));
    }
}
