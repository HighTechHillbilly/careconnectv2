<?php
// Filename: careconnect/api/gemini.php
// IMPORTANT: This file requires a Gemini API Key.
// You can get one from Google AI Studio: https://aistudio.google.com/app/apikey

header('Content-Type: application/json');

// --- CONFIGURATION ---
// PASTE YOUR GEMINI API KEY HERE
$geminiApiKey = 'AIzaSyCT1p5HD6nD0gHDvnQZHphpMNKbXq3BeuA'; // IMPORTANT: Replace with your actual Gemini API key

if (empty($geminiApiKey)) {
    echo json_encode(['success' => false, 'message' => 'API key is not configured in gemini.php.']);
    exit;
}

// --- FUNCTION to call Gemini API ---
function callGemini($prompt, $apiKey) {
    $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-preview-05-20:generateContent?key=' . $apiKey;

    $payload = [
        'contents' => [
            [
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ]
    ];

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code !== 200) {
        return ['success' => false, 'message' => 'Error communicating with Gemini API.', 'details' => json_decode($response, true)];
    }

    $result = json_decode($response, true);
    
    if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        return ['success' => true, 'text' => $result['candidates'][0]['content']['parts'][0]['text']];
    } else {
        return ['success' => false, 'message' => 'Unexpected response format from Gemini API.', 'details' => $result];
    }
}


// --- Main Logic: Handle different actions ---
$request_body = json_decode(file_get_contents('php://input'), true);
$action = $request_body['action'] ?? '';

switch ($action) {
    case 'suggest_care_plan':
        $conditions = $request_body['conditions'] ?? 'None';
        $instructions = $request_body['instructions'] ?? 'None';
        
        $prompt = "Act as a senior home care manager. Based on the following client information, generate a concise, non-medical care plan suggestion in simple bullet points. Focus on companionship, daily living assistance, and safety supervision.\n\n";
        $prompt .= "Client's Medical Conditions: " . $conditions . "\n";
        $prompt .= "Special Instructions/Preferences: " . $instructions . "\n\n";
        $prompt .= "Care Plan Suggestions:";

        $response = callGemini($prompt, $geminiApiKey);
        echo json_encode($response);
        break;

    case 'draft_reminder':
        $clientName = $request_body['clientName'] ?? 'Valued Client';
        $invoiceNumber = $request_body['invoiceNumber'] ?? '[Invoice Number]';
        $totalAmount = $request_body['totalAmount'] ?? '$0.00';
        $dueDate = $request_body['dueDate'] ?? '[Due Date]';

        $prompt = "Act as a friendly but professional billing assistant for a home care agency named 'CareConnect'. Draft a short, polite payment reminder email for the following invoice. Use a warm and respectful tone.\n\n";
        $prompt .= "Client Name: " . $clientName . "\n";
        $prompt .= "Invoice Number: " . $invoiceNumber . "\n";
        $prompt .= "Total Amount Due: " . $totalAmount . "\n";
        $prompt .= "Due Date: " . $dueDate . "\n\n";
        $prompt .= "Email Draft:";

        $response = callGemini($prompt, $geminiApiKey);
        echo json_encode($response);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action specified.']);
        break;
}

