// ── App.js — Main Client-Side Logic ─────────────────────────
// Read base URL from PHP-injected meta tag (reliable, works with spaces in path)
const BASE = (document.querySelector('meta[name="base-url"]')?.content || '').replace(/\/$/, '');

// ── Global image error fallback ──────────────────────────────
document.addEventListener('error', (e) => {
    const el = e.target;
    if (el.tagName !== 'IMG') return;
    // Product/cart images → show light placeholder
    if (el.classList.contains('product-card-img') || el.classList.contains('product-main-img') ||
        el.classList.contains('cart-item-img') || el.closest('.product-gallery')) {
        if (!el.dataset.errored) {
            el.dataset.errored = '1';
            el.src = BASE + '/assets/images/no-image.svg';
            el.style.objectFit = 'contain';
            el.style.padding = '1rem';
            el.style.background = '#E4F9F5';
        }
    }
    // Icons8 or nav icons → hide gracefully (don't show broken icon)
    if (el.src && el.src.includes('icons8.com')) {
        el.style.display = 'none';
    }
}, true);

// ── Scroll-aware navbar ──────────────────────────────────────
window.addEventListener('scroll', () => {
    document.getElementById('navbar')?.classList.toggle('navbar--scrolled', window.scrollY > 10);
}, {passive: true});

// ── Mobile Menu ─────────────────────────────────────────────
function toggleMenu() {
    document.getElementById('navLinks')?.classList.toggle('open');
}

// ── Toast Notifications ─────────────────────────────────────
function showToast(msg, type = 'success') {
    const c = document.getElementById('toastContainer');
    if (!c) return;
    const t = document.createElement('div');
    t.className = `toast toast-${type}`;
    t.textContent = msg;
    c.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transform = 'translateX(40px)'; setTimeout(() => t.remove(), 300); }, 3200);
}

// ── Flash auto-dismiss ──────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const flash = document.getElementById('flashMsg');
    if (flash) setTimeout(() => flash.remove(), 4000);

    // Staggered scroll animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if (e.isIntersecting) {
                e.target.style.animationDelay = (i * 0.05) + 's';
                e.target.classList.add('animate-in');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });
    document.querySelectorAll('.product-card, .category-card, .stat-card, .order-card').forEach(el => observer.observe(el));

    // Ripple effect on buttons
    document.querySelectorAll('.btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const r = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            r.style.cssText = `position:absolute;border-radius:50%;pointer-events:none;transform:scale(0);animation:ripple .5s linear;background:rgba(255,255,255,.3);width:${size}px;height:${size}px;left:${e.clientX - rect.left - size/2}px;top:${e.clientY - rect.top - size/2}px`;
            this.appendChild(r);
            setTimeout(() => r.remove(), 600);
        });
    });

    // Add ripple keyframe
    if (!document.getElementById('rippleStyle')) {
        const s = document.createElement('style');
        s.id = 'rippleStyle';
        s.textContent = '@keyframes ripple{to{transform:scale(2);opacity:0}}';
        document.head.appendChild(s);
    }
});

// ── Cart AJAX ───────────────────────────────────────────────
function addToCart(productId, qty = 1) {
    fetch(BASE + '/api/add-cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `product_id=${productId}&quantity=${qty}`
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) { showToast(d.message); updateCartBadge(d.cartCount); }
        else showToast(d.message, 'error');
    })
    .catch(() => showToast('Network error', 'error'));
}

function updateCartQty(productId, qty) {
    fetch(BASE + '/api/update-cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `product_id=${productId}&quantity=${qty}`
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) { updateCartBadge(d.cartCount); if (typeof refreshCartPage === 'function') refreshCartPage(); else location.reload(); }
        else showToast(d.message, 'error');
    });
}

function removeFromCart(productId) {
    fetch(BASE + '/api/remove-cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `product_id=${productId}`
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            showToast(d.message);
            updateCartBadge(d.cartCount);
            const row = document.getElementById('cart-item-' + productId);
            if (row) { row.style.opacity = '0'; row.style.transform = 'translateX(-20px)'; setTimeout(() => row.remove(), 300); }
            if (typeof refreshCartPage === 'function') refreshCartPage(); else setTimeout(() => location.reload(), 350);
        }
    });
}

function updateCartBadge(count) {
    let badge = document.getElementById('cartBadge');
    if (count > 0) {
        if (!badge) {
            const link = document.querySelector('.cart-link');
            if (link) { badge = document.createElement('span'); badge.id = 'cartBadge'; badge.className = 'cart-badge'; link.appendChild(badge); }
        }
        if (badge) badge.textContent = count;
    } else if (badge) badge.remove();
}

// ── Quantity Selector ───────────────────────────────────────
function changeQty(input, delta) {
    const inp = typeof input === 'string' ? document.getElementById(input) : input;
    if (!inp) return;
    let val = parseInt(inp.value) || 1;
    val = Math.max(1, val + delta);
    val = Math.min(val, parseInt(inp.getAttribute('max')) || 99);
    inp.value = val;
    const pid = inp.dataset.productId;
    if (pid && inp.closest('.cart-table')) updateCartQty(pid, val);
}

