<?php

/**
 * HubSpot Call Logging Examples
 * 
 * Demonstrates how to log various types of calls to HubSpot
 * Compatible with all VoIP systems: 3CX, Twilio, Asterisk, Grandstream, etc.
 * 
 * @author KD Kaushik <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 */

require_once __DIR__ . '/../src/HubSpotCallLogger.php';

// Initialize with your HubSpot access token
$accessToken = 'your-hubspot-access-token';
$callLogger = new HubSpotCallLogger($accessToken);

echo "=== HubSpot VoIP Integration Examples ===\n\n";

// Example 1: Successful Outbound Sales Call
echo "1. Logging successful outbound call...\n";
$salesCall = [
    'title' => 'Sales Follow-up Call',
    'notes' => 'Discussed pricing options. Customer interested in premium package. Follow-up scheduled for next week.',
    'duration' => 900000, // 15 minutes in milliseconds
    'fromNumber' => '+1-555-0123',
    'toNumber' => '+1-555-0456',
    'outcome' => 'COMPLETED',
    'direction' => 'OUTBOUND',
    'recordingUrl' => 'https://recordings.voipbuilder.com/call-12345.mp3',
    'timestamp' => time() * 1000,
    'contactId' => '12345' // HubSpot contact ID
];

try {
    $result = $callLogger->logCall($salesCall);
    echo "✓ Call logged successfully. HubSpot ID: " . $result->getId() . "\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// Example 2: Missed Inbound Call
echo "2. Logging missed inbound call...\n";
$missedCall = [
    'title' => 'Missed Call - Customer Support',
    'notes' => 'Customer called regarding billing inquiry. No voicemail left.',
    'duration' => 0,
    'fromNumber' => '+1-555-0789',
    'toNumber' => '+1-555-0123',
    'outcome' => 'NO_ANSWER',
    'direction' => 'INBOUND',
    'timestamp' => time() * 1000
];

try {
    $result = $callLogger->logCall($missedCall);
    echo "✓ Missed call logged. HubSpot ID: " . $result->getId() . "\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// Example 3: Customer Support Call with Recording
echo "3. Logging support call with recording...\n";
$supportCall = [
    'title' => 'Technical Support - Server Issues',
    'notes' => 'Helped customer resolve server connectivity issues. Provided configuration steps.',
    'duration' => 1200000, // 20 minutes
    'fromNumber' => '+1-555-0123',
    'toNumber' => '+1-555-0999',
    'outcome' => 'COMPLETED',
    'direction' => 'OUTBOUND',
    'recordingUrl' => 'https://recordings.voipbuilder.com/support-67890.mp3',
    'timestamp' => time() * 1000,
    'contactId' => '67890'
];

try {
    $result = $callLogger->logCall($supportCall);
    echo "✓ Support call logged with recording. HubSpot ID: " . $result->getId() . "\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n\n";
}

// Example 4: Search calls by phone number
echo "4. Searching calls by phone number...\n";
try {
    $calls = $callLogger->searchCalls(['hs_call_from_number' => '+1-555-0123']);
    echo "✓ Found " . count($calls->getResults()) . " calls from +1-555-0123\n\n";
} catch (Exception $e) {
    echo "✗ Search error: " . $e->getMessage() . "\n\n";
}

// Example 5: Update call with additional information
echo "5. Updating call with follow-up notes...\n";
try {
    // Assuming we have a call ID from previous operations
    $callId = $result->getId();
    $callLogger->updateCall($callId, [
        'hs_call_body' => 'Updated: Customer confirmed purchase. Contract sent via email.'
    ]);
    echo "✓ Call updated with follow-up information\n\n";
} catch (Exception $e) {
    echo "✗ Update error: " . $e->getMessage() . "\n\n";
}

echo "=== Integration Complete ===\n";
echo "Visit https://voipbuilder.com for more VoIP solutions!\n";