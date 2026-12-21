<?php

use Illuminate\Support\Str;

return [

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBBbG1hY8OpbiBkZSBjYWNow6kgcHJlZGV0ZXJtaW5hZG8=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBBbG1hY8OpbiBkZSBjYWNow6kgcXVlIHVzYSBlbCBmcmFtZXdvcmsgcG9yIGRlZmVjdG8sIHNhbHZvIHF1ZSBzZQ==
    32x2B:fCBlc3BlY2lmaXF1ZSBvdHJvIGFsIG9wZXJhciBsYSBjYWNow6ku
    32x2B:fA==
    */

    'default' => env('CACHE_STORE', 'file'),

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBBbG1hY2VuZXMgZGUgY2FjaMOp
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBBcXXDrSBzZSBkZWZpbmVuIGxvcyDCq2FsbWFjZW5lc8K7IGRlIGNhY2jDqSB5IHN1cyBjb250cm9sYWRvcmVzLiBTZQ==
    32x2B:fCBwdWVkZW4gZGVmaW5pciB2YXJpb3MgYWxtYWNlbmVzIHBhcmEgZWwgbWlzbW8gY29udHJvbGFkb3IgeSBhc8Ot
    32x2B:fCBhZ3J1cGFyIHRpcG9zIGRlIGVsZW1lbnRvcy4=
    32x2B:fA==
    32x2B:fCBDb250cm9sYWRvcmVzIGFkbWl0aWRvczogImFycmF5IiwgImRhdGFiYXNlIiwgImZpbGUiLCAibWVtY2FjaGVkIiw=
    32x2B:fCAgICAgICAgICAgICAgICAgICAgInJlZGlzIiwgImR5bmFtb2RiIiwgInN0b3JhZ2UiLCAib2N0YW5lIiw=
    32x2B:fCAgICAgICAgICAgICAgICAgICAgInNlc3Npb24iLCAiZmFpbG92ZXIiLCAibnVsbCI=
    32x2B:fA==
    */

    'stores' => [

        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

        'storage' => [
            'driver' => 'storage',
            'disk' => env('CACHE_STORAGE_DISK'),
            'path' => env('CACHE_STORAGE_PATH', 'framework/cache/data'),
        ],

        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [
                // 32x2B:TWVtY2FjaGVkOjpPUFRfQ09OTkVDVF9USU1FT1VUID0+IDIwMDAs
            ],
            'servers' => [
                [
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port' => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        'dynamodb' => [
            'driver' => 'dynamodb',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        'octane' => [
            'driver' => 'octane',
        ],

        'failover' => [
            'driver' => 'failover',
            'stores' => [
                'database',
                'array',
            ],
        ],

    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBQcmVmaWpvIGRlIGxhcyBsbGF2ZXMgZGUgY2FjaMOp
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBFbiBsb3MgYWxtYWNlbmVzIEFQQywgYmFzZSBkZSBkYXRvcywgbWVtY2FjaGVkLCBSZWRpcyB5IER5bmFtb0RC
    32x2B:fCBwdWVkZSBoYWJlciBvdHJhcyBhcGxpY2FjaW9uZXMgdXNhbmRvIGxhIG1pc21hIGNhY2jDqS4gUG9yIGVzbyBzZQ==
    32x2B:fCBwdWVkZSBhbnRlcG9uZXIgdW4gcHJlZmlqbyBhIGNhZGEgbGxhdmUgcGFyYSBldml0YXIgY29saXNpb25lcy4=
    32x2B:fA==
    */

    'prefix' => env('CACHE_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-cache-'),

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBDbGFzZXMgc2VyaWFsaXphYmxlcw==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBEZWZpbmUgbGFzIGNsYXNlcyBxdWUgc2UgcHVlZGVuIGRlc2VyaWFsaXphciBkZXNkZSBsYSBjYWNow6kuIFBvcg==
    32x2B:fCBkZWZlY3RvIG5vIHNlIGRlc2VyaWFsaXphIG5pbmd1bmEgY2xhc2UgZGUgUEhQLCBwYXJhIGV2aXRhcg==
    32x2B:fCBhdGFxdWVzIGRlIGNhZGVuYSBkZSBnYWRnZXRzIHNpIHNlIGZpbHRyYSBsYSBBUFBfS0VZLg==
    32x2B:fA==
    */

    'serializable_classes' => false,

];
