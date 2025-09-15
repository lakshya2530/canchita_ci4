<?php


use CodeIgniter\Routing\RouteCollection;


/**
 * @var RouteCollection $routes
 */

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Site');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Custom Routes
 * --------------------------------------------------------------------
 */

// Default Controller
$routes->get('/', 'Site::index');
$routes->get('login', 'Site::login');

/* League Routes */
$routes->get('facebook-login', 'User_authentication::index');
$routes->get('google-login', 'User_authentication::google_login');
$routes->get('apple-login', 'User_authentication::apple_login');

$routes->get('league-fb-login', 'User_authentication::league_fb_login');
$routes->get('team-fb-login', 'User_authentication::team_fb_login');
$routes->get('league', 'League::my_league');
$routes->get('league-details/(:any)', 'League::league_details/$1');
$routes->get('create-league', 'League::create_league');
$routes->get('league-steps', 'League::league_steps');
$routes->get('league-steps/(:any)', 'League::league_steps/$1');
$routes->get('league-organizer/(:any)', 'League::league_organizer/$1');
$routes->get('google-map', 'League::google_map');

/* Team Routes */
$routes->get('team', 'Team::my_team');
$routes->get('create-team', 'Team::create_team');
$routes->get('team-details/(:any)', 'Team::team_details/$1');

/* Organization Routes */
$routes->get('organization', 'Site::my_organization');
$routes->get('organization/(:any)', 'Site::my_organization/$1');
$routes->get('create-organization', 'Site::create_organization');
$routes->get('organization-details/(:any)', 'Site::organization_details/$1');

/* User Pages Routes */
$routes->get('profile', 'Users::my_profile');
$routes->get('edit-profile', 'Users::edit_profile');
$routes->get('profile/(:any)', 'Users::profile/$1');
$routes->get('settings', 'Users::change_password');

/* Other Pages Routes */
$routes->get('about-us', 'Site::about_us');
$routes->get('privacy-terms', 'Site::privacy_terms');
$routes->get('terms', 'Site::terms');
$routes->get('help', 'Site::help');
$routes->get('find/(:alpha)', 'Find::index/$1');

/* Auth / OAuth2 */
$routes->get('auth/google', 'Auth::google');
$routes->get('auth/callback', 'User_authentication::callback');
$routes->get('user/oauth2callback', 'User_authentication::oauth2callback');
$routes->get('auth/apple/callback', 'User_authentication::apple_callback');
