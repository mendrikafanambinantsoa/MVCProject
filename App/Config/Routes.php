<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/SignUp','Home::inscription');
$routes->get('/Login','Home::login');
$routes->post('/login/auth', 'Home::auth');
$routes->get('index','Home::lister');
$routes->get('/profile', 'Profile::index'); 
$routes->get('/SignUp', 'SignUp::index');
$routes->post('/signup/submit', 'SignUp::submit');
$routes->get('/logout', 'Home::logout');

$routes->get('/post', 'Posts::index');
$routes->post('posts/submit', 'Posts::submit');


