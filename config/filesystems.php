<?php

return [

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBEaXNjbyBkZSBhcmNoaXZvcyBwcmVkZXRlcm1pbmFkbw==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBEaXNjbyBkZSBhcmNoaXZvcyBxdWUgdXNhIGVsIGZyYW1ld29yayBwb3IgZGVmZWN0by4gRWwgZGlzY28=
    32x2B:fCDCq2xvY2FswrsgeSB2YXJpb3MgZGlzY29zIGVuIGxhIG51YmUgZXN0w6FuIGRpc3BvbmlibGVzIHBhcmE=
    32x2B:fCBhbG1hY2VuYXIgYXJjaGl2b3Mu
    32x2B:fA==
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBEaXNjb3MgZGUgYXJjaGl2b3M=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBBcXXDrSBzZSBjb25maWd1cmFuIHRvZG9zIGxvcyBkaXNjb3MgZGUgYXJjaGl2b3MgbmVjZXNhcmlvcyw=
    32x2B:fCBpbmNsdXNvIHZhcmlvcyBwYXJhIGVsIG1pc21vIGNvbnRyb2xhZG9yLiBIYXkgZWplbXBsb3MgZGUgbGE=
    32x2B:fCBtYXlvcsOtYSBkZSBsb3MgY29udHJvbGFkb3JlcyBjb21wYXRpYmxlcy4=
    32x2B:fA==
    32x2B:fCBDb250cm9sYWRvcmVzIGFkbWl0aWRvczogImxvY2FsIiwgImZ0cCIsICJzZnRwIiwgInMzIg==
    32x2B:fA==
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => false,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBFbmxhY2VzIHNpbWLDs2xpY29z
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBFbmxhY2VzIHNpbWLDs2xpY29zIHF1ZSBzZSBjcmVhbiBhbCBlamVjdXRhciBlbCBjb21hbmRvIEFydGlzYW4=
    32x2B:fCBgc3RvcmFnZTpsaW5rYC4gTGFzIGxsYXZlcyBkZWwgYXJyZWdsbyBzb24gbGFzIHViaWNhY2lvbmVzIGRlIGxvcw==
    32x2B:fCBlbmxhY2VzIHkgbG9zIHZhbG9yZXMgc29uIHN1cyBkZXN0aW5vcy4=
    32x2B:fA==
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
