<?php

return [
    /*
     * Theme used to render the admin interface (bootstrap5, bootstrap4).
     */
    'theme' => 'bootstrap5',

    'header' => [
        /*
         * Add section links to the Bootstrap 5 header toolbar, highlighting the current section.
         */
        'sections_menu' => false,

        /*
         * Show the current section (icon + name) in the header navbar-brand.
         */
        'section' => true,

        /*
         * Image URL used as the header navbar-brand instead of the section / app name.
         * Set to null to use the text branding.
         */
        'logo' => null,

        /*
         * Show the section name as a subtitle under the logo.
         * Only used when a logo is set.
         */
        'logo_subheader' => true,
    ],
];
