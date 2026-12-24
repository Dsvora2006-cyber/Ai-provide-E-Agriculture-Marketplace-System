<?php
// chatbot_api.php
header('Content-Type: application/json');

// Read JSON input from the frontend fetch request
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

if (!isset($input['message'])) {
    echo json_encode(['response' => 'Sorry, I did not receive a message.']);
    exit;
}

$user_message = strtolower(trim($input['message']));

// Default response
$response = "Hello! I am the AgriAI Agriculture Expert. How can I assist you with your crops, soil health, or farming needs today? 🌾";

// Load FAQs from kb_data.json
$faqs = [];
$kb_file = 'kb_data.json';
if (file_exists($kb_file)) {
    $kb_data = json_decode(file_get_contents($kb_file), true);
    if ($kb_data) {
        foreach ($kb_data as $item) {
            $faqs[] = [
                'keywords' => $item['keywords'],
                'answer' => $item['answer']
            ];
        }
    }
}

$faq_matched = false;
foreach ($faqs as $faq) {
    foreach ($faq['keywords'] as $keyword) {
        if (strpos($user_message, strtolower($keyword)) !== false) {
            $response = $faq['answer'];
            $faq_matched = true;
            break 2;
        }
    }
}

// Simple pattern matching for demo purposes
if (!$faq_matched) {
    if (strpos($user_message, 'hello') !== false || strpos($user_message, 'hi') !== false || strpos($user_message, 'hey') !== false) {
        $response = "Hello! I am the AgriAI Agriculture Expert. How can I assist you with your crops, soil health, or farming needs today? 🌾";
    } elseif (strpos($user_message, 'weather') !== false || strpos($user_message, 'rain') !== false) {
        $response = "You can check the live weather forecasts and smart irrigation advisories for your region directly on our [Weather Advisory](weather.php) page! It includes real-time data and farming tips based on current conditions.";
    } elseif (strpos($user_message, 'price') !== false || strpos($user_message, 'predict') !== false || strpos($user_message, 'market') !== false) {
        // Try to fetch real price data
        include 'db_connect.php';
        $price_info = "";
        $sql = "SELECT name, AVG(price) as avg_price, price_unit FROM crops GROUP BY name LIMIT 5";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            $price_info = "Here are some current average market prices from our listings:\n";
            while ($row = $result->fetch_assoc()) {
                $price_info .= "- " . $row['name'] . ": $" . number_format($row['avg_price'], 2) . " per " . $row['price_unit'] . "\n";
            }
            $price_info .= "\nFor detailed AI forecasts, please visit the [Market Trends](market_trends.php) page!";
            $response = $price_info;
        } else {
            $response = "Our AI price prediction tool uses historical market data to forecast crop prices. You can check the current trends and forecasts on our [Market Trends](market_trends.php) page!";
        }
    } elseif (strpos($user_message, 'contact') !== false || strpos($user_message, 'support') !== false) {
        $response = "You can contact our expert agriculture support team at support@agriai.com or call our helpline at +91 123 456 7890. We are available from 9 AM to 6 PM.";
    }
}

// Simulate AI processing delay (1.5 seconds)
usleep(1500000);

// Send the response back
echo json_encode([
    'response' => $response,
    'session_id' => isset($input['session_id']) ? $input['session_id'] : 'unknown'
]);
?>