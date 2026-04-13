<?php

require_once __DIR__.'/../_init.php';
require_once __DIR__.'/../warehouse_api.php';

if (post('action') === 'proccess_order') {

    // 1. CREATE ORDER
    $order = Order::create();

    // 2. SAVE ORDER ITEMS
    foreach ($_POST['cart_item'] as $item) {
        OrderItem::add($order->id, $item);
    }

    // 3. STEP 10 — WAREHOUSE SYNC (ADD THIS HERE)
    $itemsToDeduct = [];

    foreach ($_POST['cart_item'] as $item) {
        $itemsToDeduct[] = [
            'product_id' => $item['id'],   // from form input
            'qty'        => $item['quantity'],
        ];
    }

    $result = warehouseDeductStock($itemsToDeduct);

    // 4. LOG ERROR (DO NOT BLOCK SALE)
    if ($result['code'] !== 200) {
        error_log('Warehouse sync failed: ' . json_encode($result['body']));
    }

    // 5. SUCCESS MESSAGE
    flashMessage('transaction', 'Successful transaction.', FLASH_SUCCESS);

    // 6. REDIRECT
    redirect('../index.php');    
}