<?php
require_once(__DIR__ . '/../../../MielPops_inc/config.php');
require_once(__DIR__ . '/../../../MielPops_inc/functions.php');
insert_log();

/**
 * Fake WordPress REST API Users Endpoint
 */

header('Content-Type: application/json');

$fake_users = [
    [
        'id' => 1,
        'username' => 'admin',
        'slug' => 'admin',
        'name' => 'Administrator'
    ],
    [
        'id' => 2,
        'username' => 'editor',
        'slug' => 'editor',
        'name' => 'Editor'
    ],
    [
        'id' => 3,
        'username' => 'author',
        'slug' => 'author',
        'name' => 'Author'
    ]
];

if (strpos($_SERVER['REQUEST_URI'], '/wp-json/wp/v2/users') !== false) {
    echo json_encode($fake_users);
    exit;
}

if (isset($_GET['author'])) {
    header('Location: /author/admin/', 301);
    exit;
}

http_response_code(404);
echo json_encode(['code' => 'rest_no_route', 'message' => 'No route was found matching the URL and request method']);
?>