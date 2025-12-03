<?php
require_once 'includes/Database.php';
require_once 'includes/Product.php';

$productObj = new Product();
$products = $productObj->getAllProducts();
?>
<!Doctype HTML>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logan's Best Tapsilogan - Menu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js for declarative UI binding -->
    <script src="https://unpkg.com/alpinejs@3.12.0/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="styles/styles.css">
</head>
<body>
    <div class="container" x-data="order()" x-init="init()">
        <div class="menu-section">
            <p class="section-title text-5xl tropikal bg-transparent">Logan's Best Tapsilogan</p>
            <p class="section-title text-2xl bg-transparent">Menu</p>
            <div class="menu-grid bg-transparent">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $prod): ?>
                    <div class="menu-item">
                        <?php if ($prod['image_path'] && file_exists(__DIR__ . '/' . $prod['image_path'])): ?>
                            <img src="<?php echo htmlspecialchars($prod['image_path']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="item-image">
                        <?php else: ?>
                            <img src="img/placeholder.png" alt="no image" class="item-image">
                        <?php endif; ?>
                        <div class="item-details">
                            <h3 class="item-name bg-transparent"><?php echo htmlspecialchars($prod['name']); ?></h3>
                            <p class="item-price bg-transparent">₱<?php echo number_format($prod['price'], 2); ?></p>
                            <input type="number" class="quantity-input" x-model.number="qtys[<?php echo $prod['product_id']; ?>]" min="1" placeholder="">
                            <button class="add-btn" @click="addToCart(<?php echo $prod['product_id']; ?>, <?php echo json_encode($prod['name']); ?>, <?php echo $prod['price']; ?>, qtys[<?php echo $prod['product_id']; ?>])">Add to order</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="menu-item col-12 text-center">
                        <p>No products available</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="order-section">
            <h2 class="section-title text-4xl tropikal bg-transparent">Ordered Items</h2>
            <div class="order-items bg-transparent" id="orderedItems">
                <template x-if="Object.keys(cart).length === 0">
                    <div class="empty-cart-message bg-transparent">No items in your order yet.</div>
                </template>

                <template x-for="([key, item]) in Object.entries(cart)" :key="key">
                    <div class="order-item">
                        <h3 class="order-item-name bg-transparent" x-text="item.name"></h3>
                        <p class="order-item-qty">Qty: <span x-text="item.quantity"></span></p>
                        <p class="order-item-price">₱<span x-text="(item.price * item.quantity).toFixed(2)"></span></p>
                    </div>
                </template>
            </div>
            <div class="bg-transparent">
                <h2 class="total-text bg-transparent">Total: ₱<span id="totalAmount" class="bg-transparent" x-text="total.toFixed(2)">0</span></h2>

                <div class="mb-2" >
                    
                    <input type="text" class="form-control guest-input" id="input_guestName" x-model="guestName" placeholder="Nickname">
                </div>
                <div class="mb-2">
                    
                    <input type="text" class="form-control guest-input" id="input_guestContact" x-model="guestContact" placeholder="*Contact number">
                </div>
                <div class="mb-2">
                    
                    <input type="text" class="form-control guest-input" id="input_guestAddress" x-model="guestAddress" placeholder="*Address">
                </div>

                <input type="number" class="payment-input" id="input_paymentAmount" x-model.number="paymentAmount" placeholder="Enter amount">
                <button class="pay-btn" id="payButton" @click="onPay()" :disabled="isSubmitting">Pay</button>
                <p class="order-note bg-transparent">*For takeout/delivery</p>
            </div>
            
        </div>
    </div>

    <div class="modal" id="changeModal" x-show="showChangeModal" style="display:none">
        <div class="modal-content">
            <p class="bg-transparent text-xl">Thanks for ordering! Here's your ₱<span id="changeAmount" class="bg-transparent" x-text="changeAmount.toFixed(2)">0</span> pesos change</p>
            <button class="ok-btn" id="okButton" @click="confirmOrder()">OK</button>
        </div>
    </div>

    <div id="orderMessage" class="order-message" aria-live="polite" x-show="showMessageBox" style="display:none" x-text="orderMessageText"></div>

    <!-- Temporary fix: clear any literal 'undefined' placeholders/values inserted by other scripts -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        ['input_guestName','input_guestContact','input_guestAddress','input_paymentAmount','paymentInput','guestName','guestContact','guestAddress'].forEach(function(id){
            try {
                var el = document.getElementById(id);
                if (!el) return;
                if (el.value === 'undefined') el.value = '';
                if (el.placeholder === 'undefined') el.placeholder = '';
            } catch(e) {
                // ignore
            }
        });
    });
    </script>

    <script src="order.alpine.js" defer></script>
</body>
</html>