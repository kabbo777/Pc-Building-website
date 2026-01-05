<?php
session_start();
include 'DBconnect.php';


$response = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST['question'])) {
    $question = trim($_POST['question']);
    $user_id = $_SESSION['UserID'];


/**
 * ai.php
 * Simple Gemini AI REST API endpoint (secure)
 * Uses environment variable for API key
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// --------------------------------------------------
// 1. Load Gemini API Key from environment
// --------------------------------------------------
$apiKey = getenv('');

if (!$apiKey) {
    http_response_code(500);
    echo json_encode([
        "error" => "GEMINI_API_KEY environment variable not set"
    ]);
    exit;
}

// --------------------------------------------------
// 2. Get user prompt (POST)
// --------------------------------------------------
$prompt = $_POST['prompt'] ?? '';

if (trim($prompt) === '') {
    http_response_code(400);
    echo json_encode([
        "error" => "Prompt is required"
    ]);
    exit;
}

// --------------------------------------------------
// 3. Gemini API endpoint
// --------------------------------------------------
$model = "gemini-2.0-flash";
$url = "https://generativelanguage.googleapis.com/v1beta/models/$model:generateContent";

// --------------------------------------------------
// 4. Request payload
// --------------------------------------------------
$payload = [
    "contents" => [
        [
            "role" => "user",
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ],
    "generationConfig" => [
        "temperature" => 0.7,
        "maxOutputTokens" => 300
    ]
];

// --------------------------------------------------
// 5. Send request using cURL
// --------------------------------------------------
$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "x-goog-api-key: $apiKey"
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);

if ($response === false) {
    http_response_code(500);
    echo json_encode([
        "error" => curl_error($ch)
    ]);
    curl_close($ch);
    exit;
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// --------------------------------------------------
// 6. Decode response
// --------------------------------------------------
$data = json_decode($response, true);

if ($httpCode >= 400) {
    http_response_code($httpCode);
    echo json_encode($data);
    exit;
}

// --------------------------------------------------
// 7. Extract AI text
// --------------------------------------------------
$aiText = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'No response';

// --------------------------------------------------
// 8. Return JSON response
// --------------------------------------------------
echo json_encode([
    "success" => true,
    "prompt" => $prompt,
    "response" => $aiText
]);

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AI Assistant - PC Builder</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-2xl">
    <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">
      Hi <?php echo htmlspecialchars($_SESSION['Name']); ?>, ask me about PC builds!
    </h2>

    <form method="POST" action="ai.php" class="space-y-4">
      <textarea name="question" rows="4" placeholder="Type your question here..."
                class="w-full border rounded p-3" required></textarea>
      <button type="submit"
              class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md">
        Ask AI
      </button>
    </form>

    <?php if (!empty($response)): ?>
      <div class="mt-6 p-4 bg-gray-100 rounded-lg shadow">
        <p class="text-gray-800 font-medium"><?php echo nl2br(htmlspecialchars($response)); ?></p>
      </div>
    <?php endif; ?>

    <div class="mt-8">
      <h3 class="text-xl font-semibold mb-4">Your Past AI Suggestions</h3>
      <ul class="space-y-2">
        <?php
        $stmt = $conn->prepare("SELECT question, answer, created_at FROM recommendations WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
        $stmt->bind_param("i", $_SESSION['UserID']);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            echo "<li class='p-3 bg-gray-50 rounded shadow-sm'>
                    <strong>Q:</strong> " . htmlspecialchars($row['question']) . "<br>
                    <strong>A:</strong> " . htmlspecialchars($row['answer']) . "<br>
                    <span class='text-sm text-gray-500'>Asked on " . htmlspecialchars($row['created_at']) . "</span>
                  </li>";
        }
        $stmt->close();
        ?>
      </ul>
    </div>
  </div>
</body>
</html>
