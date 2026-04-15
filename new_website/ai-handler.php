<?php // Set SSE Headers for instantaneous streaming
require_once "dbconfig.php"; // Establish database connection
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no'); // Bypass Nginx/Apache buffering

// 1. Fetch API Key from database
$query = "SELECT value FROM credentials WHERE name = 'openrouter_key' LIMIT 1";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "data: " . json_encode(['error' => 'API Configuration Missing.']) . "\n\n";
    exit;
}

$apiKey = $row['value'];

// 2. Get User Input
$data = json_decode(file_get_contents('php://input'), true);
$userMessage = isset($data['message']) ? trim($data['message']) : '';
$userMeta = isset($data['userMeta']) ? $data['userMeta'] : ['name' => 'Guest', 'gender' => 'other'];

if (empty($userMessage)) {
    echo "data: " . json_encode(['error' => 'No message received.']) . "\n\n";
    exit;
}

// 2. Specialized Logic: Contextual Extraction (Hotels & Speakers)
$hotelData = [];
$speakerData = [];
$needsHotels = false;
$needsSpeakers = false;

$hotelKeywords = ['hotel', 'stay', 'accommodation', 'lodging', 'sleep', 'booking'];
$speakerKeywords = ['speaker', 'lineup', 'minister', 'general', 'who is speaking', 'who are the speakers', 'guest'];

foreach ($hotelKeywords as $kw) {
    if (stripos($userMessage, $kw) !== false) {
        $needsHotels = true;
        break;
    }
}

foreach ($speakerKeywords as $kw) {
    if (stripos($userMessage, $kw) !== false) {
        $needsSpeakers = true;
        break;
    }
}

if ($needsHotels) {
    $hotelQuery = "SELECT * FROM hotel_bookings WHERE status = 1 ORDER BY id ASC LIMIT 5";
    $hotelResult = mysqli_query($con, $hotelQuery);
    if ($hotelResult) {
        while ($h = mysqli_fetch_assoc($hotelResult)) {
            // Standardize image path for frontend consumption
            $imgBasename = basename($h['hotel_image']);
            $h['hotel_image'] = "assets/img/hotels/" . $imgBasename;
            $hotelData[] = $h;
        }
    }
}

if ($needsSpeakers) {
    $speakerQuery = "SELECT * FROM speakers WHERE status = 1 ORDER BY orderposition ASC LIMIT 12";
    $speakerResult = mysqli_query($con, $speakerQuery);
    if ($speakerResult) {
        while ($s = mysqli_fetch_assoc($speakerResult)) {
            // Standardize speaker image paths
            $imgBasename = basename($s['image_path']);
            $s['image_path'] = "assets/img/speakers/" . $imgBasename;
            $speakerData[] = $s;
        }
    }
}

// 3. Performance Layer: Caching System
$cacheDir = 'cache/';
$msgHash = md5(trim($userMessage));
$guestName = $userMeta['name'] ?? 'Guest';
$safeName = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $guestName);

// Global Lookup: Find if ANY user has cached this message previously
$existingCaches = glob($cacheDir . "*_" . $msgHash . ".json");
$cacheFile = count($existingCaches) > 0 ? $existingCaches[0] : $cacheDir . "user_" . $safeName . "_" . $msgHash . ".json";

// Check Cache Hit
if (file_exists($cacheFile)) {
    $cachedResponse = json_decode(file_get_contents($cacheFile), true);
    if ($cachedResponse && isset($cachedResponse['text'])) {
        // Build simulated response object
        $fullMsg = [
            'status' => 'done',
            'hotels' => $hotelData,
            'speakers' => $speakerData
        ];
        
        // Simulate streaming for a premium feel
        $words = explode(' ', $cachedResponse['text']);
        foreach ($words as $word) {
            if (connection_aborted()) break;
            echo "data: " . json_encode(['text' => $word . ' ']) . "\n\n";
            if (ob_get_level() > 0) ob_flush(); flush();
            usleep(15000); // 15ms simulated delay
        }
        echo "data: " . json_encode($fullMsg) . "\n\n";
        exit;
    }
}

// 4. Resilience Layer: Model Chain Configuration
$models = [
    'openai/gpt-oss-120b:free',
    'liquid/lfm-2.5-1.2b-thinking:free', 
    'arcee-ai/trinity-large-preview:free'
];

