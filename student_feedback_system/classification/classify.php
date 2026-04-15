<?php
// classification/classify.php

function classify_feedback($feedback_text) {
    
    // First, try Gemini AI (recommended for better accuracy)
    $result = call_gemini_for_classification($feedback_text);
    
    if ($result !== false) {
        return $result;
    }
    
    // Fallback to improved rule-based if Gemini fails or no API key
    return rule_based_classification($feedback_text);
}

function call_gemini_for_classification($feedback_text) {
    
    // === PUT YOUR GEMINI API KEY HERE ===
    $api_key = "AIzaSyCyBEaZ1FqavS00BpSvskosOMiDMNNIc1o";   // Get free key from https://aistudio.google.com/app/apikey
    
    if (empty($api_key) || $api_key === "AIzaSyCyBEaZ1FqavS00BpSvskosOMiDMNNIc1o") {
        return false; // Will use fallback
    }
    
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $api_key;
    
    $prompt = "
You are an expert feedback classification assistant for the Department of Computer Science at NEMSU Tagbina Campus.

Your task is to classify student feedback into **exactly one** of these three categories:

1. **COMPLAINT** - Any expression of dissatisfaction, problems, issues, bugs, poor performance, slow service, unfair treatment, errors, or negative experiences. These must remain CONFIDENTIAL and only visible to administrators.

2. **SUGGESTION** - Ideas for improvement, recommendations, requests for new features, changes, or enhancements to existing systems, processes, or facilities.

3. **POSITIVE** (Compliment) - Expressions of praise, thanks, appreciation, satisfaction, or positive comments about faculty, facilities, teaching, or the department in general.

### Classification Guidelines:
- Be very careful with complaints — if there is any hint of dissatisfaction or problem, classify as COMPLAINT.
- Suggestions often contain words like 'suggest', 'should', 'improve', 'add', 'better', 'recommend', 'can we', 'please consider'.
- Positive feedback contains thanks, good job, excellent, well done, satisfied, best, etc.
- If feedback contains both positive and negative parts, prioritize the dominant tone or classify as COMPLAINT if any issue is mentioned.

### Examples:
Feedback: \"The WiFi in the computer lab is very slow and keeps disconnecting during online classes. This is affecting our learning.\"
→ Category: COMPLAINT

Feedback: \"I suggest adding more advanced programming courses like AI and Machine Learning next semester.\"
→ Category: SUGGESTION

Feedback: \"Thank you Prof. Santos for your excellent teaching. Your explanations are very clear and helpful!\"
→ Category: POSITIVE

Feedback: \"The lab equipment is outdated but the instructor is very patient and knowledgeable.\"
→ Category: COMPLAINT (because of the issue with equipment)

Now classify this feedback:

\"{$feedback_text}\"

Respond **strictly in valid JSON format only** with no extra text, no markdown, no explanation outside JSON:

{
  \"category\": \"complaint\" or \"suggestion\" or \"positive\",
  \"confidence\": integer between 70 and 100,
  \"reason\": \"short clear explanation why you chose this category\"
}
";

    $data = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $prompt]
                ]
            ]
        ],
        "generationConfig" => [
            "temperature" => 0.1,     // Low temperature for more consistent classification
            "maxOutputTokens" => 300
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code === 200 && $response) {
        $json = json_decode($response, true);
        
        if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
            $text = trim($json['candidates'][0]['content']['parts'][0]['text']);
            
            // Clean possible markdown code blocks
            $text = preg_replace('/```json\s*|\s*```/', '', $text);
            
            $classified = json_decode($text, true);
            
            if (isset($classified['category'])) {
                $category = strtolower(trim($classified['category']));
                if (in_array($category, ['complaint', 'suggestion', 'positive'])) {
                    return [
                        'category'      => $category,
                        'confidence'    => $classified['confidence'] ?? 85,
                        'reason'        => $classified['reason'] ?? 'Classified by Gemini AI',
                        'classified_at' => date('Y-m-d H:i:s')
                    ];
                }
            }
        }
    }
    
    // If anything fails, return false to trigger fallback
    return false;
}

function rule_based_classification($feedback_text) {
    $text = strtolower(trim($feedback_text));

    if (preg_match('/(bad|poor|issue|problem|slow|error|not working|terrible|worst|bug|disconnect|fail|complaint|frustrat|angry|disappointed|outdated|broken)/', $text)) {
        return [
            'category' => 'complaint',
            'confidence' => 82,
            'reason' => 'Negative indicators and complaint language detected',
            'classified_at' => date('Y-m-d H:i:s')
        ];
    } 
    elseif (preg_match('/(suggest|improve|better|recommend|add|please|should|wish|idea|can we|proposal|enhance|request)/', $text)) {
        return [
            'category' => 'suggestion',
            'confidence' => 80,
            'reason' => 'Improvement or recommendation language detected',
            'classified_at' => date('Y-m-d H:i:s')
        ];
    } 
    else {
        return [
            'category' => 'positive',
            'confidence' => 75,
            'reason' => 'Positive or neutral tone with no complaint or suggestion signals',
            'classified_at' => date('Y-m-d H:i:s')
        ];
    }
}
?>