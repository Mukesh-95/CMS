/** Consolidated CMS Scripts **/

document.addEventListener("DOMContentLoaded", () => {
    console.log("CMS Script Loaded");

    // Quantity increment logic
    document.querySelectorAll(".food-item").forEach(item => {
        const minus = item.querySelector(".minus");
        const plus = item.querySelector(".plus");
        const qtyText = item.querySelector(".qty");

        if (!minus || !plus || !qtyText) return;

        let qty = 1;

        plus.addEventListener("click", () => {
            qty++;
            qtyText.textContent = qty;
        });

        minus.addEventListener("click", () => {
            if (qty > 1) {
                qty--;
                qtyText.textContent = qty;
            }
        });
    });

    // Cart Logic Initialization
    const cartSidebar = document.getElementById('cartSidebar');
    const cartToggle = document.getElementById('cartToggle');
    const closeCart = document.getElementById('closeCart');
    const cartItemsContainer = document.getElementById('cartItems');
    const cartTotalElement = document.getElementById('cartTotal');
    const cartCountElement = document.getElementById('cartCount');

    // Only run cart logic if elements exist
    if (cartSidebar && cartToggle && closeCart) {
        let cart = [];

        cartToggle.addEventListener('click', () => {
            cartSidebar.classList.add('active');
        });

        closeCart.addEventListener('click', () => {
            cartSidebar.classList.remove('active');
        });

        document.querySelectorAll('.food-item').forEach(item => {
            const addToCartBtn = item.querySelector('.cart');
            if (!addToCartBtn) return;

            const name = item.querySelector('h3').innerText;
            const priceStr = item.querySelector('p').innerText;
            const price = parseFloat(priceStr.replace(/[^0-9.]/g, ''));
            const qtyElement = item.querySelector('.qty');
            const imgSrc = item.querySelector('img').src;

            addToCartBtn.addEventListener('click', () => {
                const qty = parseInt(qtyElement.innerText);
                addToCart(name, price, qty, imgSrc, cart, renderCart);

                const originalText = addToCartBtn.innerText;
                addToCartBtn.innerText = "Added!";
                setTimeout(() => addToCartBtn.innerText = originalText, 1000);
            });
        });

        function addToCart(name, price, qty, imgSrc, cart, renderCallback) {
            const existingItem = cart.find(item => item.name === name);
            if (existingItem) {
                existingItem.qty += qty;
            } else {
                cart.push({ name, price, qty, imgSrc });
            }
            renderCallback();
        }

        function renderCart() {
            if (!cartItemsContainer || !cartTotalElement || !cartCountElement) return;
            cartItemsContainer.innerHTML = '';
            let total = 0;
            let totalCount = 0;

            if (cart.length === 0) {
                cartItemsContainer.innerHTML = '<p style="color: white; text-align: center; margin-top: 20px;">Your cart is empty.</p>';
            } else {
                cart.forEach((item, index) => {
                    const itemTotal = item.price * item.qty;
                    total += itemTotal;
                    totalCount += item.qty;

                    const cartItem = document.createElement('div');
                    cartItem.classList.add('cart-item');
                    cartItem.style.display = 'flex';
                    cartItem.style.alignItems = 'center';
                    cartItem.style.gap = '10px';
                    cartItem.style.marginBottom = '10px';
                    cartItem.style.color = 'white';
                    cartItem.innerHTML = `
                        <img src="${item.imgSrc}" alt="${item.name}" style="width:40px; height:40px; border-radius:8px; object-fit:cover;">
                        <div style="flex-grow:1; display:flex; align-items:center; justify-content:space-between; padding-right:10px;">
                            <h4 style="font-size:15px; margin:0; width: 100px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">${item.name}</h4>
                            <span style="font-size:14px; margin:0; color:#ddd;">${item.qty}x</span>
                            <span style="font-size:14px; font-weight:bold; color:#ffd32a;">Rs ${itemTotal}</span>
                        </div>
                        <button class="remove-item" data-index="${index}" style="background:transparent; border:none; color: #ff6b6b; cursor:pointer; font-size: 16px; padding: 0;">🗑️</button>
                    `;
                    cartItemsContainer.appendChild(cartItem);
                });

                // Add event listeners to remove buttons
                document.querySelectorAll('.remove-item').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const index = e.target.closest('button').getAttribute('data-index');
                        cart.splice(index, 1);
                        renderCart();
                    });
                });
            }

            cartTotalElement.innerText = 'Rs ' + total.toFixed(2);
            cartCountElement.innerText = totalCount;
        }

        // Checkout Logic
        const checkoutBtn = document.querySelector('.checkout-btn');
        const qrModal = document.getElementById('qrModal');
        const paymentModal = document.getElementById('paymentModal');
        const cancelPaymentBtn = document.getElementById('cancelPayment');
        const confirmPaymentBtn = document.getElementById('confirmPayment');
        const payCOD = document.getElementById('payCOD');
        const payGPay = document.getElementById('payGPay');

        if (checkoutBtn && qrModal && paymentModal) {
            checkoutBtn.addEventListener('click', () => {
                if (cart.length === 0) {
                    alert("Your cart is empty!");
                    return;
                }
                paymentModal.style.display = "flex";
            });

            payCOD.addEventListener('click', () => {
                paymentModal.style.display = "none";
                placeOrder('COD', cart, cartTotalElement);
            });

            payGPay.addEventListener('click', () => {
                paymentModal.style.display = "none";
                qrModal.style.display = "flex";
            });

            cancelPaymentBtn.addEventListener('click', () => {
                qrModal.style.display = "none";
            });

            confirmPaymentBtn.addEventListener('click', () => {
                placeOrder('G-pay', cart, cartTotalElement);
            });
        }

        function placeOrder(method, cartArray, totalElement) {
            const total = parseFloat(totalElement.innerText.replace('Rs ', ''));

            fetch('place_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    cart: cartArray,
                    total: total,
                    payment_method: method
                })
            })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        alert(method === 'G-pay' ? "Payment successful!" : "Order placed successfully!");
                        cart.length = 0;
                        renderCart();
                        qrModal.style.display = "none";
                        if (confirm("Would you like to view your orders?")) {
                            window.location.href = "my_orders.php";
                        }
                    } else {
                        alert("Error: " + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("An error occurred while placing the order. Please check the console for details.");
                });
        }

        // Modal Outside Click
        window.onclick = function (event) {
            if (event.target == qrModal) qrModal.style.display = "none";
            if (event.target == paymentModal) paymentModal.style.display = "none";
        };
    }
});
