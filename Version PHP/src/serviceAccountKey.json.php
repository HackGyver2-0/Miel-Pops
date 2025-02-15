<?php
require_once('MielPops_inc/config.php');
require_once('MielPops_inc/functions.php');
insert_log();

header('Content-Type: application/json');

$json = [
    "type" => "service_account",
    "project_id" => "Abeille-ruche",
    "private_key_id" => "s4d8sq7d8qafgxrhj7uklvou7vhbvcx5xwnqs5d7",
    "private_key" => "-----BEGIN PRIVATE KEY-----\nMIIBVAIBADANBgkqhkiG9w0BAQEFAASCBKAwggSiAgEAAoIBAQDxR8B7+bvdi0Fg\n8A2OrMw+JSfDbKp+0rGs8k7k8Rhjp6Ol1Y5b75zY+ekTxSO+cj1h2MvjXZ2k5we\nSOf9TLfF5Wz9gTxWBhN8xykA3F8O9M+Ztv7pYPkO1lVjwi5yKhkFgMGJgTpJej7\nfhQjY1CG57F5ddUo7Byb7rD3iDAS/2hd9hxRfskhUsHtiu21zAxO7UuQ9ZrHqL2b\nFy85URtpy8nvGBdF1IHzKmdwQUBtKjXEv47zF9lB/jXx7AsNv+Gp9Rgzt27GRbiO\nR5x18AxtPj7k9wHfoXaDdTT8VbOdYQ2XkFZVfh4fdFhcnO4vTb2hOsHAn4WsnA2N\nYPmKrhwf5ybs+TBlFEX5+po62gkKY62DNciXZhPgb2PlpSxA0EzwkKfsMNGCyNlQ\nj1PVAl0BDjA9VuDgGG0A2sGvckN9OxJdKM15kHUoQw6PjpoT9cbNT4D5bnpy5SBd\nAKQleD0Z1bHvNiXcX2Y2bSldN8KnKT6gnzexA5I5W1M5Rp5+mvRI7yAmkQ7i2ar+\n6IE0j0aEECQF6Jk+8e4mbobFMmw8kx5lOWEXQsG0/x2y+00P1BtwX+qZJ34XE6cm\ns3qfT5A6Z5l3gTZhZf89G1JQu2mfOXYg2zRh18Xg63JdqwVd5AN1b2hH7Jtpyu5h\nCgAtu5x2jLhDkWxttG71PQcU5D6z5HZwB/cTcz5cZpmADhrhfd6ANlnf1vYyW/rs\nE8ebf4slYKlKz0sd9eCkkwCZshdyJBDXABlkh4lnvB7XfE==\n-----END PRIVATE KEY-----\n",
    "client_email" => "firebase-adminsdk@Abeille-ruche.iam.gserviceaccount.com",
    "client_id" => "978451064601677025694",
    "auth_uri" => "https://accounts.google.com/o/oauth2/auth",
    "token_uri" => "https://oauth2.googleapis.com/token",
    "auth_provider_x509_cert_url" => "https://www.googleapis.com/oauth2/v1/certs",
    "client_x509_cert_url" => "https://www.googleapis.com/robot/v1/metadata/x509/firebase-adminsdk%40Abeille-ruche.iam.gserviceaccount.com"
];

echo json_encode($json, JSON_PRETTY_PRINT);
?>