// ── Product Image Gallery ───────────────────────────────────
function changeImage(src, thumb) {
    const main = document.getElementById('mainProductImg');
    if (main) { main.style.opacity = '0'; setTimeout(() => { main.src = src; main.style.opacity = '1'; }, 150); }
    document.querySelectorAll('.product-thumb').forEach(t => t.classList.remove('active'));
    if (thumb) thumb.classList.add('active');
}

// ── Tabs ────────────────────────────────────────────────────
function switchTab(tabId, btn) {
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById(tabId)?.classList.add('active');
    btn?.classList.add('active');
}

// ── Coupon ───────────────────────────────────────────────────
function applyCoupon() {
    const code = document.getElementById('couponCode')?.value;
    if (!code) return;
    fetch(BASE + '/api/add-cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=apply_coupon&code=${code}`
    })
    .then(r => r.json())
    .then(d => { if (d.success) { showToast(d.message); location.reload(); } else showToast(d.message, 'error'); });
}

function removeCoupon() {
    fetch(BASE + '/api/add-cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=remove_coupon'
    }).then(r => r.json()).then(d => { if (d.success) location.reload(); });
}

// ── Payment Method Selection ────────────────────────────────
function selectPayment(el) {
    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type="radio"]').checked = true;
}

// ── Live Search ─────────────────────────────────────────────
let searchTimer;
const searchInput = document.getElementById('searchInput');
if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimer);
        const q = e.target.value.trim();
        if (q.length < 2) { document.getElementById('searchResults')?.classList.remove('show'); return; }
        searchTimer = setTimeout(() => {
            fetch(BASE + '/user/explore.php?search=' + encodeURIComponent(q) + '&ajax=1')
            .then(r => r.text())
            .then(html => {
                const sr = document.getElementById('searchResults');
                if (sr) { sr.innerHTML = html; sr.classList.add('show'); }
            });
        }, 300);
    });
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.nav-search')) document.getElementById('searchResults')?.classList.remove('show');
    });
}

// ── Image Preview (admin) ───────────────────────────────────
function previewImage(input, previewId) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (e) => {
        const prev = document.getElementById(previewId);
        if (prev) prev.innerHTML = `<img src="${e.target.result}">`;
    };
    reader.readAsDataURL(file);
}

// ── Confirm Delete ──────────────────────────────────────────
function confirmDelete(msg) {
    return confirm(msg || 'Are you sure you want to delete this?');
}

// ── Product image transition style ──────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const mainImg = document.getElementById('mainProductImg');
    if (mainImg) mainImg.style.transition = 'opacity .15s ease';
});

// ════════════════════════════════════════════════════════════
// ADMIN PRODUCT IMAGE PREVIEW
// ════════════════════════════════════════════════════════════
//
// Called by: onchange="previewImage(this, 'imgPreview')"
// in admin/add-product.php and admin/edit-product.php
//
// What it does:
//   1. Reads the selected file using FileReader
//   2. Replaces the upload placeholder with a live preview
//   3. Shows the filename below the preview
//
// The actual file is uploaded on form submit (standard multipart).
// The DB stores only the filename — see getProductImage() in product.php
//
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (!preview || !input.files || !input.files[0]) return;

    const file = input.files[0];
    const reader = new FileReader();

    reader.onload = (e) => {
        // Replace whatever is inside the preview div with the image
        preview.innerHTML = `
            <img src="${e.target.result}"
                 style="width:100%;height:200px;object-fit:contain;border-radius:6px;display:block">
            <p style="font-size:.75rem;color:var(--text3);text-align:center;margin:.4rem 0 0;padding-bottom:.4rem">
                ${file.name} &nbsp;(${(file.size / 1024).toFixed(0)} KB)
            </p>`;
    };
    reader.readAsDataURL(file);
}

// ── Drag & Drop for image upload areas ──────────────────────
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.img-preview').forEach(zone => {
        zone.addEventListener('dragover', (e) => {
            e.preventDefault();
            zone.style.borderColor = 'var(--primary)';
            zone.style.background  = 'rgba(17,153,158,.05)';
        });
        zone.addEventListener('dragleave', () => {
            zone.style.borderColor = '';
            zone.style.background  = '';
        });
        zone.addEventListener('drop', (e) => {
            e.preventDefault();
            zone.style.borderColor = '';
            zone.style.background  = '';
            const fileInput = zone.closest('.form-group')?.querySelector('input[type="file"]');
            if (!fileInput || !e.dataTransfer.files.length) return;
            // Transfer dropped files to the input
            const dt = new DataTransfer();
            dt.items.add(e.dataTransfer.files[0]);
            fileInput.files = dt.files;
            // Trigger preview
            const previewId = zone.id;
            if (previewId) previewImage(fileInput, previewId);
        });
    });
});
