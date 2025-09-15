<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;

class Filters extends BaseConfig
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     */
    public array $aliases = [
        'csrf'     => CSRF::class,
        'toolbar'  => DebugToolbar::class,
        'honeypot' => Honeypot::class,
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     */
    public array $globals = [
        'before' => [
            'csrf',   // enable CSRF protection
        ],
        'after' => [
            'toolbar', // enable debug toolbar
        ],
    ];

    /**
     * Works on all of a particular HTTP method
     * (GET, POST, etc).
     */
    public array $methods = [];

    /**
     * List filter aliases that work on specific
     * URI patterns.
     */
    public array $filters = [];
}
