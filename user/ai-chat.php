<?php
$pageTitle = 'AI Assistant';
$activePage = 'chat';
require_once __DIR__.'/../config/config.php';
$history = getChatHistory();
require_once __DIR__.'/../includes/header.php';
?>
<section class="section">
<div class="container">
    <div class="chat-full">
        <h1 class="section-title" style="margin-bottom:1rem">
            <img src="https://img.icons8.com/fluency-systems-regular/22/11999E/bot.png" alt="">AI Shopping Assistant
        </h1>
        <div class="chat-suggestions">
            <button class="chat-suggestion">Show me trending products</button>
            <button class="chat-suggestion">Best laptops under ₹80,000</button>
            <button class="chat-suggestion">Compare iPhone vs Samsung</button>
            <button class="chat-suggestion">What's your return policy?</button>
            <button class="chat-suggestion">Help me find a gift</button>
        </div>
        <div class="chat-messages" id="chatMessages">
            <div class="chat-msg assistant">
                <div class="msg-bubble">Hi! I'm your AI shopping assistant at <strong><?=getSetting('site_name','ShopVibe')?></strong>. I can help you find products, compare items, answer questions, and more. What are you looking for today?</div>
            </div>
            <?php foreach($history as $h):?>
            <div class="chat-msg <?=$h['role']?>">
                <div class="msg-bubble"><?=nl2br(sanitize($h['message']))?></div>
            </div>
            <?php endforeach;?>
        </div>
        <form class="chat-input-form" onsubmit="return sendFullChatMessage(event)" style="padding:1rem 0">
            <input type="text" id="chatInput" placeholder="Ask me anything about products, shipping, or orders..." class="chat-input" autocomplete="off" style="padding:.8rem 1.2rem">
            <button type="submit" class="chat-send" style="width:44px;height:44px" aria-label="Send">
                <img src="https://img.icons8.com/fluency-systems-regular/18/ffffff/sent.png" alt="send">
            </button>
        </form>
    </div>
</div>
</section>
<?php require_once __DIR__.'/../includes/footer.php';?>

