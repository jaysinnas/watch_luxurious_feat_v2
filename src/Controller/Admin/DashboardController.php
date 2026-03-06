<?php

namespace App\Controller\Admin;

use App\Entity\Category;
use App\Entity\Order;
use App\Entity\Product;
use App\Entity\User;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\UserRepository;
// use App\Controller\Admin\ProductCrudController;
// use App\Controller\Admin\CategoryCrudController;
// use App\Controller\Admin\OrderCrudController;
// use App\Controller\Admin\UserCrudController;
use App\Controller\Admin\CategoryCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private OrderRepository $orderRepo,
        private ProductRepository $productRepo,
        private UserRepository $userRepo
    ) {}

    public function index(): Response
    {
        $stats = [
            'total_orders'   => $this->orderRepo->count([]),
            'paid_orders'    => $this->orderRepo->count(['status' => 'paid']),
            'total_users'    => $this->userRepo->count([]),
            'total_products' => $this->productRepo->count([]),
            'recent_orders'  => $this->orderRepo->findBy([], ['createdAt' => 'DESC'], 5),
            'low_stock'      => $this->productRepo->findLowStock(5),
        ];

        return $this->render('admin/dashboard.html.twig', ['stats' => $stats]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('⌚ Watch Luxe Admin')
            ->renderContentMaximized();
    }

    // public function configureMenuItems(): iterable
    // {
    //     yield MenuItem::linkToDashboard('📊 Dashboard', 'fa fa-home');
    //     yield MenuItem::section('Catalogue');
    //     yield MenuItem::linkToRoute('⌚ Produits',    'fa fa-box',           ProductCrudController::class);
    //     yield MenuItem::linkToRoute('📂 Catégories', 'fa fa-folder',        CategoryCrudController::class);
    //     yield MenuItem::section('Ventes');
    //     yield MenuItem::linkToRoute('📦 Commandes',  'fa fa-shopping-cart', OrderCrudController::class);
    //     yield MenuItem::linkToRoute('👥 Clients',    'fa fa-users',         UserCrudController::class);
    //     yield MenuItem::section('Outils');
    //     yield MenuItem::linkToUrl('🌐 Voir la boutique', 'fa fa-eye', '/');
    //     yield MenuItem::linkToLogout('🚪 Déconnexion',   'fa fa-sign-out');
    // }
    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('📊 Dashboard', 'fa fa-home');
        yield MenuItem::section('Catalogue');
        yield MenuItem::linkToCrud('⌚ Produits',    'fa fa-box',           Product::class);
        yield MenuItem::linkToCrud('📂 Catégories', 'fa fa-folder',        Category::class);
        yield MenuItem::section('Ventes');
        yield MenuItem::linkToCrud('📦 Commandes',  'fa fa-shopping-cart', Order::class);
        yield MenuItem::linkToCrud('👥 Clients',    'fa fa-users',         User::class);
        yield MenuItem::section('Outils');
        yield MenuItem::linkToUrl('🌐 Voir la boutique', 'fa fa-eye', '/');
        yield MenuItem::linkToLogout('🚪 Déconnexion',   'fa fa-sign-out');
    }
}
