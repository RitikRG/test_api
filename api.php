<?php
    // Set JSON header
    header('Content-Type: application/json');
    
    // Dummy data array
    $users = [
        [
            "id" => 1,
            "name" => "John Doe",
            "email" => "john@example.com",
            "role" => "admin"
        ],
        [
            "id" => 2,
            "name" => "Jane Smith",
            "email" => "jane@example.com",
            "role" => "editor"
        ],
        [
            "id" => 3,
            "name" => "Mike Johnson",
            "email" => "mike@example.com",
            "role" => "viewer"
        ]
    ];
    
    // Output JSON
    echo json_encode([
        "status" => "success",
        "message" => "Dummy data fetched successfully",
        "data" => $users
    ]);
