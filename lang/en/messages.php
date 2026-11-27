<?php

// Central UI strings. Reference in Blade with __('messages.key').
// The Urdu (ur) counterpart mirrors these keys and renders right-to-left
// (the layouts set dir="rtl" automatically for ur/ar locales).

return [
    'brand_tagline' => 'your time, confirmed.',

    'nav' => [
        'features'    => 'Features',
        'pricing'     => 'Pricing',
        'marketplace' => 'Marketplace',
        'login'       => 'Log in',
        'signup'      => 'Sign up',
        'dashboard'   => 'Dashboard',
        'logout'      => 'Log out',
    ],

    'actions' => [
        'book'    => 'Book',
        'save'    => 'Save',
        'cancel'  => 'Cancel',
        'confirm' => 'Confirm',
        'delete'  => 'Delete',
        'back'    => 'Back',
        'continue'=> 'Continue',
        'search'  => 'Search',
    ],

    'booking' => [
        'choose_date'     => 'Choose a date',
        'choose_time'     => 'Choose a time',
        'your_details'    => 'Your details',
        'confirmed_title' => "You're booked in!",
        'confirmed_body'  => 'A confirmation is on its way to your inbox.',
        'add_to_calendar' => 'Add to calendar',
        'no_slots'        => 'No openings this day. Try another date.',
        'total_due'       => 'Total due',
    ],

    'status' => [
        'pending'   => 'Pending',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        'no_show'   => 'No-show',
    ],

    'dashboard' => [
        'overview'     => 'Overview',
        'bookings'     => 'Bookings',
        'services'     => 'Services',
        'team'         => 'Team',
        'messages'     => 'Messages',
        'my_bookings'  => 'My bookings',
        'my_schedule'  => 'My schedule',
        'businesses'   => 'Businesses',
        'plans'        => 'Plans',
    ],
];
