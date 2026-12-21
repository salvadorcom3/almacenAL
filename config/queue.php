<?php

return [

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDb25leGnDs24gZGUgY29sYSBwcmVkZXRlcm1pbmFkYQ==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBMYXMgY29sYXMgZGUgTGFyYXZlbCBhZG1pdGVuIHZhcmlvcyBzZXJ2aWNpb3MgbWVkaWFudGUgdW5hIEFQSQ==
    32x2B:fCB1bmlmaWNhZGEsIGNvbiBsYSBtaXNtYSBzaW50YXhpcyBwYXJhIGNhZGEgdW5vLiBBcXXDrSBzZSBkZWZpbmUgbGE=
    32x2B:fCBjb25leGnDs24gZGUgY29sYSBwcmVkZXRlcm1pbmFkYS4=
    32x2B:fA==
    */

    'default' => env('QUEUE_CONNECTION', 'database'),

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDb25leGlvbmVzIGRlIGNvbGE=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBPcGNpb25lcyBkZSBjb25leGnDs24gZGUgY2FkYSBzZXJ2aWNpbyBkZSBjb2xhcyBkZSBsYSBhcGxpY2FjacOzbi4=
    32x2B:fCBIYXkgdW4gZWplbXBsbyBwb3IgY2FkYSBzZXJ2aWNpbyBjb21wYXRpYmxlIGNvbiBMYXJhdmVsIHkgcHVlZGVz
    32x2B:fCBhZ3JlZ2FyIG3DoXMu
    32x2B:fA==
    32x2B:fCBDb250cm9sYWRvcmVzOiAic3luYyIsICJkYXRhYmFzZSIsICJiZWFuc3RhbGtkIiwgInNxcyIsICJyZWRpcyIs
    32x2B:fCAgICAgICAgICAiZGVmZXJyZWQiLCAiYmFja2dyb3VuZCIsICJmYWlsb3ZlciIsICJudWxsIg==
    32x2B:fA==
    */

    'connections' => [

        'sync' => [
            'driver' => 'sync',
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => env('DB_QUEUE', 'default'),
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
            'after_commit' => false,
        ],

        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => env('BEANSTALKD_QUEUE_HOST', 'localhost'),
            'queue' => env('BEANSTALKD_QUEUE', 'default'),
            'retry_after' => (int) env('BEANSTALKD_QUEUE_RETRY_AFTER', 90),
            'block_for' => 0,
            'after_commit' => false,
        ],

        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_QUEUE_CONNECTION', 'default'),
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            'block_for' => null,
            'after_commit' => false,
        ],

        'deferred' => [
            'driver' => 'deferred',
        ],

        'background' => [
            'driver' => 'background',
        ],

        'failover' => [
            'driver' => 'failover',
            'connections' => [
                'database',
                'deferred',
            ],
        ],

    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBMb3RlcyBkZSB0cmFiYWpvcw==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBPcGNpb25lcyBkZSBsYSBiYXNlIGRlIGRhdG9zIHkgbGEgdGFibGEgcXVlIGd1YXJkYW4gbGEgaW5mb3JtYWNpw7Nu
    32x2B:fCBkZSBsb3MgbG90ZXMgZGUgdHJhYmFqb3MuIFB1ZWRlbiBhcHVudGFyIGEgY3VhbHF1aWVyIGNvbmV4acOzbiB5
    32x2B:fCB0YWJsYSBkZWZpbmlkYXMgZW4gbGEgYXBsaWNhY2nDs24u
    32x2B:fA==
    */

    'batching' => [
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'job_batches',
    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBUcmFiYWpvcyBmYWxsaWRvcyBkZSBsYSBjb2xh
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBPcGNpb25lcyBkZWwgcmVnaXN0cm8gZGUgdHJhYmFqb3MgZmFsbGlkb3MsIHBhcmEgY29udHJvbGFyIGPDs21vIHk=
    32x2B:fCBkw7NuZGUgc2UgZ3VhcmRhbi4gTGFyYXZlbCBwZXJtaXRlIGd1YXJkYXJsb3MgZW4gdW4gYXJjaGl2byBzaW1wbGU=
    32x2B:fCBvIGVuIHVuYSBiYXNlIGRlIGRhdG9zLg==
    32x2B:fA==
    32x2B:fCBDb250cm9sYWRvcmVzIGFkbWl0aWRvczogImRhdGFiYXNlLXV1aWRzIiwgImR5bmFtb2RiIiwgImZpbGUiLCAibnVsbCI=
    32x2B:fA==
    */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'failed_jobs',
    ],

];
