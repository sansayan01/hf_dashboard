<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send all email
    | messages unless another mailer is explicitly specified when sending
    | the message. All additional mailers can be configured within the
    | "mailers" array. Examples of each type of mailer are provided.
    |
    */

    'default' => env('MAIL_MAILER', 'failover'),

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers that can be used
    | when delivering an email. You may specify which one you're using for
    | your mailers below. You may also add additional mailers if needed.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |            "postmark", "resend", "log", "array",
    |            "failover", "roundrobin"
    |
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
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        // Welcome mailbox (welcome@hforg.in) - used for Offer Letter / welcome mails
        'welcome_smtp' => [
            'transport' => 'smtp',
            'scheme' => env('WELCOME_MAIL_SCHEME', 'smtps'),
            'url' => env('WELCOME_MAIL_URL'),
            'host' => env('WELCOME_MAIL_HOST', 'smtp.hostinger.com'),
            'port' => env('WELCOME_MAIL_PORT', 465),
            'username' => env('WELCOME_MAIL_USERNAME', 'welcome@hforg.in'),
            'password' => env('WELCOME_MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        // Donation mailbox (donation@hforg.in) - used for donation challan/receipt mails.
        // Falls back to the main MAIL_USERNAME/MAIL_PASSWORD credentials (same mailbox)
        // when DONATION_MAIL_* are not set.
        'donation_smtp' => [
            'transport' => 'smtp',
            'scheme' => env('DONATION_MAIL_SCHEME', 'smtps'),
            'url' => env('DONATION_MAIL_URL'),
            'host' => env('DONATION_MAIL_HOST', 'smtp.hostinger.com'),
            'port' => env('DONATION_MAIL_PORT', 465),
            'username' => env('DONATION_MAIL_USERNAME') ?: env('MAIL_USERNAME', 'donation@hforg.in'),
            'password' => env('DONATION_MAIL_PASSWORD') ?: env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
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

        'quota_primary' => [
            'transport' => 'quota',
            'daily_limit' => 100, // Limit for primary email
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ],

        'smtp_secondary' => [
            'transport' => 'smtp',
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_SECONDARY_HOST', '127.0.0.1'),
            'port' => env('MAIL_SECONDARY_PORT', 2525),
            'encryption' => env('MAIL_SECONDARY_ENCRYPTION', 'tls'),
            'username' => env('MAIL_SECONDARY_USERNAME'),
            'password' => env('MAIL_SECONDARY_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN'),
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'quota_primary',
                'smtp_secondary',
            ],
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all emails sent by your application to be sent from
    | the same address. Here you may specify a name and address that is
    | used globally for all emails that are sent by your application.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', 'Example'),
    ],

];
