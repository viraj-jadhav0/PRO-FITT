<?php

$apiKey = 'AIzaSyD_zZVmUL0e2lONHJJ2_MDxeaqQsyX9mvQ';

$workoutSchedule = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selectedOptions'])) {
    $selectedOptions = $_POST['selectedOptions'];
    $result = generateWorkoutSchedule($selectedOptions, $apiKey);
    if (is_array($result)) {
        $workoutSchedule = $result;
    } else {
        $error = $result;
    }
} else {
    header('Location: Quiz.html');
    exit();
}

function generateWorkoutSchedule($quizResults, $apiKey) {
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' . urlencode($apiKey);
    
    $prompt = "Based on the following quiz results, generate a personalized workout schedule:\n";
    $prompt .= json_encode($quizResults, JSON_PRETTY_PRINT);
    $prompt .= "\n\nPlease provide a detailed weekly workout plan in JSON format with the following structure:
    {
        \"Monday\": [
            {\"name\": \"Exercise Name\", \"duration\": \"Duration\", \"sets\": \"Sets (if applicable)\", \"reps\": \"Reps (if applicable)\"},
        ],
        \"Tuesday\": [
            {\"name\": \"Exercise Name\", \"duration\": \"Duration\"}
        ]
    }
    Note: Include sets and reps only for strength training exercises. For cardio or flexibility exercises, omit these fields.";

    $data = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        return "Error: " . curl_error($ch);
    }
    curl_close($ch);

    if ($httpCode !== 200) {
        return "API Error: Received HTTP code $httpCode";
    }

    $responseData = json_decode($response, true);
    
    if (isset($responseData['error'])) {
        return "API Error: " . $responseData['error']['message'];
    }

    if (!isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
        return "Error: Unexpected API response format";
    }

    $scheduleText = $responseData['candidates'][0]['content']['parts'][0]['text'];
    
    // Extract JSON from the response text
    preg_match('/{.*}/s', $scheduleText, $matches);
    if (empty($matches)) {
        return "Error: Could not find valid JSON in the response";
    }

    $schedule = json_decode($matches[0], true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        return "Error parsing workout schedule: " . json_last_error_msg();
    }

    return $schedule;
}

function renderWorkoutSchedule($schedule) {
    $html = '<div class="workout-schedule">';
    foreach ($schedule as $day => $exercises) {
        $html .= "<h2 class='day-header'>$day</h2>";
        $html .= '<table class="table table-striped">';
        $html .= '<thead><tr><th>#</th><th>Exercise</th><th>Duration</th><th>Sets</th><th>Reps</th></tr></thead>';
        $html .= '<tbody>';
        foreach ($exercises as $index => $exercise) {
            $number = $index + 1;
            $html .= "<tr>";
            $html .= "<td>$number</td>";
            $html .= "<td>" . htmlspecialchars($exercise['name'] ?? 'N/A') . "</td>";
            $html .= "<td>" . htmlspecialchars($exercise['duration'] ?? 'N/A') . "</td>";
            $html .= "<td>" . htmlspecialchars($exercise['sets'] ?? '-') . "</td>";
            $html .= "<td>" . htmlspecialchars($exercise['reps'] ?? '-') . "</td>";
            $html .= "</tr>";
        }
        $html .= '</tbody></table>';
    }
    $html .= '</div>';
    return $html;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Personalized Workout Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('https://picsum.photos/1920/1080?blur=10');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #333;
            font-family: Arial, sans-serif;
        }
        .result-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 5rem;
            margin-bottom: 5rem;
            max-width: 800px;
            width: 100%;
        }
        .workout-schedule table {
            margin-bottom: 2rem;
        }
        .day-header {
            color: #007bff;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
        }
        .table {
            background-color: white;
        }
        .error-message {
            color: red;
            font-weight: bold;
            margin-bottom: 1rem;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="result-container">
            <h1 class="text-center mb-4">Your Personalized Workout Schedule</h1>
            <?php if ($error): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php else: ?>
                <?php echo renderWorkoutSchedule($workoutSchedule); ?>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>