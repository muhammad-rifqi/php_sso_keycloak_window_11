<?php
$KEYCLOAK_URL = "http://localhost:8080"; // ganti sesuai server
$REALM = "myrealm"; // ganti dengan nama realm
$ADMIN_USERNAME = "admin";
$ADMIN_PASSWORD = "admin";
$CLIENT_ID = "admin-cli"; // default client admin

// 1. Ambil admin token
function getAdminToken($url, $username, $password, $client_id) {
    $data = http_build_query([
        "grant_type" => "password",
        "client_id" => $client_id,
        "username" => $username,
        "password" => $password
    ]);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "$url/realms/master/protocol/openid-connect/token");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $res = curl_exec($ch);
    curl_close($ch);

    $json = json_decode($res, true);
    return $json['access_token'] ?? null;
}

// 2. Ambil semua user
function getAllUsers($url, $realm, $token) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "$url/admin/realms/$realm/users?max=1000"); // adjust jika banyak user
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $token",
        "Content-Type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $res = curl_exec($ch);
    curl_close($ch);

    return json_decode($res, true);
}

// 3. Cek duplikat atribut
function findDuplicateAttributes($attributes) {
    if (!$attributes) return null;
    $names = array_keys($attributes);
    $duplicates = array_filter(array_count_values($names), fn($count) => $count > 1);
    return $duplicates ? array_keys($duplicates) : null;
}

// --- MAIN ---
$token = getAdminToken($KEYCLOAK_URL, $ADMIN_USERNAME, $ADMIN_PASSWORD, $CLIENT_ID);
if (!$token) {
    die("Gagal mendapatkan admin token\n");
}

$users = getAllUsers($KEYCLOAK_URL, $REALM, $token);

foreach ($users as $user) {
    $duplicates = findDuplicateAttributes($user['attributes'] ?? []);
    if ($duplicates) {
        echo "User {$user['username']} memiliki atribut duplikat: " . implode(", ", $duplicates) . "\n";
    }
}

echo "Scan selesai.\n";
?>
