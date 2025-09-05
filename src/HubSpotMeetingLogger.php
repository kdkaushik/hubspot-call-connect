<?php

/**
 * HubSpot Meeting Logger
 * 
 * A PHP wrapper for logging meetings to HubSpot CRM
 * 
 * @author KD Kaushik <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 * @version 1.0.0
 */

require_once __DIR__ . '/../vendor/autoload.php';

use HubSpot\Factory;
use HubSpot\Client\Crm\Objects\Meetings\Model\SimplePublicObjectInputForCreate;

class HubSpotMeetingLogger
{
    private $hubspot;

    public function __construct($accessToken)
    {
        $this->hubspot = Factory::createWithAccessToken($accessToken);
    }

    /**
     * Log a meeting to HubSpot
     */
    public function logMeeting($meetingData)
    {
        $properties = [
            'hs_meeting_title' => $meetingData['title'] ?? 'Meeting',
            'hs_meeting_body' => $meetingData['notes'] ?? '',
            'hs_meeting_start_time' => $meetingData['startTime'] ?? time() * 1000,
            'hs_meeting_end_time' => $meetingData['endTime'] ?? (time() + 3600) * 1000,
            'hs_meeting_location' => $meetingData['location'] ?? 'Video Call',
            'hs_meeting_outcome' => $meetingData['outcome'] ?? 'COMPLETED'
        ];

        $meetingInput = new SimplePublicObjectInputForCreate([
            'properties' => $properties
        ]);

        if (!empty($meetingData['contactId'])) {
            $meetingInput->setAssociations([
                [
                    'to' => ['id' => $meetingData['contactId']],
                    'types' => [['associationCategory' => 'HUBSPOT_DEFINED', 'associationTypeId' => 199]]
                ]
            ]);
        }

        return $this->hubspot->crm()->objects()->meetings()->basicApi()->create($meetingInput);
    }
}