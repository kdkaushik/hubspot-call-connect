# HubSpot VoIP Integration API Documentation

## Overview

This wrapper provides a simple PHP interface for integrating VoIP systems with HubSpot CRM. It supports logging calls, meetings, and emails from various VoIP platforms.

## Supported VoIP Systems

- **3CX** - IP PBX system
- **Twilio** - Cloud communications platform  
- **Asterisk** - Open source PBX
- **Grandstream** - IP telephony solutions
- **Telnyx** - Global connectivity platform
- **OpenSIPS** - SIP server
- **Kamailio** - SIP server
- **FreePBX** - Open source PBX

## Classes

### HubSpotCallLogger

Main class for logging call activities to HubSpot.

#### Constructor
```php
$callLogger = new HubSpotCallLogger($accessToken);
```

#### Methods

##### logCall($callData)
Log a call to HubSpot CRM.

**Parameters:**
- `$callData` (array): Call information

**Call Data Structure:**
```php
$callData = [
    'title' => 'Call title',
    'notes' => 'Call notes/description',
    'duration' => 300000, // Duration in milliseconds
    'fromNumber' => '+1234567890',
    'toNumber' => '+0987654321',
    'outcome' => 'COMPLETED', // COMPLETED, NO_ANSWER, BUSY, FAILED
    'direction' => 'OUTBOUND', // INBOUND, OUTBOUND
    'recordingUrl' => 'https://example.com/recording.mp3',
    'timestamp' => 1642234567000, // Unix timestamp in milliseconds
    'contactId' => '12345' // Optional: HubSpot contact ID
];
```

**Returns:** HubSpot API response object

##### getCall($callId)
Retrieve a call by HubSpot ID.

**Parameters:**
- `$callId` (string): HubSpot call ID

**Returns:** Call object

##### updateCall($callId, $properties)
Update an existing call.

**Parameters:**
- `$callId` (string): HubSpot call ID
- `$properties` (array): Properties to update

##### searchCalls($filters, $limit)
Search calls by criteria.

**Parameters:**
- `$filters` (array): Search filters
- `$limit` (int): Maximum results (default: 10)

**Example:**
```php
$calls = $callLogger->searchCalls([
    'hs_call_from_number' => '+1234567890'
], 20);
```

##### deleteCall($callId)
Archive/delete a call.

**Parameters:**
- `$callId` (string): HubSpot call ID

##### getAllCalls($limit, $after)
Get all calls with pagination.

**Parameters:**
- `$limit` (int): Results per page (default: 100)
- `$after` (string): Pagination cursor

### HubSpotMeetingLogger

Class for logging meetings to HubSpot.

#### logMeeting($meetingData)
```php
$meetingData = [
    'title' => 'Meeting title',
    'notes' => 'Meeting notes',
    'startTime' => 1642234567000,
    'endTime' => 1642238167000,
    'location' => 'Video Call',
    'outcome' => 'COMPLETED',
    'contactId' => '12345'
];
```

### HubSpotEmailLogger

Class for logging emails to HubSpot.

#### logEmail($emailData)
```php
$emailData = [
    'subject' => 'Email subject',
    'body' => 'Email content',
    'direction' => 'EMAIL',
    'status' => 'SENT',
    'timestamp' => 1642234567000,
    'contactId' => '12345'
];
```

## Call Outcomes

- `COMPLETED` - Call was answered and completed
- `NO_ANSWER` - Call was not answered
- `BUSY` - Line was busy
- `FAILED` - Call failed to connect

## Call Directions

- `INBOUND` - Incoming call
- `OUTBOUND` - Outgoing call

## Error Handling

All methods throw exceptions on API errors. Wrap calls in try-catch blocks:

```php
try {
    $result = $callLogger->logCall($callData);
    echo "Success: " . $result->getId();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
```

## Contact Association

To associate calls with HubSpot contacts, include the `contactId` in your call data:

```php
$callData['contactId'] = '12345'; // HubSpot contact ID
```

## Recording URLs

Store call recording URLs in the `recordingUrl` field. Ensure URLs are publicly accessible or use signed URLs for security.

## Webhook Integration

For real-time integration, set up webhooks in your VoIP system to call your PHP scripts when calls occur.

### 3CX Webhook Setup
1. Go to 3CX Management Console
2. Navigate to Settings > Webhooks
3. Add webhook URL: `https://yourdomain.com/3cx_integration.php`

### Twilio Webhook Setup
1. Go to Twilio Console
2. Configure webhook URL in your phone number settings
3. Set URL: `https://yourdomain.com/twilio_integration.php`

## Rate Limits

HubSpot API has rate limits:
- 100 requests per 10 seconds for most endpoints
- Consider implementing queuing for high-volume scenarios

## Contact

**Developer:** KD Kaushik  
**Email:** kdkaushik@gmail.com  
**Website:** https://voipbuilder.com