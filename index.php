<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>spicy deals | Ultimate Edition</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://www.paypal.com/sdk/js?client-id=sb&enable-funding=venmo&currency=USD"></script>
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body>

    <div id="auth-screen">
        <div class="auth-card">
            <div class="auth-logo">spicy deals<span>.</span></div>  
        
            <div id="login-form">
                <h3 style="margin-bottom: 15px;">Welcome Back</h3>
<div class="input-group" id="login-email-group">
  <input type="email" class="auth-input" id="login-email" required>
  <label>Email Address</label>
  <div class="error-text">Please enter a valid email</div>
</div>
<div class="input-group" id="login-password-group">
  <input type="password" class="auth-input" id="login-pass" required>
  <label>Password</label>
  <div class="error-text">Password is required</div>
</div>
                
                <button class="btn-primary" onclick="loginUser()">Sign In</button>
                
                <button class="btn-google" onclick="loginGoogle()"><i class="fab fa-google"></i> Continue with Google</button>
                
                <div style="margin-top:20px; font-size:0.9rem; color:#aaa;">New? <span onclick="toggleAuth('signup')" style="color:var(--accent); cursor:pointer;">Create Account</span></div>
                
               <div style="margin-top: 20px; text-align: center; border-top: 1px solid #333; padding-top: 15px;">  
    <span onclick="toggleAdminPanel()" style="color: #888; cursor: pointer; font-size: 0.9rem; text-decoration: underline;">
        <i class="fas fa-user-shield"></i> Login as Admin
    </span>
</div>

<div id="admin-panel" style="display: none; margin-top: 15px; background: rgba(255, 68, 68, 0.1); padding: 15px; border-radius: 8px; border: 1px solid #ff4444;">
    <h4 style="color: #ff4444; margin-bottom: 10px;">Admin Access</h4>
    
    <input type="password" id="admin-pass-input" class="auth-input" placeholder="Enter Admin Password" style="border-color: #ff4444;">
    
    <button onclick="submitAdminLogin()" style="
        width: 100%;
        padding: 10px;
        background: #ff4444;
        color: white;
        border: none;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 5px;">
        ENTER DASHBOARD
    </button>
</div>
                </div>
            </div>

            <div id="signup-form" style="display: none;">
                <h3 style="margin-bottom: 15px;">Create Account</h3>
               <div class="input-group" id="signup-name-group">
  <input type="text" class="auth-input" id="signup-name" required>
  <label>Full Name</label>
  <div class="error-text">Name is required</div>
</div>

<div class="input-group" id="signup-email-group">
  <input type="email" class="auth-input" id="signup-email" required>
  <label>Email Address</label>
  <div class="error-text">Enter a valid email</div>
</div>

<div class="input-group" id="signup-password-group">
  <input type="password" class="auth-input" id="signup-password" required>
  <label>Password</label>
  <div class="error-text">Min 6 characters</div>
</div>

                <button class="btn-primary" onclick="signupUser()">Sign Up</button>
                <div style="margin-top:20px; font-size:0.9rem; color:#aaa;">Have account? <span onclick="toggleAuth('login')" style="color:var(--accent); cursor:pointer;">Sign In</span></div>
            </div>
        </div>
    </div>
    <div class="modal-overlay" id="otp-overlay">
  <div class="modal-box" style="text-align:center">

    <h2>Email Verification</h2>
    <p style="color:var(--muted);margin:8px 0 16px">
      Enter the 6-digit code sent to your email
    </p>

    <div class="otp-inputs">
      <input maxlength="1">
      <input maxlength="1">
      <input maxlength="1">
      <input maxlength="1">
      <input maxlength="1">
      <input maxlength="1">
    </div>

    <div class="error-text" id="otp-error" style="display:none">
      Invalid OTP. Try again.
    </div>

    <button class="btn-primary" style="margin-top:16px" onclick="verifyOTP()">
      Verify OTP
    </button>

    <p id="resend-text" style="margin-top:12px;font-size:.85rem;color:var(--muted)">
      Resend OTP in <span id="timer">30</span>s
    </p>

  </div>
