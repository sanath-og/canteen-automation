<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Campus Canteen</title>
    <link rel="stylesheet" href="styleindex.css">
</head>
<body>
<script src="script.js"></script>
<header class="navbar">
    <div class="logo">
      
     🍴
  <span>Campus Canteen</span>
    </div>
</header>

<div class="container">

    <!-- LEFT CONTENT -->
    <main class="menu">
        <h1>Fresh & Delicious</h1>
        <p class="subtitle">
            Order your favorite meals from our canteen. Quick, easy, and always fresh.
        </p>

        <!-- Category Buttons -->
        <div class="categories">
    <button class="active" data-category="all">All</button>
    <button data-category="snacks">Snacks</button>
    <button data-category="main">Main Course</button>
    <button data-category="beverages">Beverages</button>
</div>


        <!-- Food Cards -->
        <div class="cards">

            <div class="card" data-category="snacks">
                <img src="samosa.JPEG" alt="Samosa">
                <div class="card-body">
                    <span class="tag">Snacks</span>
                    <h3>Samosa</h3>
                    <p>Crispy golden pastry filled with spiced potatoes & peas</p>
                    <div class="card-footer">
                        <span class="price">₹15</span>
                        <button>+ Add</button>
                    </div>
                </div>
            </div>

            <div class="card" data-category="snacks">
                <img src="vada pav.jpg" alt="Vada Pav">
                <div class="card-body">
                    <span class="tag">Snacks</span>
                    <h3>Vada Pav</h3>
                    <p>Mumbai's iconic spicy potato fritter in a soft bun</p>
                    <div class="card-footer">
                        <span class="price">₹20</span>
                        <button>+ Add</button>
                    </div>
                </div>
            </div>

            <div class="card" data-category="main">
                <img src="masaladosa.jpg" alt="Masala Dosa">
                <div class="card-body">
                    <span class="tag">Main Course</span>
                    <h3>Masala Dosa</h3>
                    <p>Thin crispy crepe with spiced potato filling</p>
                    <div class="card-footer">
                        <span class="price">₹45</span>
                        <button>+ Add</button>
                    </div>
                </div>
            </div>

            <div class="card" data-category="beverages">
                <img src="lime.jpg" alt="lime juice">
                <div class="card-body">
                    <span class="tag">beverages</span>
                    <h3>Mint Lime</h3>
                    <p> a vigorous, aromatic herb with bronze-green leaves that produce a sharp, citrus-forward aroma when crushed</p>
                    <div class="card-footer">
                        <span class="price">₹20</span>
                        <button>+ Add</button>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- RIGHT CART -->
    <aside class="cart">
        <h2>🛒 Your Cart</h2>
        <div class="cart-empty">
            <p>Your cart is empty</p>
            <span>Add items from the menu</span>
        </div>
    </aside>

</div>

</body>
</html>
