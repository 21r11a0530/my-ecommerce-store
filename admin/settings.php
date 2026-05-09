<?php
$pageTitle = 'Settings';
$adminPage = 'settings';
require_once __DIR__.'/../config/config.php';
requireAdmin();

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_settings'])){
    if(!verifyCSRF($_POST['csrf_token']??'')){ setFlash('error','Invalid request'); }
    else {
        $keys = ['site_name','site_tagline','currency','currency_symbol','delivery_charge','free_delivery_above','commission_percent','contact_email','contact_phone','razorpay_key_id','razorpay_key_secret','stripe_public_key','stripe_secret_key','ai_provider','ai_api_key','ai_model'];
        foreach($keys as $k){
            if(isset($_POST[$k])) updateSetting($k, trim($_POST[$k]));
        }
        setFlash('success','Settings saved successfully');
    }
    redirect('/admin/settings.php');
}
require_once __DIR__.'/../includes/sidebar.php';
?>
<form method="POST" class="admin-form">
    <?=csrfField()?>
    <div class="card">
        <div class="form-header">Store Settings</div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Site Name</label><input type="text" name="site_name" class="form-control" value="<?=sanitize(getSetting('site_name','ShopVibe'))?>"></div>
            <div class="form-group"><label class="form-label">Tagline</label><input type="text" name="site_tagline" class="form-control" value="<?=sanitize(getSetting('site_tagline'))?>"></div>
        </div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Currency</label><input type="text" name="currency" class="form-control" value="<?=sanitize(getSetting('currency','INR'))?>"></div>
            <div class="form-group"><label class="form-label">Currency Symbol</label><input type="text" name="currency_symbol" class="form-control" value="<?=sanitize(getSetting('currency_symbol','₹'))?>"></div>
        </div>
    </div>

    <div class="card">
        <div class="form-header">🚚 Delivery & Commission</div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Delivery Charge (₹)</label><input type="number" name="delivery_charge" class="form-control" step="0.01" value="<?=getSetting('delivery_charge','49')?>"></div>
            <div class="form-group"><label class="form-label">Free Delivery Above (₹)</label><input type="number" name="free_delivery_above" class="form-control" step="0.01" value="<?=getSetting('free_delivery_above','499')?>"></div>
        </div>
        <div class="form-group"><label class="form-label">Commission (%)</label><input type="number" name="commission_percent" class="form-control" step="0.01" value="<?=getSetting('commission_percent','5')?>" style="max-width:200px"></div>
    </div>

    <div class="card">
        <div class="form-header">Contact Info</div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Support Email</label><input type="email" name="contact_email" class="form-control" value="<?=sanitize(getSetting('contact_email'))?>"></div>
            <div class="form-group"><label class="form-label">Support Phone</label><input type="text" name="contact_phone" class="form-control" value="<?=sanitize(getSetting('contact_phone'))?>"></div>
        </div>
    </div>

    <div class="card">
        <div class="form-header">Payment Gateway — Razorpay</div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Key ID</label><input type="text" name="razorpay_key_id" class="form-control" value="<?=sanitize(getSetting('razorpay_key_id'))?>"></div>
            <div class="form-group"><label class="form-label">Key Secret</label><input type="password" name="razorpay_key_secret" class="form-control" value="<?=sanitize(getSetting('razorpay_key_secret'))?>"></div>
        </div>
    </div>

    <div class="card">
        <div class="form-header">Payment Gateway — Stripe</div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">Public Key</label><input type="text" name="stripe_public_key" class="form-control" value="<?=sanitize(getSetting('stripe_public_key'))?>"></div>
            <div class="form-group"><label class="form-label">Secret Key</label><input type="password" name="stripe_secret_key" class="form-control" value="<?=sanitize(getSetting('stripe_secret_key'))?>"></div>
        </div>
    </div>

    <div class="card">
        <div class="form-header">AI Chatbot</div>
        <div class="form-row">
            <div class="form-group"><label class="form-label">AI Provider</label>
                <select name="ai_provider" class="form-control">
                    <option value="claude" <?=getSetting('ai_provider')==='claude'?'selected':''?>>Claude (Anthropic)</option>
                    <option value="openai" <?=getSetting('ai_provider')==='openai'?'selected':''?>>OpenAI (GPT)</option>
                </select>
            </div>
            <div class="form-group"><label class="form-label">AI Model</label><input type="text" name="ai_model" class="form-control" value="<?=sanitize(getSetting('ai_model','claude-sonnet-4-20250514'))?>"></div>
        </div>
        <div class="form-group"><label class="form-label">AI API Key</label><input type="password" name="ai_api_key" class="form-control" value="<?=sanitize(getSetting('ai_api_key'))?>"><p class="form-text">Leave empty for built-in fallback mode (keyword-based recommendations)</p></div>
    </div>

    <button type="submit" name="save_settings" class="btn btn-primary btn-lg">
        <img src="https://img.icons8.com/fluency-systems-regular/18/ffffff/save.png" alt="">Save All Settings
    </button>
</form>
</div></div>
<script src="<?=BASE_URL?>/assets/js/app.js"></script>
</body></html>

