<?php

/**
 * HubSpot VoIP Integration Configuration
 * 
 * Copy this file to config.php and update with your credentials
 * 
 * @author KD Kaushik <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 */

return [
    // HubSpot Configuration
    'hubspot' => [
        'access_token' => 'your-hubspot-private-app-access-token',
        'client_id' => 'your-oauth-client-id', // Optional for OAuth
        'client_secret' => 'your-oauth-client-secret', // Optional for OAuth
        'refresh_token' => 'your-oauth-refresh-token' // Optional for OAuth
    ],
    
    // VoIP System Configuration
    'voip' => [
        // 3CX Configuration
        '3cx' => [
            'webhook_url' => 'https://yourdomain.com/3cx_integration.php',
            'api_key' => 'your-3cx-api-key',
            'server_url' => 'https://your-3cx-server.com'
        ],
        
        // Twilio Configuration
        'twilio' => [
            'account_sid' => 'your-twilio-account-sid',
            'auth_token' => 'your-twilio-auth-token',
            'webhook_url' => 'https://yourdomain.com/twilio_integration.php'
        ],
        
        // Asterisk Configuration
        'asterisk' => [
            'ami_host' => 'your-asterisk-server.com',
            'ami_port' => 5038,
            'ami_username' => 'your-ami-user',
            'ami_password' => 'your-ami-password'
        ]
    ],
    
    // Logging Configuration
    'logging' => [
        'enabled' => true,
        'log_file' => __DIR__ . '/../logs/integration.log',
        'log_level' => 'INFO' // DEBUG, INFO, WARNING, ERROR
    ],
    
    // Contact Matching Configuration
    'contact_matching' => [
        'enabled' => true,
        'match_by_phone' => true,
        'match_by_email' => true,
        'create_if_not_found' => false
    ],
    
    // Call Recording Configuration
    'recordings' => [
        'enabled' => true,
        'storage_path' => '/var/recordings/',
        'public_url_base' => 'https://recordings.voipbuilder.com/',
        'retention_days' => 90
    ]
];