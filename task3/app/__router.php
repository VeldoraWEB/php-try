<?php
$path = parse_url($_SERVER['REQUEST_URI'])['path'];
$route = rtrim($path, '/');

if (strpos($route, '/admin') === 0 && !Eshop::isAdmin() && $route !== '/admin/logout') {
    header('Location: /enter');
    exit;
}

switch ($route):
    case '':
    case '/index.php':
        header('Location: /catalog');
        break;
    case '/catalog':
        require_once __DIR__ . '/catalog.php';
        break;
    case '/add_item_to_basket':
        require_once __DIR__ . '/add_item_to_basket.php';
        break;
    case '/remove_item_from_basket':
        require_once __DIR__ . '/remove_item_from_basket.php';
        break;
    case '/basket':
        require_once __DIR__ . '/basket.php';
        break;
    case '/create_order':
        require_once __DIR__ . '/create_order.php';
        break;
    case '/save_order':
        require_once __DIR__ . '/save_order.php';
        break;
    case '/enter':
        require_once __DIR__ . '/enter.php';
        break;
    case '/login':
        require_once __DIR__ . '/login.php';
        break;
    case '/admin/logout':
        require_once __DIR__ . '/admin/logout.php';
        break;
    case '/admin':
        require_once __DIR__ . '/admin/admin.php';
        break;    
    case '/admin/add_item_to_catalog':
        require_once __DIR__ . '/admin/add_item_to_catalog.php';
        break;
    case '/admin/save_item_to_catalog':
        require_once __DIR__ . '/admin/save_item_to_catalog.php';
        break;
    case '/admin/orders':
        require_once __DIR__ . '/admin/orders.php';
        break;
    case '/admin/create_user':
        require_once __DIR__ . '/admin/create_user.php';
        break;
    case '/admin/save_user':
        require_once __DIR__ . '/admin/save_user.php';
        break;
    case '/admin/users':
        require_once __DIR__ . '/admin/users.php';
        break;
    case '/admin/delete_user':
        require_once __DIR__ . '/admin/delete_user.php';
        break;
    case '/admin/delete_item':
        require_once __DIR__ . '/admin/delete_item.php';
        break;
        
    default:
        require_once __DIR__ . '/404.php'; 
endswitch;