</div>


    <div id="app-content">
        <nav class="navbar">
            <div class="logo" style="font-weight: 800; font-size: 1.2rem;">spicy deals<span style="color:var(--accent)">.</span></div>
            
            <div style="display:flex; align-items:center;">
                <div class="user-container">
                    <div class="user-profile" onclick="toggleUserMenu()">
                        <div class="user-avatar" id="avatar-initial">U</div>
                        <i class="fas fa-chevron-down" style="font-size:0.8rem; margin-left:5px; color:#888;"></i>
                    </div>
                    <div class="dropdown-menu" id="user-menu">
                        <div class="dropdown-item" onclick="showOrders()">
                            <i class="fas fa-box"></i> My Orders
                        </div>
                        <div class="dropdown-item">
                            <i class="fas fa-heart"></i> Wishlist
                        </div>
                         <div class="dropdown-item">
                            <i class="fas fa-cog"></i> Settings
                        </div>
                        <div class="dropdown-item logout" onclick="logout()">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </div>
                    </div>
                </div>

                <div class="cart-icon" onclick="toggleCart()">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="badge" id="cart-badge">0</span>
                </div>
            </div>
        </nav>

        <header class="hero">
            <h1>India's Future <br> <span style="color:var(--accent);">Tech Store</span></h1>
            
            <div class="search-container">
                <input type="text" class="search-input" id="search-bar" placeholder="Search for headphones, watches...">
                <i class="fas fa-search" style="position:absolute; right:20px; top:50%; transform:translateY(-50%); color:#888;"></i>
            </div>

            <div class="filters">
                <button class="filter-btn active" onclick="filterProducts('all')">All</button>
                <button class="filter-btn" onclick="filterProducts('Mobile')">Mobiles</button>
                <button class="filter-btn" onclick="filterProducts('Audio')">Audio</button>
                <button class="filter-btn" onclick="filterProducts('Wearables')">Wearables</button>
            </div>
        </header>

        <section class="container">
            <div class="product-grid" id="grid"></div>
        </section>
    </div>

    <div class="cart-sidebar" id="cart-sidebar">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #333; padding-bottom:15px;">
            <h3>Your Cart</h3>
            <span onclick="toggleCart()" style="cursor:pointer; font-size:1.5rem;">&times;</span>
        </div>
        <div class="cart-items" id="cart-items-container"></div>
        <div style="border-top:1px solid #333; padding-top:20px;">
            <div style="display:flex; justify-content:space-between; font-size:1.2rem; font-weight:bold; margin-bottom:20px;">
                <span>Total</span>
                <span id="cart-total">₹0</span>
            </div>
            <button class="btn-primary" onclick="openCheckout()">PROCEED TO BUY</button>
        </div>
    </div>

    <div class="modal-overlay" id="orders-overlay">
        <div class="modal-box">
            <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
                <h2>Order History</h2>
                <span onclick="document.getElementById('orders-overlay').classList.remove('active')" style="cursor:pointer;">&times;</span>
            </div>
            <div id="order-list-content" class="order-history-scroll">
                Loading...
            </div>
        </div>
    </div>

<div class="modal-overlay" id="checkout-overlay">
  <div class="modal-box">

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
      <h2>Checkout</h2>
      <span onclick="closeCheckout()" style="cursor:pointer;font-size:1.4rem;">&times;</span>
    </div>

    <!-- ADDRESS -->
    <div style="margin-bottom:20px;">
      <h4 style="margin-bottom:10px;">Delivery Address</h4>
      <textarea class="auth-input" placeholder="House no, Street, City, Pincode"></textarea>
    </div>

    <!-- PAYMENT METHODS -->
    <div>
      <h4 style="margin-bottom:10px;">Payment Method</h4>

      <label class="pay-option">
        <input type="radio" name="pay" checked onclick="selectPayment('upi')">
        UPI (Google Pay / PhonePe)
      </label>

      <div id="upi-box" class="pay-box">
        <input type="text" class="auth-input" placeholder="example@upi">
      </div>

      <label class="pay-option">
        <input type="radio" name="pay" onclick="selectPayment('card')">
        Credit / Debit Card
      </label>

      <div id="card-box" class="pay-box" style="display:none;">
        <input type="text" class="auth-input" placeholder="Card Number">
        <div style="display:flex;gap:10px;">
          <input type="text" class="auth-input" placeholder="MM/YY">
          <input type="text" class="auth-input" placeholder="CVV">
        </div>
      </div>

      <label class="pay-option">
        <input type="radio" name="pay" onclick="selectPayment('cod')">
        Cash on Delivery
      </label>

      <div id="cod-box" class="pay-box" style="display:none;">
        <p style="font-size:.9rem;color:#6b7280;">
          Pay cash when the product is delivered to you.
        </p>
      </div>
    </div>

    <button class="btn-primary" style="margin-top:20px;" onclick="processPayment()">
      Place Order • <span id="pay-amount">₹0</span>
    </button>

  </div>
