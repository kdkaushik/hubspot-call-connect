<?php

/**
 * 3CX PBX Integration with HubSpot
 * 
 * Example webhook handler for 3CX call events
 * 
 * @author KD Kaushik <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 */

require_once __DIR__ . '/../src/HubSpotCallLogger.php';

// Configuration
$hubspotToken = 'your-hubspot-access-token';
$callLogger = new HubSpotCallLogger($hubspotToken);

// Handle 3CX webhook data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    // Simulate 3CX call data for testing
    $data = [
        'CallId' => '12345',
        'FromNumber' => '+1234567890',
        'ToNumber' => '+0987654321',
        'Duration' => 300, // seconds
        'CallType' => 'Outbound',
        'CallResult' => 'Answered',
        'StartTime' => '2024-01-15T10:30:00Z',
        'RecordingUrl' => 'https://3cx.voipbuilder.com/recordings/call-12345.wav'
    ];
}

// Map 3CX data to HubSpot format
$callData = [
    'title' => '3CX Call - ' . ($data['CallType'] ?? 'Unknown'),
    'notes' => 'Call handled via 3CX PBX system. Duration: ' . ($data['Duration'] ?? 0) . ' seconds',
    'duration' => ($data['Duration'] ?? 0) * 1000, // Convert to milliseconds
    'fromNumber' => $data['FromNumber'] ?? '',
    'toNumber' => $data['ToNumber'] ?? '',
    'outcome' => mapCallResult($data['CallResult'] ?? 'Unknown'),
    'direction' => strtoupper($data['CallType'] ?? 'OUTBOUND'),
    'recordingUrl' => $data['RecordingUrl'] ?? '',
    'timestamp' => isset($data['StartTime']) ? strtotime($data['StartTime']) * 1000 : time() * 1000
];

// Optional: Find contact by phone number
$contactId = findContactByPhone($callLogger, $callData['fromNumber']);
if ($contactId) {
    $callData['contactId'] = $contactId;
}

try {
    $result = $callLogger->logCall($callData);
    
    // Log to file for debugging
    file_put_contents('3cx_integration.log', 
        date('Y-m-d H:i:s') . " - Call logged: " . $result->getId() . "\n", 
        FILE_APPEND
    );
    
    http_response_code(200);
    echo json_encode(['status' => 'success', 'hubspot_id' => $result->getId()]);
    
} catch (Exception $e) {
    file_put_contents('3cx_integration.log', 
        date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n", 
        FILE_APPEND
    );
    
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

/**
 * Map 3CX call results to HubSpot outcomes
 */
function mapCallResult($result)
{
    $mapping = [
        'Answered' => 'COMPLETED',
        'NoAnswer' => 'NO_ANSWER',
        'Busy' => 'BUSY',
        'Failed' => 'FAILED'
    ];
    
    return $mapping[$result] ?? 'COMPLETED';
}

/**
 * Find HubSpot contact by phone number
 */
function findContactByPhone($callLogger, $phoneNumber)
{
    try {
        // This would require additional HubSpot contact search functionality
        // For now, return null - implement based on your needs
        return null;
    } catch (Exception $e) {
        return null;
    }
}