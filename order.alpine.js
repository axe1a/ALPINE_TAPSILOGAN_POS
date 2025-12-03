function order() {
    return {
        cart: {},
        qtys: {},
        total: 0,
        paymentAmount: 0,
        guestName: '',
        guestContact: '',
        guestAddress: '',
        showChangeModal: false,
        changeAmount: 0,
        isSubmitting: false,
        showMessageBox: false,
        orderMessageText: '',
        orderMessageType: 'info',

        init() {
            // initialize state if needed
            this.calculateTotal();
        },

        showMessage(text, type = 'info') {
            this.orderMessageText = text;
            this.orderMessageType = type;
            this.showMessageBox = true;
            // hide after 6s
            setTimeout(() => { this.showMessageBox = false; }, 6000);
        },

        addToCart(productId, name, price, quantity) {
            // normalize quantity
            const qty = parseInt(quantity || 0, 10);
            if (!qty || qty <= 0) {
                this.showMessage('Enter a quantity before adding.', 'warning');
                return;
            }

            const key = productId ? `id_${productId}` : name;
            if (this.cart[key]) {
                this.cart[key].quantity += qty;
            } else {
                this.cart[key] = { product_id: productId ? parseInt(productId, 10) : null, name: name, price: parseFloat(price), quantity: qty };
            }

            // clear the local qty for that product to give quick feedback
            if (productId) this.$nextTick(() => { this.qtys[productId] = ''; });

            this.calculateTotal();
        },

        calculateTotal() {
            let t = 0;
            Object.values(this.cart).forEach(i => { t += i.price * i.quantity; });
            this.total = parseFloat(t.toFixed(2));
        },

        resetOrder() {
            this.cart = {};
            this.total = 0;
            this.paymentAmount = '';
            this.guestName = '';
            this.guestContact = '';
            this.guestAddress = '';
            this.showChangeModal = false;
        },

        onPay() {
            if (this.total === 0) return this.showMessage('Please add items to your order first.', 'warning');
            if (!this.paymentAmount || this.paymentAmount < this.total) return this.showMessage('Not enough balance. Please try again.', 'warning');
            this.changeAmount = parseFloat((this.paymentAmount - this.total).toFixed(2));
            this.showChangeModal = true;
        },

        async submitGuestOrder() {
            const items = Object.keys(this.cart).map(k => ({
                product_id: this.cart[k].product_id,
                name: this.cart[k].name,
                price: this.cart[k].price,
                quantity: this.cart[k].quantity
            }));

            const payload = {
                items: items,
                total: parseFloat(this.total.toFixed(2)),
                guest_name: this.guestName || null,
                guest_contact: this.guestContact || null,
                guest_address: this.guestAddress || null
            };

            this.isSubmitting = true;
            try {
                const res = await fetch('order_submit.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const json = await res.json();
                if (!res.ok) throw new Error(json.message || 'Server error');
                return json;
            } finally {
                this.isSubmitting = false;
            }
        },

        async confirmOrder() {
            // This is triggered by OK in the change modal
            try {
                const resp = await this.submitGuestOrder();
                if (resp && resp.success) {
                    this.resetOrder();
                    // redirect to success page
                    window.location.href = 'order_success.php?order_id=' + encodeURIComponent(resp.order_id);
                    return;
                } else {
                    this.showMessage('Failed to record order: ' + (resp && resp.message ? resp.message : 'Unknown'), 'error');
                }
            } catch (err) {
                console.error(err);
                this.showMessage('Failed to submit order to server.', 'error');
            } finally {
                this.resetOrder();
            }
        }
    };
}