</div>


    <script>
        let products = [];
        let cart = [];
        let userEmail = "";

        // --- AUTH ---
        function toggleAuth(mode) {
            document.getElementById('login-form').style.display = mode === 'login' ? 'block' : 'none';
            document.getElementById('signup-form').style.display = mode === 'signup' ? 'block' : 'none';
        }
        function selectPayment(type){
  document.getElementById('upi-box').style.display = type==='upi' ? 'block' : 'none';
  document.getElementById('card-box').style.display = type==='card' ? 'block' : 'none';
  document.getElementById('cod-box').style.display = type==='cod' ? 'block' : 'none';
}
function signupUser(){
  const name = document.getElementById('signup-name').value.trim();
  const email = document.getElementById('signup-email').value.trim();
  const pass = document.getElementById('signup-password').value;

  let valid = true;

  if(name === ''){
    setError('signup-name-group');
    valid = false;
  } else setSuccess('signup-name-group');

  if(!isValidEmail(email)){
    setError('signup-email-group');
    valid = false;
  } else setSuccess('signup-email-group');

  if(pass.length < 6){
    setError('signup-password-group');
    valid = false;
  } else setSuccess('signup-password-group');

  if(!valid) return;

 showToast("OTP sent to your email");
openOTP();

}

let generatedOTP = "";

function openOTP(){
  generatedOTP = Math.floor(100000 + Math.random() * 900000).toString();
  console.log("OTP (demo):", generatedOTP); // demo only

  document.getElementById('otp-overlay').classList.add('active');
  startOTPTimer();
  setupOTPInputs();
}

function setupOTPInputs(){
  const inputs = document.querySelectorAll('.otp-inputs input');
  inputs.forEach((input, index) => {
    input.value = '';
    input.oninput = () => {
      if(input.value && index < inputs.length - 1){
        inputs[index + 1].focus();
      }
    };
  });
  inputs[0].focus();
}

