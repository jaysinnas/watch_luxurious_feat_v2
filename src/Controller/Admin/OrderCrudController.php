<?php

namespace App\Controller\Admin;

use App\Entity\Order;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;

class OrderCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Order::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Commande')
            ->setEntityLabelInPlural('Commandes')
            ->setDefaultSort(['createdAt' => 'DESC'])
            ->setSearchFields(['id'])
            ->setPaginatorPageSize(25);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id', '#');
        yield AssociationField::new('user', 'Client');
        yield ChoiceField::new('status', 'Statut')
            ->setChoices([
                '🛒 Panier'          => 'cart',
                '⏳ En attente'      => 'pending_payment',
                '✅ Payée'           => 'paid',
                '📦 Expédiée'        => 'shipped',
                '🎉 Livrée'          => 'delivered',
                '❌ Annulée'         => 'cancelled',
                '💳 Paiement échoué' => 'payment_failed',
            ]);
        yield MoneyField::new('total', 'Total')
            ->setCurrency('EUR');
        yield DateTimeField::new('createdAt', 'Date')
            ->hideOnForm();
        yield DateTimeField::new('paidAt', 'Payée le')
            ->hideOnForm();
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters->add(
            ChoiceFilter::new('status', 'Statut')->setChoices([
                'Payée'    => 'paid',
                'Expédiée' => 'shipped',
                'Livrée'   => 'delivered',
                'Annulée'  => 'cancelled',
            ])
        );
    }
}
