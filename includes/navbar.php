<?php $cartCount = getCartCount(); $siteName = getSetting('site_name','ShopVibe'); ?>
<nav class="navbar" id="navbar">
    <div class="container nav-container">
        <a href="<?=BASE_URL?>/user/index.php" class="nav-logo">
            <img src="https://img.icons8.com/fluency-systems-filled/28/11999E/shopping-bag.png" alt="logo">
            <span class="logo-text"><?=$siteName?></span>
        </a>

        <div class="nav-search" id="navSearch">
            <form action="<?=BASE_URL?>/user/explore.php" method="GET" class="search-form">
                <input type="text" name="search" placeholder="Search products..." class="search-input" id="searchInput" autocomplete="off">
                <button type="submit" class="search-btn">
                    <img src="https://img.icons8.com/fluency-systems-regular/18/9ab5b2/search.png" alt="search">
                </button>
            </form>
            <div class="search-results" id="searchResults"></div>
        </div>

        <div class="nav-links" id="navLinks">
            <a href="<?=BASE_URL?>/user/index.php" class="nav-link <?=($activePage??'')==='home'?'active':''?>">
                <img src="https://img.icons8.com/fluency-systems-regular/18/40514E/home.png" alt="">Home
            </a>
            <a href="<?=BASE_URL?>/user/explore.php" class="nav-link <?=($activePage??'')==='explore'?'active':''?>">
                <img src="https://img.icons8.com/fluency-systems-regular/18/40514E/compass.png" alt="">Explore
            </a>
            <a href="<?=BASE_URL?>/user/ai-chat.php" class="nav-link <?=($activePage??'')==='chat'?'active':''?>">
                <span class="ai-badge">AI</span>Chat
            </a>
            <a href="<?=BASE_URL?>/user/cart.php" class="nav-link cart-link <?=($activePage??'')==='cart'?'active':''?>">
                <img src="https://img.icons8.com/fluency-systems-regular/18/40514E/shopping-cart.png" alt="">Cart
                <?php if($cartCount > 0): ?>
                <span class="cart-badge" id="cartBadge"><?=$cartCount?></span>
                <?php endif; ?>
            </a>

            <?php if(isLoggedIn()): ?>
            <div class="nav-dropdown">
                <button class="dropdown-toggle">
                    <span class="user-avatar"><?=strtoupper(substr($_SESSION['user_name'],0,1))?></span>
                    <?=sanitize($_SESSION['user_name'])?>
                    <img src="https://img.icons8.com/fluency-systems-regular/14/9ab5b2/chevron-down.png" alt="">
                </button>
                <div class="dropdown-menu">
                    <a href="<?=BASE_URL?>/user/profile.php">
                        <img src="https://img.icons8.com/fluency-systems-regular/16/40514E/user.png" alt="">Profile
                    </a>
                    <a href="<?=BASE_URL?>/user/orders.php">
                        <img src="https://img.icons8.com/fluency-systems-regular/16/40514E/box.png" alt="">My Orders
                    </a>
                    <?php if(isAdmin()): ?>
                    <a href="<?=BASE_URL?>/admin/dashboard.php">
                        <img src="https://img.icons8.com/fluency-systems-regular/16/40514E/settings.png" alt="">Admin Panel
                    </a>
                    <?php endif; ?>
                    <hr>
                    <a href="<?=BASE_URL?>/user/logout.php" class="text-danger">
                        <img src="https://img.icons8.com/fluency-systems-regular/16/d64f3c/exit.png" alt="">Logout
                    </a>
                </div>
            </div>
            <?php else: ?>
            <a href="<?=BASE_URL?>/user/login.php" class="nav-link btn-login">Login</a>
            <?php endif; ?>
        </div>

        <button class="nav-toggle" id="navToggle" onclick="toggleMenu()" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

