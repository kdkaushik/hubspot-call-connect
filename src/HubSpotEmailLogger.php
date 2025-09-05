<?php

/**
 * HubSpot Email Logger
 * 
 * A PHP wrapper for logging emails to HubSpot CRM
 * 
 * @author KD Kaushik <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 * @version 1.0.0
 */

require_once __DIR__ . '/../vendor/autoload.php';

use HubSpot\Factory;
use HubSpot\Client\Crm\Objects\Emails\Model\SimplePublicObjectInputForCreate;

class HubSpotEmailLogger
{
    private $hubspot;

    public function __construct($accessToken)
    {
        $this->hubspot = Factory::createWithAccessToken($accessToken);
    }

    /**
     * Log an email to HubSpot
     */
    public function logEmail($emailData)
    {
        $properties = [
            'hs_email_subject' => $emailData['subject'] ?? 'Email',
            'hs_email_text' => $emailData['body'] ?? '',
            'hs_email_direction' => $emailData['direction'] ?? 'EMAIL',
            'hs_email_status' => $emailData['status'] ?? 'SENT',
            'hs_timestamp' => $emailData['timestamp'] ?? time() * 1000
        ];

        $emailInput = new SimplePublicObjectInputForCreate([
            'properties' => $properties
        ]);

        if (!empty($emailData['contactId'])) {
            $emailInput->setAssociations([
                [
                    'to' => ['id' => $emailData['contactId']],
                    'types' => [['associationCategory' => 'HUBSPOT_DEFINED', 'associationTypeId' => 198]]
                ]
            ]);
        }

        return $this->hubspot->crm()->objects()->emails()->basicApi()->create($emailInput);
    }
}