<?php
/**
 * AI Chatbot Functions — Claude API / OpenAI API with fallback
 */

function sendAIMessage($userMessage, $sessionId = null) {
    $provider = getSetting('ai_provider', 'claude');
    $apiKey = getSetting('ai_api_key', '');

    // Save user message
    saveChatMessage('user', $userMessage, $sessionId);

    // If no API key, use fallback
    if (empty($apiKey)) {
        $response = fallbackAIResponse($userMessage);
        saveChatMessage('assistant', $response, $sessionId);
        return $response;
    }

    $context = getProductContext();
    $history = getChatHistory($sessionId, 10);

    if ($provider === 'openai') {
        $response = callOpenAI($userMessage, $context, $history, $apiKey);
    } else {
        $response = callClaude($userMessage, $context, $history, $apiKey);
    }

    saveChatMessage('assistant', $response, $sessionId);
    return $response;
}

function callClaude($message, $context, $history, $apiKey) {
    $model = getSetting('ai_model', 'claude-sonnet-4-20250514');
    $systemPrompt = getSystemPrompt($context);

    $messages = [];
    foreach ($history as $h) {
        $messages[] = ['role'=>$h['role'], 'content'=>$h['message']];
    }
    $messages[] = ['role'=>'user', 'content'=>$message];

    $ch = curl_init('https://api.anthropic.com/v1/messages');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            'model' => $model,
            'max_tokens' => 1024,
            'system' => $systemPrompt,
            'messages' => $messages,
        ]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'x-api-key: '.$apiKey,
            'anthropic-version: 2023-06-01',
        ],
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        return $data['content'][0]['text'] ?? 'Sorry, I could not process that.';
    }
    return fallbackAIResponse($message);
}

function callOpenAI($message, $context, $history, $apiKey) {
    $messages = [['role'=>'system','content'=>getSystemPrompt($context)]];
    foreach ($history as $h) {
        $messages[] = ['role'=>$h['role'],'content'=>$h['message']];
    }
    $messages[] = ['role'=>'user','content'=>$message];

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode([
            'model' => 'gpt-4o-mini',
            'messages' => $messages,
            'max_tokens' => 1024,
        ]),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer '.$apiKey,
        ],
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode === 200) {
        $data = json_decode($response, true);
        return $data['choices'][0]['message']['content'] ?? 'Sorry, I could not process that.';
    }
    return fallbackAIResponse($message);
}

function getSystemPrompt($context) {
    $siteName = getSetting('site_name', 'ShopVibe');
    return "You are a friendly AI shopping assistant for {$siteName}. Help users find products, compare items, answer FAQs, and assist with orders. Be concise and helpful. When recommending products, use the product data provided.\n\nAvailable Products:\n{$context}\n\nGuidelines:\n- Recommend products from our catalog when relevant\n- Format product names in **bold**\n- Include prices with ₹ symbol\n- If asked about orders, suggest checking the Orders page\n- Be warm, helpful, and concise";
}

function getProductContext() {
    $db = getDB();
    $products = $db->query("SELECT name,price,sale_price,brand,category_id,stock,rating FROM products WHERE is_active=1 ORDER BY rating DESC LIMIT 50")->fetchAll();
    $lines = [];
    foreach ($products as $p) {
        $price = $p['sale_price'] && $p['sale_price']<$p['price'] ? $p['sale_price'] : $p['price'];
        $lines[] = "- {$p['name']} (₹".number_format($price,0).") Brand:{$p['brand']} Rating:{$p['rating']} Stock:{$p['stock']}";
    }
    return implode("\n", $lines);
}

function saveChatMessage($role, $message, $sessionId = null) {
    $db = getDB();
    $userId = isLoggedIn() ? $_SESSION['user_id'] : null;
    $sid = $sessionId ?? session_id();
    $db->prepare("INSERT INTO chat_history (user_id,session_id,role,message) VALUES(?,?,?,?)")->execute([$userId,$sid,$role,$message]);
}

