<?php

/**
 * HubSpot Call Logger
 * 
 * A PHP wrapper for logging VoIP calls to HubSpot CRM
 * Supports integration with 3CX, Twilio, Asterisk, Grandstream, Telnyx, OpenSIPS, Kamailio and more
 * 
 * @author KD Kaushik <kdkaushik@gmail.com>
 * @website https://voipbuilder.com
 * @version 1.0.0
 */

require_once __DIR__ . '/../vendor/autoload.php';

use HubSpot\Factory;
use HubSpot\Client\Crm\Objects\Calls\Model\SimplePublicObjectInputForCreate;
use HubSpot\Client\Crm\Objects\Calls\Model\SimplePublicObjectInput;
use HubSpot\Client\Crm\Objects\Calls\Model\PublicObjectSearchRequest;

class HubSpotCallLogger
{
    private $hubspot;
    private $accessToken;

    public function __construct($accessToken)
    {
        $this->accessToken = $accessToken;
        $this->hubspot = Factory::createWithAccessToken($accessToken);
    }

    /**
     * Log a call to HubSpot
     * 
     * @param array $callData Call information
     * @return object HubSpot API response
     */
    public function logCall($callData)
    {
        $properties = [
            'hs_call_title' => $callData['title'] ?? 'Phone Call',
            'hs_call_body' => $callData['notes'] ?? '',
            'hs_call_duration' => $callData['duration'] ?? 0,
            'hs_call_from_number' => $callData['fromNumber'] ?? '',
            'hs_call_to_number' => $callData['toNumber'] ?? '',
            'hs_call_status' => $callData['outcome'] ?? 'COMPLETED',
            'hs_call_direction' => $callData['direction'] ?? 'OUTBOUND',
            'hs_call_recording_url' => $callData['recordingUrl'] ?? '',
            'hs_timestamp' => $callData['timestamp'] ?? time() * 1000
        ];

        $callInput = new SimplePublicObjectInputForCreate([
            'properties' => $properties
        ]);

        // Associate with contact if provided
        if (!empty($callData['contactId'])) {
            $callInput->setAssociations([
                [
                    'to' => ['id' => $callData['contactId']],
                    'types' => [['associationCategory' => 'HUBSPOT_DEFINED', 'associationTypeId' => 194]]
                ]
            ]);
        }

        return $this->hubspot->crm()->objects()->calls()->basicApi()->create($callInput);
    }

    /**
     * Get call by ID
     */
    public function getCall($callId)
    {
        return $this->hubspot->crm()->objects()->calls()->basicApi()->getById($callId);
    }

    /**
     * Update existing call
     */
    public function updateCall($callId, $properties)
    {
        $updateInput = new SimplePublicObjectInput(['properties' => $properties]);
        return $this->hubspot->crm()->objects()->calls()->basicApi()->update($callId, $updateInput);
    }

    /**
     * Search calls by criteria
     */
    public function searchCalls($filters = [], $limit = 10)
    {
        $searchRequest = new PublicObjectSearchRequest();
        $searchRequest->setLimit($limit);
        
        if (!empty($filters)) {
            $filterGroups = [];
            foreach ($filters as $property => $value) {
                $filterGroups[] = [
                    'filters' => [[
                        'propertyName' => $property,
                        'operator' => 'EQ',
                        'value' => $value
                    ]]
                ];
            }
            $searchRequest->setFilterGroups($filterGroups);
        }

        return $this->hubspot->crm()->objects()->calls()->searchApi()->doSearch($searchRequest);
    }

    /**
     * Delete a call
     */
    public function deleteCall($callId)
    {
        return $this->hubspot->crm()->objects()->calls()->basicApi()->archive($callId);
    }

    /**
     * Get all calls with pagination
     */
    public function getAllCalls($limit = 100, $after = null)
    {
        return $this->hubspot->crm()->objects()->calls()->basicApi()->getPage($limit, $after);
    }
}