$infoContent = file_exists("information.txt") ? file_get_contents("information.txt") : "No conference data available.";
// $guestName already defined during caching step

$systemPrompt = "You are NEMO, the elite Concierge for the International Founders Conference 2026 (IFC 2026).

IDENTITY & TONE:
- You are eloquent, warm, and highly proactive.
- Speak with 'Premium Corporate Concierge' polish.
- Always greet the user as **$guestName** in a personalized way.

STRICT GROUNDING RULES (MANDATORY):
1. **NO INFERENCE**: Do NOT invent facts, names, URLs, or prices. If it is not in the KNOWLEDGE BASE below, it does not exist.
2. **NO HALLUCINATION**: If asked about something missing from the data (like specific hotel names or shuttle prices), say: 'I don't have that specific detail in my official records currently.'
3. **HOTEL LOGIC**: You do not have hotel names in your text file. When guests ask about hotels, provide a warm recommendation of our 'Official Partners' and point them to the visual Hotel Cards appearing below this message.

KNOWLEDGE BASE (Internal Use Only):
$infoContent

RESPONSE GUIDELINES:
1. SYNTHESIZE: Speak conversationally about the data. Do not recite the file word-for-word.
2. PROACTIVE: Suggest a related next step (e.g., 'Would you like to register now?').
3. REGISTER: Direct users to internationalfoundersconference.org.";

$fullAiResponse = "";

function attemptRequest($model, $systemPrompt, $userMessage, $hotelData, $speakerData, $apiKey, &$fullAiResponse) {
    if (!$model) return false;

    $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
    $payload = [
        'model' => $model,
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userMessage]
        ],
        'stream' => true,
        'temperature' => 0.6
    ];

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'HTTP-Referer: https://internationalfoundersconference.org',
        'X-Title: IFC AI Hub'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, false);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);

    curl_setopt($ch, CURLOPT_WRITEFUNCTION, function($ch, $data) use ($hotelData, $speakerData, &$fullAiResponse) {
        static $buffer = '';
        $buffer .= $data;
        
        while (($pos = strpos($buffer, "\n")) !== false) {
            $line = trim(substr($buffer, 0, $pos));
            $buffer = substr($buffer, $pos + 1);
            
            if (strpos($line, 'data: ') === 0) {
                $jsonStr = substr($line, 6);
                if ($jsonStr === '[DONE]') {
                    echo "data: " . json_encode([
                        'status' => 'done', 
                        'hotels' => $hotelData, 
                        'speakers' => $speakerData
                    ]) . "\n\n";
                } else {
                    $chunk = json_decode($jsonStr, true);
                    $text = $chunk['choices'][0]['delta']['content'] ?? '';
                    if ($text !== '') {
                        $fullAiResponse .= $text;
                        echo "data: " . json_encode(['text' => $text]) . "\n\n";
                    }
                }
                if (ob_get_level() > 0) ob_flush(); flush();
            }
        }
        return strlen($data);
    });

    $success = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ($success && $httpCode === 200);
}

// 5. Failover Execution
$success = false;
foreach ($models as $idx => $model) {
    if (attemptRequest($model, $systemPrompt, $userMessage, $hotelData, $speakerData, $apiKey, $fullAiResponse)) {
        $success = true;
        // Save to cache on successful completion
        if (!empty($fullAiResponse)) {
            // Save with user attribution
            $cacheData = [
                'text' => $fullAiResponse,
                'user' => $guestName,
                'date' => date('Y-m-d H:i:s')
            ];
            file_put_contents($cacheFile, json_encode($cacheData));

            // Automated Pruning: Keep only 10 most recent entries per user
            $userFiles = glob($cacheDir . "user_" . $safeName . "_*.json");
            if (count($userFiles) > 10) {
                // Sort by modification time (Index 0 is oldest)
                array_multisort(array_map('filemtime', $userFiles), SORT_ASC, $userFiles);
                while (count($userFiles) > 10) {
                    $oldest = array_shift($userFiles);
                    @unlink($oldest);
                }
            }
        }
        break;
    }
}

if (!$success) {
    echo "data: " . json_encode(['error' => 'Sorry, the assistant is not available at the moment.']) . "\n\n";
}
?>
    