<?php
require_once __DIR__ . '/../../vendor/autoload.php';

// Connect to database directly
$link = new mysqli('localhost', 'root', '', 'unity');
if ($link->connect_error) {
    die('Connection error: ' . $link->connect_error);
}

use Base64Url\Base64Url;

$query = 'SELECT credential_id, user_id, public_key FROM user_credentials LIMIT 1';
$result = $link->query($query);

if ($result && $row = $result->fetch_assoc()) {
    $publicKeyData = $row['public_key'];
    
    // Try to decode as JSON or Base64
    $decoded = null;
    if (substr($publicKeyData, 0, 1) === '{') {
        $decoded = json_decode($publicKeyData, true);
    }
    
    file_put_contents(__DIR__ . '/credential_check.log', 
        "=== STORED CREDENTIAL CHECK ===\n" .
        "User ID: " . $row['user_id'] . "\n" .
        "Credential ID (first 30): " . substr($row['credential_id'], 0, 30) . "\n" .
        "Public Key Type: " . (is_array($decoded) ? 'JSON' : 'Base64Url') . "\n" .
        "Public Key (first 50): " . substr($publicKeyData, 0, 50) . "\n\n");
    
    // Check if it's a full credential JSON
    $credentialPublicKey = $publicKeyData;
    if (is_array($decoded)) {
        file_put_contents(__DIR__ . '/credential_check.log',
            "=== DECODED JSON KEYS ===\n" .
            implode(", ", array_keys($decoded)) . "\n\n",
            FILE_APPEND);
        
        if (isset($decoded['userHandle'])) {
            file_put_contents(__DIR__ . '/credential_check.log',
                "Stored userHandle (from JSON): " . $decoded['userHandle'] . "\n" .
                "Stored userHandle hex: " . bin2hex(Base64Url::decode($decoded['userHandle'])) . "\n\n",
                FILE_APPEND);
        }
        
        if (isset($decoded['credentialPublicKey'])) {
            $credentialPublicKey = $decoded['credentialPublicKey'];
        }
    }
    
    $userHandleEncoded = Base64Url::encode((string) $row['user_id']);
    
    file_put_contents(__DIR__ . '/credential_check.log', 
        "Our encoded userHandle: " . $userHandleEncoded . "\n" .
        "Our encoded userHandle hex: " . bin2hex(Base64Url::decode($userHandleEncoded)) . "\n" .
        "Our credential public key (first 50): " . substr($credentialPublicKey, 0, 50) . "\n\n",
        FILE_APPEND);
    
    // Try to create from array to see what error we get
    try {
        $arrayData = [
            'publicKeyCredentialId' => $row['credential_id'],
            'type' => 'public-key',
            'transports' => [],
            'attestationType' => 'none',
            'trustPath' => ['type' => 'empty'],
            'aaguid' => '00000000-0000-0000-0000-000000000000',
            'credentialPublicKey' => $credentialPublicKey,
            'userHandle' => $userHandleEncoded,
            'counter' => 0
        ];
        
        $credential = Webauthn\PublicKeyCredentialSource::createFromArray($arrayData);
        
        file_put_contents(__DIR__ . '/credential_check.log',
            "SUCCESS! Created credential.\n" .
            "Retrieved userHandle from created credential: '" . $credential->getUserHandle() . "'\n" .
            "Retrieved userHandle hex: " . bin2hex($credential->getUserHandle()) . "\n",
            FILE_APPEND);
    } catch (Throwable $e) {
        file_put_contents(__DIR__ . '/credential_check.log',
            "ERROR creating credential: " . $e->getMessage() . "\n" .
            "Error at: " . $e->getFile() . ":" . $e->getLine() . "\n",
            FILE_APPEND);
    }
} else {
    file_put_contents(__DIR__ . '/credential_check.log', 'No credentials found in database');
}
?>
