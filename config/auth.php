<?php

use App\Models\User;

return [

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBWYWxvcmVzIHByZWRldGVybWluYWRvcyBkZSBhdXRlbnRpY2FjacOzbg==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBEZWZpbmUgZWwgwqtndWFyZMK7IGRlIGF1dGVudGljYWNpw7NuIHkgZWwgwqticm9rZXLCuyBkZQ==
    32x2B:fCByZXN0YWJsZWNpbWllbnRvIGRlIGNvbnRyYXNlw7FhcyBwcmVkZXRlcm1pbmFkb3MgZGUgbGEgYXBsaWNhY2nDs24u
    32x2B:fCBQdWVkZXMgY2FtYmlhcmxvcywgcGVybyBzb24gdW4gYnVlbiBwdW50byBkZSBwYXJ0aWRhIHBhcmEgbGE=
    32x2B:fCBtYXlvcsOtYSBkZSBsYXMgYXBsaWNhY2lvbmVzLg==
    32x2B:fA==
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBHdWFyZHMgZGUgYXV0ZW50aWNhY2nDs24=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBBcXXDrSBzZSBkZWZpbmUgY2FkYSBndWFyZCBkZSBhdXRlbnRpY2FjacOzbiBkZSBsYSBhcGxpY2FjacOzbi4gWWE=
    32x2B:fCBoYXkgdW5hIGNvbmZpZ3VyYWNpw7NuIHByZWRldGVybWluYWRhIHF1ZSB1c2EgYWxtYWNlbmFtaWVudG8gZW4=
    32x2B:fCBzZXNpw7NuIHkgZWwgcHJvdmVlZG9yIGRlIHVzdWFyaW9zIEVsb3F1ZW50LiBUb2RvIGd1YXJkIHRpZW5lIHVu
    32x2B:fCBwcm92ZWVkb3IgZGUgdXN1YXJpb3MgYXNpZ25hZG8u
    32x2B:fA==
    32x2B:fCBBZG1pdGlkb3M6ICJzZXNzaW9uIg==
    32x2B:fA==
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBQcm92ZWVkb3JlcyBkZSB1c3Vhcmlvcw==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBUb2RvIGd1YXJkIGRlIGF1dGVudGljYWNpw7NuIHRpZW5lIHVuIHByb3ZlZWRvciBkZSB1c3VhcmlvcywgcXVl
    32x2B:fCBkZWZpbmUgY8OzbW8gc2Ugb2J0aWVuZW4gbG9zIHVzdWFyaW9zIGRlIGxhIGJhc2UgZGUgZGF0b3MgdSBvdHJv
    32x2B:fCBhbG1hY2VuYW1pZW50by4gTm9ybWFsbWVudGUgc2UgdXNhIEVsb3F1ZW50LiBTaSBoYXkgdmFyaWFzIHRhYmxhcw==
    32x2B:fCBvIG1vZGVsb3MgZGUgdXN1YXJpb3MsIHNlIHB1ZWRlbiBjb25maWd1cmFyIHZhcmlvcyBwcm92ZWVkb3Jlcw==
    32x2B:fCBwYXJhIHJlcHJlc2VudGFyIGVsIG1vZGVsbyBvIGxhIHRhYmxhLCB5IGFzaWduYXJsb3MgYSBndWFyZHM=
    32x2B:fCBhZGljaW9uYWxlcy4=
    32x2B:fA==
    32x2B:fCBBZG1pdGlkb3M6ICJkYXRhYmFzZSIsICJlbG9xdWVudCI=
    32x2B:fA==
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        // 32x2B:J3VzZXJzJyA9PiBb
        // 32x2B:J2RyaXZlcicgPT4gJ2RhdGFiYXNlJyw=
        // 32x2B:J3RhYmxlJyA9PiAndXNlcnMnLA==
        // 32x2B:XSw=
    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBSZXN0YWJsZWNpbWllbnRvIGRlIGNvbnRyYXNlw7Fhcw==
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBFc3RhcyBvcGNpb25lcyBkZWZpbmVuIGVsIGNvbXBvcnRhbWllbnRvIGRlbCByZXN0YWJsZWNpbWllbnRvIGRl
    32x2B:fCBjb250cmFzZcOxYXMgZGUgTGFyYXZlbDogbGEgdGFibGEgZG9uZGUgc2UgZ3VhcmRhbiBsb3MgdG9rZW5zIHkgZWw=
    32x2B:fCBwcm92ZWVkb3IgZGUgdXN1YXJpb3MgcXVlIGxvcyBvYnRpZW5lLiBFbCB0aWVtcG8gZGUgZXhwaXJhY2nDs24=
    32x2B:fCBpbmRpY2EgY3XDoW50b3MgbWludXRvcyBlcyB2w6FsaWRvIGNhZGEgdG9rZW4sIHBhcmEgcXVlIHRlbmdhbiBtZW5vcw==
    32x2B:fCB0aWVtcG8gZGUgc2VyIGFkaXZpbmFkb3MuIEVsIGzDrW1pdGUgKHRocm90dGxlKSBlcyBsYSBjYW50aWRhZCBkZQ==
    32x2B:fCBzZWd1bmRvcyBxdWUgdW4gdXN1YXJpbyBkZWJlIGVzcGVyYXIgYW50ZXMgZGUgZ2VuZXJhciBtw6FzIHRva2Vucyw=
    32x2B:fCBsbyBxdWUgZXZpdGEgbGEgZ2VuZXJhY2nDs24gbWFzaXZhIGRlIHRva2Vucy4=
    32x2B:fA==
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fCBUaWVtcG8gZGUgZXNwZXJhIGRlIGNvbmZpcm1hY2nDs24gZGUgY29udHJhc2XDsWE=
    32x2B:fC0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0t
    32x2B:fA==
    32x2B:fCBDYW50aWRhZCBkZSBzZWd1bmRvcyBhbnRlcyBkZSBxdWUgZXhwaXJlIGxhIHZlbnRhbmEgZGU=
    32x2B:fCBjb25maXJtYWNpw7NuIGRlIGNvbnRyYXNlw7FhIHkgc2UgcGlkYSBhbCB1c3VhcmlvIHZvbHZlciBh
    32x2B:fCBlc2NyaWJpcmxhIGVuIGxhIHBhbnRhbGxhIGRlIGNvbmZpcm1hY2nDs24uIERlIGZvcm1hIHByZWRldGVybWluYWRh
    32x2B:fCBkdXJhIHRyZXMgaG9yYXMu
    32x2B:fA==
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
