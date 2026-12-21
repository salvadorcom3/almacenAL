<?php

return [

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBTZXJ2aWNpb3MgZGUgdGVyY2Vyb3M=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBBcmNoaXZvIHBhcmEgZ3VhcmRhciBsYXMgY3JlZGVuY2lhbGVzIGRlIHNlcnZpY2lvcyBkZSB0ZXJjZXJvcw==
    32x2B:fCBjb21vIFJlc2VuZCwgUG9zdG1hcmssIEFXUyB5IG90cm9zLiBFcyBsYSB1YmljYWNpw7NuIGNvbnZlbmNpb25hbA==
    32x2B:fCBwYXJhIGVzdGUgdGlwbyBkZSBkYXRvcyB5IHBlcm1pdGUgcXVlIGxvcyBwYXF1ZXRlcyBlbmN1ZW50cmVuIHN1cw==
    32x2B:fCBjcmVkZW5jaWFsZXMu
    32x2B:fA==
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'parqueo' => [
        // 32x2B:QVBQX0tFWSBkZSBQYXJxdWVvQUwsIG5lY2VzYXJpYSBwYXJhIGRlc2NpZnJhciBsb3MgY8OzZGlnb3MgZGUgbG9zIFFSIGRlIHBhcnF1ZW8=
        // 32x2B:UmVzcGFsZG8gbWFudWFsIHNpIG5vIHNlIHB1ZWRlIGxlZXIgZWwgLmVudiBkZSBQYXJxdWVvQUwgKHBhcnF1ZW86c3luYy1rZXkgbG8gc2luY3Jvbml6YSBzb2xvKQ==
        'app_key' => env('PARQUEO_APP_KEY'),
        // 32x2B:UnV0YSBhbCAuZW52IGRlIFBhcnF1ZW9BTDsgc2kgc2Ugb21pdGUgc2UgYnVzY2FuIGNhcnBldGFzIGhlcm1hbmFzIChQYXJxdWVvQUwsIHBhcnF1ZW8p
        'env_path' => env('PARQUEO_ENV_PATH'),
        // 32x2B:Q2FycGV0YSBwdWJsaWMgZGUgUGFycXVlb0FMIChkb25kZSBlc3TDoW4gbGFzIGZvdG9zKTsgc2kgc2Ugb21pdGUgc2UgYnVzY2FuIGNhcnBldGFzIGhlcm1hbmFz
        'public_path' => env('PARQUEO_PUBLIC_PATH'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
