<?php

/**
 * Application bootstrap and front controller for PesanInAja.
 *
 * Serves as the single entry point for all HTTP requests via
 * .htaccess URL rewriting. Handles session initialization,
 * environment loading, configuration, autoloading of models
 * and controllers, then delegates to the route dispatcher.
 */

session_start();

require_once __DIR__ . '/../app/helpers/env.php';
loadEnv(__DIR__ . '/../.env');

require_once __DIR__ . '/../app/config/app.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/functions.php';
require_once APP_ROOT . '/views/components/icons.php';

require_once APP_ROOT . '/models/User.php';
require_once APP_ROOT . '/models/Menu.php';
require_once APP_ROOT . '/models/Cart.php';
require_once APP_ROOT . '/models/Order.php';
require_once APP_ROOT . '/models/OrderItem.php';
require_once APP_ROOT . '/models/Rating.php';
require_once APP_ROOT . '/models/UserAddress.php';

require_once APP_ROOT . '/controllers/AuthController.php';
require_once APP_ROOT . '/controllers/MenuController.php';
require_once APP_ROOT . '/controllers/CartController.php';
require_once APP_ROOT . '/controllers/CheckoutController.php';
require_once APP_ROOT . '/controllers/OrderController.php';
require_once APP_ROOT . '/controllers/AdminController.php';
require_once APP_ROOT . '/controllers/RatingController.php';
require_once APP_ROOT . '/controllers/ProfileController.php';

require_once APP_ROOT . '/config/routes.php';
