<?php
session_start();
header('Content-Type: application/json');

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

$response = array('success' => false, 'message' => '');

if ($_POST || $_GET) {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    
    switch ($action) {
        case 'add':
            $id = $_POST['id'] ?? '';
            $name = $_POST['name'] ?? '';
            $price = floatval($_POST['price'] ?? 0);
            $quantity = intval($_POST['quantity'] ?? 1);
            
            if (empty($id) || empty($name) || $price <= 0 || $quantity <= 0) {
                $response['message'] = 'Invalid product data';
                break;
            }
            
            // Check if item already exists in cart
            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $id) {
                    $item['quantity'] += $quantity;
                    $found = true;
                    break;
                }
            }
            
            // If not found, add new item
            if (!$found) {
                $_SESSION['cart'][] = array(
                    'id' => $id,
                    'name' => $name,
                    'price' => $price,
                    'quantity' => $quantity
                );
            }
            
            $response['success'] = true;
            $response['message'] = 'Item added to cart successfully';
            $response['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
            break;
            
        case 'remove':
            $id = $_POST['id'] ?? '';
            
            if (empty($id)) {
                $response['message'] = 'Invalid item ID';
                break;
            }
            
            $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($id) {
                return $item['id'] != $id;
            });
            
            // Reindex array
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            
            $response['success'] = true;
            $response['message'] = 'Item removed from cart';
            $response['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
            break;
            
        case 'update':
            $id = $_POST['id'] ?? '';
            $quantity = intval($_POST['quantity'] ?? 0);
            
            if (empty($id) || $quantity < 0) {
                $response['message'] = 'Invalid update data';
                break;
            }
            
            if ($quantity == 0) {
                // Remove item if quantity is 0
                $_SESSION['cart'] = array_filter($_SESSION['cart'], function($item) use ($id) {
                    return $item['id'] != $id;
                });
                $_SESSION['cart'] = array_values($_SESSION['cart']);
            } else {
                // Update quantity
                foreach ($_SESSION['cart'] as &$item) {
                    if ($item['id'] == $id) {
                        $item['quantity'] = $quantity;
                        break;
                    }
                }
            }
            
            $response['success'] = true;
            $response['message'] = 'Cart updated successfully';
            $response['cart_count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
            break;
            
        case 'clear':
            $_SESSION['cart'] = array();
            $response['success'] = true;
            $response['message'] = 'Cart cleared successfully';
            $response['cart_count'] = 0;
            break;
            
        case 'get':
            $id = $_POST['id'] ?? $_GET['id'] ?? '';
            
            if (empty($id)) {
                $response['message'] = 'Invalid item ID';
                break;
            }
            
            foreach ($_SESSION['cart'] as $item) {
                if ($item['id'] == $id) {
                    $response['success'] = true;
                    $response['item'] = $item;
                    break;
                }
            }
            
            if (!$response['success']) {
                $response['message'] = 'Item not found in cart';
            }
            break;
            
        case 'count':
            $response['success'] = true;
            $response['count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
            $response['items'] = count($_SESSION['cart']);
            break;
            
        case 'list':
            $response['success'] = true;
            $response['cart'] = $_SESSION['cart'];
            $response['count'] = array_sum(array_column($_SESSION['cart'], 'quantity'));
            $response['total'] = array_sum(array_map(function($item) {
                return $item['price'] * $item['quantity'];
            }, $_SESSION['cart']));
            break;
            
        default:
            $response['message'] = 'Invalid action';
            break;
    }
} else {
    $response['message'] = 'No action specified';
}

echo json_encode($response);
?>