function verifyOTP(){
  const inputs = document.querySelectorAll('.otp-inputs input');
  let enteredOTP = '';
  inputs.forEach(i => enteredOTP += i.value);

  if(enteredOTP !== generatedOTP){
    document.getElementById('otp-error').style.display = 'block';
    return;
  }

  document.getElementById('otp-overlay').classList.remove('active');
  showToast("Email verified successfully");
  toggleAuth('login');
}
function startOTPTimer(){
  let time = 30;
  const timer = document.getElementById('timer');
  const resendText = document.getElementById('resend-text');

  resendText.innerHTML = `Resend OTP in <span id="timer">${time}</span>s`;

  const interval = setInterval(()=>{
    time--;
    timer.innerText = time;

    if(time <= 0){
      clearInterval(interval);
      resendText.innerHTML =
        `<span style="color:var(--primary);cursor:pointer" onclick="openOTP()">
          Resend OTP
        </span>`;
    }
  },1000);
}

        // Standard User Login
        function loginUser() {
            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-pass').value;

            let valid = true;

            if(!isValidEmail(email)){
                setError('login-email-group');
                valid = false;
            } else setSuccess('login-email-group');

            if(password === ''){
                setError('login-password-group');
                valid = false;
            } else setSuccess('login-password-group');

            if(!valid) return;

            userEmail = email;

            // Optional: Connect to real PHP Login if you want

            fetch('login.php', { method: 'POST', body: JSON.stringify({email: userEmail, password: password}) })
            .then(res => res.json())
            .then(data => { if(data.status=='success') completeLogin(data.user_name); });


            // For now, just simulate login
            const name = userEmail.split('@')[0];
            completeLogin(name);
        }
        function isValidEmail(email){
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function setError(groupId){
  const g = document.getElementById(groupId);
  g.classList.remove('success');
  g.classList.add('error');
}

function setSuccess(groupId){
  const g = document.getElementById(groupId);
  g.classList.remove('error');
  g.classList.add('success');
}


// --- GOOGLE LOGIN CONFIGURATION ---
const YOUR_CLIENT_ID = '947396340182-ddgi30es9og0m512bh2bqt423rv64vj6.apps.googleusercontent.com'; // <--- PASTE YOUR CLIENT ID HERE
let tokenClient;

// Initialize Google Client on Page Load
window.onload = function() {
    if(typeof google !== 'undefined'){
        tokenClient = google.accounts.oauth2.initTokenClient({
            client_id: YOUR_CLIENT_ID,
            scope: 'https://www.googleapis.com/auth/userinfo.profile https://www.googleapis.com/auth/userinfo.email',
            callback: (response) => {
                if (response.access_token) {
                    fetchGoogleProfile(response.access_token);
                }
            },
        });
    }
}

// 1. Triggered by your "Continue with Google" button
function loginGoogle() {
    if (!tokenClient) {
        showToast("Google Auth not loaded yet. Check your internet connection.");
        return;
    }
    
    // UI Feedback
    const btn = document.querySelector('.btn-google');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connecting...';

    // Open Google Popup
    tokenClient.requestAccessToken();

    // Reset button text after a timeout (in case user closes popup)
    setTimeout(() => { btn.innerHTML = originalText; }, 5000);
}

// 2. Fetch User Info using the Access Token
function fetchGoogleProfile(accessToken) {
    fetch('https://www.googleapis.com/oauth2/v3/userinfo', {
        headers: {
            'Authorization': `Bearer ${accessToken}`
        }
    })
    .then(res => res.json())
    .then(user => {
        console.log("Google User Data:", user);
        
        // Update global variable with real email
        userEmail = user.email;
        
        // Call your existing login completion function
        completeLogin(user.name);
    })
    .catch(err => {
        console.error("Error fetching Google profile:", err);
        showToast("Failed to get Google profile.");
    });
}

       // 1. Show/Hide the Admin Form
function toggleAdminPanel() {
    const panel = document.getElementById('admin-panel');
    if (panel.style.display === 'none') {
        panel.style.display = 'block';
    } else {
        panel.style.display = 'none';
    }
}

// 2. Process the Admin Login
function submitAdminLogin() {
    const password = document.getElementById('admin-pass-input').value;
    const btn = document.querySelector('#admin-panel button');

    if (!password) {
        showToast("Please enter a password");
        return;
    }

    // Change button text to show loading
    const originalText = btn.innerText;
    btn.innerText = "Checking...";

    fetch('admin_login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ password: password })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            window.location.href = 'admin.php'; // Redirect on success
        } else {
            showToast("Access Denied: " + data.message);
            btn.innerText = originalText; // Reset button
        }
    })
    .catch(err => {
        console.error(err);
        showToast("Server Error. Is XAMPP running?");
        btn.innerText = originalText;
    });
}

        function completeLogin(name) {
            console.log("Attempting to fetch products...");
                showSkeletons();

            // Try to fetch from PHP Database
            fetch('get_products.php')
                .then(res => {
                    if (!res.ok) throw new Error("PHP file not found or error");
                    return res.json();
                })
                .then(data => {
                    if (data.length > 0) {
                        products = data;
                    } else {
                        products = fallbackProducts; // Ensure you have fallback data defined or remove this
                    }
                    renderProducts();
                })
                .catch(err => {
                    console.warn("Database error (Using Empty Array/Fallback):", err);
                    products = []; // Or your fallback array
                    renderProducts();
                });

            // UI Transitions
            document.getElementById('auth-screen').style.opacity = '0';
            setTimeout(() => {
                document.getElementById('auth-screen').style.display = 'none';
                document.getElementById('app-content').style.display = 'block';
                setTimeout(() => document.getElementById('app-content').style.opacity = '1', 50);
            }, 500);

            document.getElementById('avatar-initial').innerText = name.charAt(0).toUpperCase();
        }

        function logout() {
            toggleUserMenu(); 
            location.reload(); 
        }

        // --- USER MENU ---
        function toggleUserMenu() {
            document.getElementById('user-menu').classList.toggle('active');
        }

        window.onclick = function(event) {
            if (!event.target.closest('.user-container')) {
                document.getElementById('user-menu').classList.remove('active');
            }
        }

        // --- ORDERS ---
        function showOrders() {
            document.getElementById('orders-overlay').classList.add('active');
            document.getElementById('user-menu').classList.remove('active');
            
            const list = document.getElementById('order-list-content');
            list.innerHTML = "Loading...";
            
           fetch('get_orders.php?t=' + new Date().getTime())
                .then(res => res.json())
                .then(data => {
                    if(data.length === 0) { 
                        list.innerHTML = "<p style='text-align:center; color:#888;'>No past orders found.</p>"; 
                        return; 
                    }
                    list.innerHTML = "";
                    data.forEach(order => {
                        list.innerHTML += `
                        <div class="order-row">
                            <div>
                                <div style="font-weight:bold;">#ORD-${order.id}</div>
                                <div style="font-size:0.8rem; color:#888;">${order.order_date}</div>
                            </div>
                            <div style="text-align:right;">
                                <div>₹${parseInt(order.total_amount).toLocaleString()}</div>
                                <span class="status-badge">${order.status}</span>
                            </div>
                        </div>`;
                    });
                })
                .catch(err => {
                    list.innerHTML = "<p style='text-align:center; color:#888;'>Could not load history.</p>";
                });
        }

        // --- PRODUCTS & CART ---
        const grid = document.getElementById('grid');
        
        function renderProducts(filter = 'all') {
            grid.innerHTML = '';
            
            if(products.length === 0) {
                grid.innerHTML = '<p style="color:white;">No products found.</p>';
                return;
            }

            products.forEach(product => {
                if(filter === 'all' || product.category === filter) {
                    const card = document.createElement('div');
                    card.className = 'product-card';
                    card.setAttribute('data-name', product.name.toLowerCase());
                    card.innerHTML = `
                        <div class="image-box"><img src="${product.image}" onerror="this.src='https://via.placeholder.com/300'"></div>
                        <div class="details">
                            <div class="title">${product.name}</div>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <div class="price">₹${parseInt(product.price).toLocaleString()}</div>
                                <button class="add-btn" onclick="addToCart(${product.id})">ADD</button>
                            </div>
                        </div>`;
                    grid.appendChild(card);
                }
            });
        }

        document.getElementById('search-bar').addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('.product-card').forEach(card => {
                card.style.display = card.getAttribute('data-name').includes(term) ? 'block' : 'none';
            });
        });

        function filterProducts(cat) {
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            renderProducts(cat);
        }

        function addToCart(id) {
            const item = products.find(p => p.id == id);
            if(item) {
                cart.push(item);
                updateCartUI();
                document.getElementById('cart-sidebar').classList.add('open');
            }
        }

        function updateCartUI() {
            document.getElementById('cart-badge').innerText = cart.length;
            document.getElementById('cart-badge').style.display = cart.length ? 'block' : 'none';
            const container = document.getElementById('cart-items-container');
            container.innerHTML = '';
            let total = 0;
            cart.forEach((item, index) => {
                total += parseInt(item.price);
                container.innerHTML += `
                    <div class="cart-item">
                        <img src="${item.image}">
                        <div style="flex-grow:1;"><div>${item.name}</div><div style="color:#888;">₹${parseInt(item.price).toLocaleString()}</div></div>
                        <i class="fas fa-trash" style="color:#ff4444; cursor:pointer;" onclick="removeItem(${index})"></i>
                    </div>`;
            });
            document.getElementById('cart-total').innerText = '₹' + total.toLocaleString();
            document.getElementById('pay-amount').innerText = '₹' + total.toLocaleString();
        }

        function removeItem(index) { cart.splice(index, 1); updateCartUI(); }
        function toggleCart() { document.getElementById('cart-sidebar').classList.toggle('open'); }

        // --- CHECKOUT ---
        function openCheckout() {
            if(!cart.length) return showToast("Cart is empty");
            toggleCart();
            document.getElementById('checkout-overlay').classList.add('active');
        }
        function closeCheckout() { document.getElementById('checkout-overlay').classList.remove('active'); }

       // --- PAYPAL INTEGRATION ---

