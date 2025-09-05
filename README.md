# HubSpot VoIP Integration Wrapper

A PHP wrapper for integrating VoIP systems with HubSpot CRM to log calls, meetings, and communication activities.

## 🚀 Supported VoIP Systems

This wrapper can be used to connect any VoIP system to HubSpot:
- **3CX** - IP PBX system
- **Twilio** - Cloud communications platform
- **Asterisk** - Open source PBX
- **Grandstream** - IP telephony solutions
- **Telnyx** - Global connectivity platform
- **OpenSIPS** - SIP server
- **Kamailio** - SIP server
- **FreePBX** - Open source PBX
- **Avaya** - Enterprise communications
- **Cisco** - Unified communications

## 📋 Features

- ✅ Log inbound/outbound calls
- ✅ Track call duration and outcomes
- ✅ Store call recordings
- ✅ Associate calls with HubSpot contacts
- ✅ Search and filter calls
- ✅ Update call information
- ✅ Support for missed calls and voicemails

## 🛠 Installation

1. Install via Composer:
```bash
composer require hubspot/api-client
```

2. Clone or download this repository
3. Include the wrapper in your project

## 🔧 Configuration

1. Get your HubSpot Private App Access Token:
   - Go to HubSpot Settings → Integrations → Private Apps
   - Create a new private app
   - Enable CRM scopes: `crm.objects.calls.read`, `crm.objects.calls.write`
   - Copy the access token

2. Initialize the wrapper:
```php
require_once 'src/HubSpotCallLogger.php';
$callLogger = new HubSpotCallLogger('your-access-token');
```

## 📖 Usage Examples

See `examples/` directory for complete usage examples.

## 📁 Project Structure

```
├── src/
│   ├── HubSpotCallLogger.php      # Main wrapper class
│   ├── HubSpotMeetingLogger.php   # Meeting logging
│   └── HubSpotEmailLogger.php     # Email logging
├── examples/
│   ├── call_logging.php           # Call logging examples
│   ├── 3cx_integration.php        # 3CX specific integration
│   └── twilio_integration.php     # Twilio webhook example
├── config/
│   └── config.example.php         # Configuration template
└── docs/
    └── API.md                     # API documentation
```

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📧 Contact

**Developer:** KD Kaushik  
**Email:** kdkaushik@gmail.com  
**Website:** https://voipbuilder.com

## 📄 License

MIT License - see LICENSE file for details.

## 🔗 Links

- [HubSpot API Documentation](https://developers.hubspot.com/docs/api/overview)
- [VoIP Builder](https://voipbuilder.com) - VoIP Solutions & Consulting