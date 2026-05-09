</main>
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-brand">
                    <img src="https://img.icons8.com/fluency-systems-filled/22/11999E/shopping-bag.png" alt="">
                    <?=getSetting('site_name','ShopVibe')?>
                </div>
                <p class="footer-desc"><?=getSetting('site_tagline','AI-Powered Shopping Experience')?></p>
                <div class="footer-social">
                    <a href="#" class="social-link" aria-label="Facebook">
                        <img src="https://img.icons8.com/fluency-systems-regular/16/40514E/facebook.png" alt="Facebook">
                    </a>
                    <a href="#" class="social-link" aria-label="Twitter">
                        <img src="https://img.icons8.com/fluency-systems-regular/16/40514E/twitter.png" alt="Twitter">
                    </a>
                    <a href="#" class="social-link" aria-label="Instagram">
                        <img src="https://img.icons8.com/fluency-systems-regular/16/40514E/instagram-new.png" alt="Instagram">
                    </a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Quick Links</h4>
                <a href="<?=BASE_URL?>/user/index.php" class="footer-link">Home</a>
                <a href="<?=BASE_URL?>/user/explore.php" class="footer-link">Explore Products</a>
                <a href="<?=BASE_URL?>/user/cart.php" class="footer-link">Shopping Cart</a>
                <a href="<?=BASE_URL?>/user/ai-chat.php" class="footer-link">AI Assistant</a>
            </div>
            <div>
                <h4 class="footer-title">Categories</h4>
                <?php foreach(getCategories() as $cat): ?>
                <a href="<?=BASE_URL?>/user/explore.php?category=<?=$cat['slug']?>" class="footer-link"><?=sanitize($cat['category_name'])?></a>
                <?php endforeach; ?>
            </div>
            <div>
                <h4 class="footer-title">Contact</h4>
                <span class="footer-link">
                    <img src="https://img.icons8.com/fluency-systems-regular/14/40514E/email.png" alt="">
                    <?=getSetting('contact_email','support@shopvibe.com')?>
                </span>
                <span class="footer-link">
                    <img src="https://img.icons8.com/fluency-systems-regular/14/40514E/phone.png" alt="">
                    <?=getSetting('contact_phone','+91 98765 43210')?>
                </span>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?=date('Y')?> <?=getSetting('site_name','ShopVibe')?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- AI Chat Widget -->
<div class="chat-widget" id="chatWidget">
    <button class="chat-toggle" id="chatToggle" onclick="toggleChat()" aria-label="AI Chat">
        <img src="https://img.icons8.com/fluency-systems-regular/24/ffffff/chat.png" alt="chat" class="chat-toggle-icon">
        <img src="https://img.icons8.com/fluency-systems-regular/20/ffffff/multiply.png" alt="close" class="chat-toggle-close" style="display:none">
    </button>
    <div class="chat-window" id="chatWindow" style="display:none">
        <div class="chat-header">
            <div class="chat-header-info">
                <span class="chat-ai-dot"></span>
                <strong>AI Assistant</strong>
            </div>
            <a href="<?=BASE_URL?>/user/ai-chat.php" class="chat-expand" title="Open full chat">
                <img src="https://img.icons8.com/fluency-systems-regular/16/ffffff/full-screen.png" alt="expand">
            </a>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="chat-msg assistant">
                <div class="msg-bubble">Hi! I'm your AI shopping assistant. How can I help you today?</div>
            </div>
        </div>
        <form class="chat-input-form" id="chatForm" onsubmit="return sendChatMessage(event)">
            <input type="text" id="chatInput" placeholder="Ask me anything..." class="chat-input" autocomplete="off">
            <button type="submit" class="chat-send" aria-label="Send">
                <img src="https://img.icons8.com/fluency-systems-regular/16/ffffff/sent.png" alt="send">
            </button>
        </form>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container" id="toastContainer"></div>

<script src="<?=BASE_URL?>/assets/js/app.js"></script>
<script src="<?=BASE_URL?>/assets/js/chat.js"></script>
<?php if(!empty($extraJS)) echo $extraJS; ?>
</body>
</html>