function getChatHistory($sessionId = null, $limit = 20) {
    $db = getDB();
    $sid = $sessionId ?? session_id();
    if (isLoggedIn()) {
        $s = $db->prepare("SELECT role,message FROM chat_history WHERE (user_id=? OR session_id=?) ORDER BY created_at DESC LIMIT ?");
        $s->execute([$_SESSION['user_id'], $sid, $limit]);
    } else {
        $s = $db->prepare("SELECT role,message FROM chat_history WHERE session_id=? ORDER BY created_at DESC LIMIT ?");
        $s->execute([$sid, $limit]);
    }
    return array_reverse($s->fetchAll());
}

function fallbackAIResponse($message) {
    $msg = strtolower($message);
    $db = getDB();

    // Product search
    if (preg_match('/(show|find|search|recommend|suggest|best|top|cheap|under|below)\b/i', $msg)) {
        $priceMatch = null;
        if (preg_match('/(?:under|below|within|budget)\s*₹?\s*(\d[\d,]*)/i', $msg, $m)) {
            $priceMatch = (float)str_replace(',','',$m[1]);
        }
        $keywords = preg_replace('/\b(show|find|search|me|the|best|top|under|below|within|budget|recommend|suggest|please|can|you|i|want|need|looking|for|a|an|some|good|₹|\d+)\b/i', '', $msg);
        $keywords = trim(preg_replace('/\s+/', ' ', $keywords));

        $sql = "SELECT name,price,sale_price,slug,rating FROM products WHERE is_active=1";
        $params = [];
        if (!empty($keywords)) {
            $sql .= " AND (name LIKE ? OR brand LIKE ? OR description LIKE ?)";
            $k = "%{$keywords}%";
            array_push($params, $k, $k, $k);
        }
        if ($priceMatch) {
            $sql .= " AND COALESCE(sale_price,price) <= ?";
            $params[] = $priceMatch;
        }
        $sql .= " ORDER BY rating DESC LIMIT 5";
        $s = $db->prepare($sql);
        $s->execute($params);
        $products = $s->fetchAll();

        if (!empty($products)) {
            $response = "Here are some recommendations:\n\n";
            foreach ($products as $p) {
                $price = $p['sale_price']&&$p['sale_price']<$p['price'] ? $p['sale_price'] : $p['price'];
                $response .= "• **{$p['name']}** — ₹".number_format($price,0)." ⭐{$p['rating']}\n";
            }
            $response .= "\nClick on any product to view details!";
            return $response;
        }
        return "I couldn't find products matching your criteria. Try browsing our **Explore** page for more options!";
    }

    // FAQs
    if (strpos($msg,'shipping')!==false||strpos($msg,'delivery')!==false) {
        $charge = getSetting('delivery_charge','49');
        $free = getSetting('free_delivery_above','499');
        return "🚚 **Shipping Info:**\n- Delivery charge: ₹{$charge}\n- Free delivery on orders above ₹{$free}\n- Estimated delivery: 3-7 business days";
    }
    if (strpos($msg,'return')!==false||strpos($msg,'refund')!==false) {
        return "↩️ **Returns & Refunds:**\n- 7-day return policy on most items\n- Refunds processed within 5-7 business days\n- Contact support for return requests";
    }
    if (strpos($msg,'payment')!==false||strpos($msg,'pay')!==false) {
        return "💳 **Payment Methods:**\n- Cash on Delivery (COD)\n- Razorpay (Cards, UPI, Wallets)\n- Stripe (International Cards)\n\nAll payments are secure and encrypted!";
    }
    if (strpos($msg,'order')!==false||strpos($msg,'track')!==false) {
        return "📦 **Order Help:**\n- Check your order status on the **Orders** page\n- Login to your account to view order history\n- Contact support for any order issues";
    }
    if (strpos($msg,'hello')!==false||strpos($msg,'hi')!==false||strpos($msg,'hey')!==false) {
        return "👋 Hello! Welcome to **".getSetting('site_name','ShopVibe')."**! How can I help you today?\n\nI can:\n- 🔍 Help find products\n- 💡 Give recommendations\n- ❓ Answer questions about shipping, payments, returns\n- 📦 Help with order queries";
    }

    return "I'm here to help! You can ask me to:\n- **Find products** (e.g., \"Show me laptops under ₹50,000\")\n- **Get recommendations** (e.g., \"Best headphones\")\n- **Answer questions** about shipping, payments, returns, or orders\n\nWhat would you like to know?";
}
