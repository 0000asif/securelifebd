<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Life BD | Premium Ecosystem</title>
    <link rel="stylesheet" href="{{ asset('home') }}/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body>

    <header>
        <div class="nav-belt">
            <div class="nav-left">
                <div class="logo">Secure Life <span>BD</span></div>
                <div class="nav-location">
                    <i class="fa-solid fa-location-dot"></i>
                    <div class="loc-text">
                        <p>Deliver to</p><span>Noakhali, BD</span>
                    </div>
                </div>
            </div>

            <div class="nav-fill">
                <div class="nav-search">
                    <select class="search-select">
                        <option>All</option>
                        <option>Agro</option>
                        <option>IT</option>
                        <option>Fashion</option>
                    </select>
                    <input type="text" placeholder="Search Secure Life BD...">
                    <button class="search-icon"><i class="fa fa-search"></i></button>
                </div>
            </div>

            <div class="nav-right">
                <div class="lang-switch"><img src="https://flagcdn.com/w20/bd.png" alt="BD"> <span>BN</span></div>
                <div class="nav-item">
                    <p>Hello, Sign in</p>
                    <span>Account & Lists</span>
                </div>
                <div class="nav-item">
                    <p>Returns</p>
                    <span>& Orders</span>
                </div>
                <div class="nav-item cart-btn">
                    <i class="fa fa-shopping-cart"></i>
                    <span class="cart-count">0</span>
                    <span>Cart</span>
                </div>
            </div>
        </div>

        <nav class="nav-main">
            <ul>
                <li><a href="#" onclick="showCat('all')"><i class="fa fa-bars"></i> All</a></li>
                <li><a href="#" onclick="showCat('it')">Cyber IT</a></li>
                <li><a href="#" onclick="showCat('agro')">Agro & Food</a></li>
                <li><a href="#" onclick="showCat('fashion')">Fashion</a></li>
                <li><a href="#">Today's Deals</a></li>
                <li><a href="#">Customer Service</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero-slider" id="home">
        <div class="hero-content">
            <h1 data-aos="fade-up">প্রযুক্তিতে সুরক্ষা, খাদ্যে বিশুদ্ধতা</h1>
            <p data-aos="fade-up" data-aos-delay="200">নিরাপদ জীবন বাংলাদেশ - ২০৩০ লক্ষ্যমাত্রা</p>
        </div>
    </section>

    <main class="container">
        <h2 class="section-title" id="cat-title">আমাদের বিশেষ পণ্য ও সেবা</h2>
        <div id="product-grid" class="product-grid">
        </div>
    </main>

    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2>অর্ডার কনফার্ম করুন</h2>
            <form id="realOrderForm">
                <input type="text" id="custName" placeholder="আপনার নাম" required>
                <input type="tel" id="custPhone" placeholder="মোবাইল নম্বর (১১ ডিজিট)" required>
                <textarea id="custAddress" placeholder="পূর্ণ ঠিকানা" required></textarea>

                <p style="margin-top:10px; font-weight:bold;">পেমেন্ট পদ্ধতি:</p>
                <div class="payment-grid">
                    <label class="pay-card"><input type="radio" name="pay" value="cod" checked> 📦 COD</label>
                    <label class="pay-card"><input type="radio" name="pay" value="bkash"> ৳ bKash</label>
                    <label class="pay-card"><input type="radio" name="pay" value="nagad"> ৳ Nagad</label>
                    <label class="pay-card"><input type="radio" name="pay" value="rocket"> ৳ Rocket</label>
                </div>
                <button type="submit" class="order-submit-btn">কনফার্ম অর্ডার</button>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('home') }}/script.js"></script>
    <script>
        AOS.init();
    </script>


    <div id="productModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close-btn" onclick="closeProductModal()">&times;</span>
            <h2>নতুন পণ্য যোগ করুন</h2>
            <form id="addProductForm" enctype="multipart/form-data" method="POST" action="save_product.php">
                <input type="text" name="p_name" placeholder="পণ্যের নাম" required>
                <select name="p_cat" required>
                    <option value="agro">Agro & Food</option>
                    <option value="it">Cyber IT</option>
                    <option value="fashion">Fashion</option>
                </select>
                <input type="text" name="p_price" placeholder="মূল্য (যেমন: ৳১২০)" required>
                <input type="file" name="p_image" accept="image/*" required>
                <textarea name="p_desc" placeholder="পণ্যের বিবরণ"></textarea>
                <button type="submit" class="order-submit-btn">পণ্য সেভ করুন</button>
            </form>
        </div>
    </div>

    <script>
        function openProductModal() {
            document.getElementById('productModal').style.display = 'block';
        }

        function closeProductModal() {
            document.getElementById('productModal').style.display = 'none';
        }
    </script>
</body>

</html>