function switchTab(method) {
    // 1. Standard UI Switching
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.payment-form').forEach(f => f.classList.remove('active'));
    document.getElementById('tab-' + method).classList.add('active');
    document.getElementById('form-' + method).classList.add('active');

    // 2. Toggle Buttons based on selection
    const defaultBtn = document.getElementById('default-pay-btn');
    const paypalContainer = document.getElementById('paypal-button-container');

    if (method === 'card') {
        // If Card is selected, show PayPal (Since PayPal handles cards too)
        defaultBtn.style.display = 'none';
        paypalContainer.style.display = 'block';
        renderPayPalButton();
    } else {
        // For COD or UPI, show your normal button
        defaultBtn.style.display = 'block';
        paypalContainer.style.display = 'none';
    }
}


let paypalLoaded = false;

function renderPayPalButton() {
    if (paypalLoaded) return; // Prevent duplicate buttons
    paypalLoaded = true;

    // Calculate conversion (approx ₹84 = $1) since PayPal Sandbox defaults to USD
    let totalInr = cart.reduce((acc, item) => acc + parseInt(item.price), 0);
    let totalUsd = (totalInr / 84).toFixed(2);

    paypal.Buttons({
        // Set up the transaction
        createOrder: function(data, actions) {
            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: totalUsd 
                    }
                }]
            });
        },
        // Finalize the transaction
        onApprove: function(data, actions) {
            return actions.order.capture().then(function(details) {
                // Payment Successful!
                console.log("Paid by: " + details.payer.name.given_name);
                
                // Call your save function
                saveOrderToBackend(details.id, totalInr, document.getElementById('default-pay-btn'));
                
                // Close checkout manually since the PayPal button doesn't do it
                closeCheckout();
                showToast("PayPal Payment Successful!");
            });
        },
        onError: function (err) {
            console.error(err);
            showToast("PayPal Error. Try again.");
        }
    }).render('#paypal-button-container');
}
        function processPayment() {
            const btn = document.querySelector('#checkout-overlay .btn-primary');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            let total = cart.reduce((acc, item) => acc + parseInt(item.price), 0);

            // Attempt PHP Save
            fetch('place_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email: userEmail || 'guest@demo.com', total: total })
            })
            .then(res => res.json())
            .then(data => {
                finishPayment(btn, "Order Placed Successfully!");
            })
            .catch(err => {
                finishPayment(btn, "Order Placed (Offline Mode)!");
            });
        }

        function finishPayment(btn, msg) {
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Submitted';
                btn.style.background = '#00ff88';
                btn.style.color = '#000';
                btn.style.boxShadow = '0 0 15px #00ff88';

                setTimeout(() => {
                    showToast(msg);
                    cart = [];
                    updateCartUI(); 
                    closeCheckout(); 
                    
                    // Reset Button
                    btn.innerHTML = 'PAY ₹0';
                    btn.style.background = ''; 
                    btn.style.color = ''; 
                    btn.style.boxShadow = ''; 
                }, 1500);
            }, 1000);
        }
