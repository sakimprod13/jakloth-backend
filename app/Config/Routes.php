<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index');
$routes->post('dashboard/save', 'Dashboard::save');

// Admin
$routes->group('', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    
    // Hero
    $routes->get('hero', 'Hero::index');
    $routes->get('hero/create', 'Hero::create');
    $routes->post('hero/store', 'Hero::store');
    $routes->get('hero/edit/(:num)', 'Hero::edit/$1');
    $routes->post('hero/update/(:num)', 'Hero::update/$1');
    $routes->get('hero/delete/(:num)', 'Hero::delete/$1');

        // Ticket
    $routes->get('ticket', 'Ticket::index');
    $routes->get('ticket/create', 'Ticket::create');
    $routes->post('ticket/store', 'Ticket::store');
    $routes->get('ticket/edit/(:num)', 'Ticket::edit/$1');
    $routes->post('ticket/update/(:num)', 'Ticket::update/$1');
    $routes->get('ticket/delete/(:num)', 'Ticket::delete/$1');

        // Ticket List
    $routes->get('ticket-list', 'TicketList::index');
    $routes->get('ticket-list/create', 'TicketList::create');
    $routes->post('ticket-list/store', 'TicketList::store');
    $routes->get('ticket-list/edit/(:num)', 'TicketList::edit/$1');
    $routes->post('ticket-list/update/(:num)', 'TicketList::update/$1');
    $routes->get('ticket-list/delete/(:num)', 'TicketList::delete/$1');

    $routes->get('event', 'Event::index');
    $routes->get('event/create', 'Event::create');
    $routes->post('event/store', 'Event::store');
    $routes->get('event/edit/(:num)', 'Event::edit/$1');
    $routes->post('event/update/(:num)', 'Event::update/$1');
    $routes->get('event/delete/(:num)', 'Event::delete/$1');

    $routes->get('event-list', 'EventList::index');
    $routes->get('event-list/create', 'EventList::create');
    $routes->post('event-list/store', 'EventList::store');
    $routes->get('event-list/edit/(:num)', 'EventList::edit/$1');
    $routes->post('event-list/update/(:num)', 'EventList::update/$1');
    $routes->get('event-list/delete/(:num)', 'EventList::delete/$1');

    $routes->get('marquee', 'Marquee::index');
    $routes->get('marquee-footer', 'MarqueeFooter::index');
    $routes->get('brand-left', 'BrandLeft::index');
    $routes->get('brand-right', 'BrandRight::index');
    $routes->get('gallery', 'Gallery::index');
    $routes->get('video', 'Video::index');
    $routes->get('news', 'News::index');
    $routes->get('faq-question', 'FaqQuestion::index');
    $routes->get('faq-answer', 'FaqAnswer::index');
    $routes->get('team', 'Team::index');
    $routes->get('team-list', 'TeamList::index');
    $routes->get('testimonial', 'Testimonial::index');
    $routes->get('staytuned', 'Staytuned::index');
    $routes->get('settings', 'Settings::index');
});

// API
$routes->group('api', function($routes) {
    $routes->get('hero', 'Api\Hero::index');
    $routes->get('marquee', 'Api\Marquee::index');
    $routes->get('video', 'Api\Video::index');
    $routes->get('brand', 'Api\Brand::index');
    $routes->get('team', 'Api\Team::index');
    $routes->get('event', 'Api\Event::index');
    $routes->get('ticket', 'Api\Ticket::index');
    $routes->get('testimonial', 'Api\Testimonial::index');
    $routes->get('staytuned', 'Api\StayTuned::index');
    $routes->get('gallery', 'Api\Gallery::index');
    $routes->get('marquee-footer', 'Api\MarqueeFooter::index');
    $routes->get('news', 'Api\News::index');
    $routes->get('faq', 'Api\Faq::index');
});
