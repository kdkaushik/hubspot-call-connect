<?php

/**
 * Twilio Integration with HubSpot
 * 
 * Example webhook handler for Twilio call events
 * 
 * @author KD Kaushik <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 */

require_once __DIR__ . '/../src/HubSpotCallLogger.php';

// Configuration
$hubspotToken = 'your-hubspot-access-token';
$callLogger = new HubSpotCallLogger($hubspotToken);

// Verify Twilio webhook (optional but recommended)
$twilioSignature = $_SERVER['HTTP_X_TWILIO_SIGNATURE'] ?? '';
// Add signature verification here if needed

// Get Twilio webhook data
$twilioData = $_POST;

if (empty($twilioData)) {
    // Simulate Twilio data for testing
    $twilioData = [
        'CallSid' => 'CA1234567890abcdef',
        'From' => '+15551234567',
        'To' => '+15559876543',
        'CallStatus' => 'completed',
        'Direction' => 'outbound-api',
        'Duration' => '180',
        'StartTime' => '2024-01-15 10:30:00',
        'RecordingUrl' => 'https://api.twilio.com/recordings/RE1234567890.mp3'
    ];
}

// Map Twilio data to HubSpot format
$callData = [
    'title' => 'Twilio Call - ' . ucfirst($twilioData['Direction'] ?? 'Unknown'),
    'notes' => 'Call processed via Twilio. Call SID: ' . ($twilioData['CallSid'] ?? 'Unknown'),
    'duration' => ($twilioData['Duration'] ?? 0) * 1000, // Convert to milliseconds
    'fromNumber' => $twilioData['From'] ?? '',
    'toNumber' => $twilioData['To'] ?? '',
    'outcome' => mapTwilioStatus($twilioData['CallStatus'] ?? 'unknown'),
    'direction' => mapTwilioDirection($twilioData['Direction'] ?? 'outbound'),
    'recordingUrl' => $twilioData['RecordingUrl'] ?? '',
    'timestamp' => isset($twilioData['StartTime']) ? strtotime($twilioData['StartTime']) * 1000 : time() * 1000
];

try {
    $result = $callLogger->logCall($callData);
    
    // Respond to Twilio
    header('Content-Type: application/xml');
    echo '<?xml version="1.0" encoding="UTF-8"?><Response></Response>';
    
    // Log success
    error_log("Twilio call logged to HubSpot: " . $result->getId());
    
} catch (Exception $e) {
    error_log("Twilio integration error: " . $e->getMessage());
    http_response_code(500);
}

/**
 * Map Twilio call status to HubSpot outcomes
 */
function mapTwilioStatus($status)
{
    $mapping = [
        'completed' => 'COMPLETED',
        'busy' => 'BUSY',
        'no-answer' => 'NO_ANSWER',
        'failed' => 'FAILED',
        'canceled' => 'FAILED'
    ];
    
    return $mapping[$status] ?? 'COMPLETED';
}

/**
 * Map Twilio direction to HubSpot direction
 */
function mapTwilioDirection($direction)
{
    return (strpos($direction, 'inbound') !== false) ? 'INBOUND' : 'OUTBOUND';
}