let toastQueue = [];
let isToastShowing = false;

function showToast(msg, type = 'info', duration = 2500) {
    const toast = document.getElementById('toast');
    const iconMap = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-triangle',
        warning: 'fas fa-exclamation-circle',
        info: 'fas fa-info-circle'
    };

    toast.innerHTML = `<i class="${iconMap[type] || iconMap.info}"></i> ${msg}`;
    toast.className = `toast ${type}`;
    toast.classList.add('show');

    setTimeout(() => {
        toast.classList.remove('show');
        isToastShowing = false;
        showNextToast();
    }, duration);
}

function showNextToast() {
    if (toastQueue.length > 0 && !isToastShowing) {
        const nextToast = toastQueue.shift();
        showToast(nextToast.msg, nextToast.type, nextToast.duration);
    }
}

function queueToast(msg, type = 'info', duration = 2500) {
    if (isToastShowing) {
        toastQueue.push({ msg, type, duration });
    } else {
        showToast(msg, type, duration);
    }
}
function showSkeletons(){
    const grid = document.getElementById('grid');
    grid.innerHTML = '';

    for(let i=0;i<8;i++){
        grid.innerHTML += `
        <div class="product-card skeleton-card">
            <div class="skeleton" style="height:140px;"></div>
            <div class="skeleton" style="height:14px;margin-top:12px;"></div>
            <div class="skeleton" style="height:14px;width:60%;margin-top:8px;"></div>
        </div>`;
    }
}


    </script>
    <div id="toast"></div>

</body>
</html>