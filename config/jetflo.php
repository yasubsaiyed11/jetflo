<?php
return [
    'name' => env('COMPANY_NAME', 'Jetflo Valve Engineering'),
    'email' => env('COMPANY_EMAIL', 'info@example.com'),       // receives enquiries, order & payment copies
    'phone' => env('COMPANY_PHONE', '+91 00000 00000'),
    'address' => env('COMPANY_ADDRESS', 'Ahmedabad, Gujarat, India'),
    'map_query' => env('COMPANY_MAP_QUERY', env('COMPANY_ADDRESS', 'Ahmedabad, Gujarat, India')),
    'map_embed' => env('COMPANY_MAP_EMBED', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3673.7409610249374!2d72.61384699999999!3d22.959765200000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e88a7709dbb4d%3A0x2a441aca1d8f3f5a!2sJETFLO%20ENGINEERS!5e0!3m2!1sen!2sin!4v1778582574537!5m2!1sen!2sin'),
    'map_destination' => env('COMPANY_MAP_DESTINATION', 'JETFLO ENGINEERS, Vatva, Ahmedabad'),
    'whatsapp' => env('COMPANY_WHATSAPP', '919769736991'),
    'reminder_days' => (int) env('REMINDER_DAYS', 14),
    'maintenance_cycle_days' => (int) env('MAINTENANCE_CYCLE_DAYS', 180), // default gap until a purchased valve's first scheduled maintenance
    'warranty_days' => (int) env('WARRANTY_DAYS', 365),
    'razorpay_key' => env('RAZORPAY_KEY'),
    'razorpay_secret' => env('RAZORPAY_SECRET'),
    'bank_details' => env('BANK_DETAILS', 'Bank details will be shared by email after your order.'),
];
