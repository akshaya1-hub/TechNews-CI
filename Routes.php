<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('News');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->get('/', 'News::index');
$routes->get('news', 'News::index');
$routes->get('news/(:segment)', 'News::show/$1');
$routes->get('category/(:segment)', 'News::category/$1');
$routes->get('search', 'News::search');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::attemptRegister');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout', ['filter' => 'auth']);
$routes->group('admin', ['filter' => 'admin'], static function ($routes) {
    $routes->get('/', 'Admin\News::index');
    $routes->get('news/new', 'Admin\News::new');
    $routes->post('news', 'Admin\News::create');
    $routes->get('news/(:num)/edit', 'Admin\News::edit/$1');
    $routes->post('news/(:num)', 'Admin\News::update/$1');
    $routes->post('news/(:num)/delete', 'Admin\News::delete/$1');
});
