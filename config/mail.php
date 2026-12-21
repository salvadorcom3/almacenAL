<?php

return [

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBTZXJ2aWNpbyBkZSBjb3JyZW8gcHJlZGV0ZXJtaW5hZG8=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBTZXJ2aWNpbyBkZSBjb3JyZW8gcXVlIHNlIHVzYSBwYXJhIGVudmlhciB0b2RvcyBsb3MgbWVuc2FqZXMs
    32x2B:fCBzYWx2byBxdWUgc2UgaW5kaXF1ZSBvdHJvIGFsIGVudmlhci4gTG9zIGRlbcOhcyBzZXJ2aWNpb3Mgc2U=
    32x2B:fCBjb25maWd1cmFuIGVuIGVsIGFycmVnbG8gwqttYWlsZXJzwrssIGRvbmRlIGhheSBlamVtcGxvcyBkZSBjYWRh
    32x2B:fCB0aXBvLg==
    32x2B:fA==
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDb25maWd1cmFjacOzbiBkZSBzZXJ2aWNpb3MgZGUgY29ycmVv
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBBcXXDrSBzZSBjb25maWd1cmFuIGxvcyBzZXJ2aWNpb3MgZGUgY29ycmVvIGRlIGxhIGFwbGljYWNpw7NuIHkgc3Vz
    32x2B:fCBhanVzdGVzLiBIYXkgdmFyaW9zIGVqZW1wbG9zIHkgcHVlZGVzIGFncmVnYXIgbG9zIHR1eW9zIHNlZ8O6biBzZQ==
    32x2B:fCBuZWNlc2l0ZS4=
    32x2B:fA==
    32x2B:fCBBZG1pdGlkb3M6ICJzbXRwIiwgInNlbmRtYWlsIiwgIm1haWxndW4iLCAic2VzIiwgInNlcy12MiIs
    32x2B:fCAgICAgICAgICAgICJwb3N0bWFyayIsICJyZXNlbmQiLCAibG9nIiwgImFycmF5Iiw=
    32x2B:fCAgICAgICAgICAgICJmYWlsb3ZlciIsICJyb3VuZHJvYmluIg==
    32x2B:fA==
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'timeout' => 15,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
            'context' => [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ],
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 32x2B:J21lc3NhZ2Vfc3RyZWFtX2lkJyA9PiBlbnYoJ1BPU1RNQVJLX01FU1NBR0VfU1RSRUFNX0lEJyks
            // 32x2B:J2NsaWVudCcgPT4gWw==
            // 32x2B:J3RpbWVvdXQnID0+IDUs
            // 32x2B:XSw=
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBSZW1pdGVudGUgZ2xvYmFsICjCq0Zyb23Cuyk=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBQZXJtaXRlIHF1ZSB0b2RvcyBsb3MgY29ycmVvcyBkZSBsYSBhcGxpY2FjacOzbiBzYWxnYW4gZGUgbGEgbWlzbWE=
    32x2B:fCBkaXJlY2Npw7NuLiBBcXXDrSBzZSBpbmRpY2EgZWwgbm9tYnJlIHkgbGEgZGlyZWNjacOzbiBxdWUgc2UgdXNhbg==
    32x2B:fCBnbG9iYWxtZW50ZS4=
    32x2B:fA==
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Laravel')),
    ],

];
