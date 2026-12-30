<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Thumbnail Media Standards & Optimization Settings
    |--------------------------------------------------------------------------
    |
    | Centralized configuration for Article and Case Study thumbnail uploads,
    | validation rules, and automatic WebP compression.
    |
    */
    'thumbnail' => [
        'disk' => 'public',

        'accepted_mimes' => [
            'image/jpeg',
            'image/png',
            'image/webp',
        ],

        // Maximum upload size in kilobytes before compression (5 MB)
        'max_size_kb' => 5120,

        // Minimum & maximum pixel dimensions
        'min_width' => 800,
        'min_height' => 450,
        'max_width' => 3840,
        'max_height' => 2160,

        // Recommended editorial dimensions (16:9)
        'recommended_width' => 1200,
        'recommended_height' => 675,

        // Landscape aspect ratio bounds:
        // Covers 4:3 (1.333) through 16:9 (1.778) and 2:1 (2.0),
        // while rejecting portrait, square (1:1), and extreme panoramic banners.
        'target_aspect_ratio' => 16 / 9,
        'min_aspect_ratio' => 1.25,
        'max_aspect_ratio' => 2.15,

        // Optimization output settings
        'max_output_width' => 1600,
        'webp_quality' => (int) env('MEDIA_WEBP_QUALITY', 82),
        'prefer_webp' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Client Logo Media Standards
    |--------------------------------------------------------------------------
    */
    'logo' => [
        'disk' => 'public',
        'accepted_mimes' => [
            'image/png',
            'image/jpeg',
            'image/webp',
        ],
        'max_size_kb' => 2048,
    ],

    /*
    |--------------------------------------------------------------------------
    | Testimonial Avatar Media Standards (1:1)
    |--------------------------------------------------------------------------
    */
    'avatar' => [
        'disk' => 'public',
        'accepted_mimes' => [
            'image/png',
            'image/jpeg',
            'image/webp',
        ],
        'max_size_kb' => 2048,
        'min_width' => 100,
        'min_height' => 100,
        'max_width' => 2048,
        'max_height' => 2048,
        'min_aspect_ratio' => 0.8,
        'max_aspect_ratio' => 1.25,
    ],
];
