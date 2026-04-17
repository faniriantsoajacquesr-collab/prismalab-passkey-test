<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Webauthn\PublicKeyCredentialCreationOptions;
use Webauthn\PublicKeyCredentialRpEntity;
use Webauthn\PublicKeyCredentialUserEntity;
use Webauthn\PublicKeyCredentialParameters;
use Webauthn\AuthenticatorSelectionCriteria;
use Webauthn\PublicKeyCredentialLoader;
use Webauthn\AuthenticatorAttestationResponseValidator;
use Webauthn\AuthenticatorAssertionResponseValidator;
use Webauthn\AuthenticatorAssertionResponse;
use Webauthn\AuthenticationExtensions\ExtensionOutputCheckerHandler;
use Webauthn\AttestationStatement\AttestationObjectLoader;
use Webauthn\AttestationStatement\AttestationStatementSupportManager;
use Webauthn\AttestationStatement\NoneAttestationStatementSupport;
use Webauthn\AttestationStatement\PackedAttestationStatementSupport;
use Webauthn\AttestationStatement\FidoU2FAttestationStatementSupport;
use Webauthn\TokenBinding\IgnoreTokenBindingHandler;
use Webauthn\PublicKeyCredentialSourceRepository;
use Webauthn\PublicKeyCredentialRequestOptions;
use Webauthn\PublicKeyCredentialDescriptor;
use Webauthn\Counter\ThrowExceptionIfInvalid;
use Base64Url\Base64Url;
use Cose\Algorithm\ManagerFactory;
use Cose\Algorithm\Signature\ECDSA;
use Cose\Algorithm\Signature\RSA;
use Cose\Algorithm\Signature\EdDSA;



class SimplePublicKeyCredentialSourceRepository implements PublicKeyCredentialSourceRepository {
    public function findOneByCredentialId(string $publicKeyCredentialId): ?Webauthn\PublicKeyCredentialSource {
        try {
            // Debug
            $encodedCredentialId = Base64Url::encode($publicKeyCredentialId);
            
            // The input is binary, we need to encode it to match our database storage
            $query = "SELECT uc.*, u.use_mail FROM user_credentials uc JOIN user u ON uc.user_id = u.use_id WHERE uc.credential_id = ?";
            $stmt = mysqli_prepare(Entity::$link, $query);
            if (!$stmt) {
                throw new Exception('Failed to prepare statement: ' . mysqli_error(Entity::$link));
            }
            mysqli_stmt_bind_param($stmt, 's', $encodedCredentialId);
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception('Failed to execute statement: ' . mysqli_stmt_error($stmt));
            }
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            
            
            if ($row) {
                $publicKeyData = $row['public_key'];
                if (empty($publicKeyData)) {
                    throw new Exception('Public key data is empty for credential ID: ' . $row['credential_id']);
                }
                
                $credentialPublicKey = $publicKeyData;
                $userHandleEncoded = null;
                
                // Extract the exact userHandle from the stored credential
                if (substr($publicKeyData, 0, 1) === '{') {
                    $data = json_decode($publicKeyData, true);
                    if (!$data) {
                        throw new Exception('Invalid JSON public key data');
                    }
                    if (isset($data['credentialPublicKey'])) {
                        $credentialPublicKey = $data['credentialPublicKey'];
                    }
                    // Extract the exact userHandle from the stored credential
                    if (isset($data['userHandle'])) {
                        $userHandleEncoded = $data['userHandle'];
                    }
                }
                
                // If we couldn't extract userHandle from JSON, use the email
                if (empty($userHandleEncoded)) {
                    $userHandleEncoded = Base64Url::encode($row['use_mail']);
                }
                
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
                        'counter' => intval($row['counter'])
                    ];
                    error_log('Creating PublicKeyCredentialSource for user ID: ' . $row['user_id']);
                    return Webauthn\PublicKeyCredentialSource::createFromArray($arrayData);
                } catch (Throwable $e) {
                    throw new Exception('Failed to create PublicKeyCredentialSource: ' . $e->getMessage());
                }
            }
            return null;
        } catch (Exception $e) {
            error_log('Error in findOneByCredentialId: ' . $e->getMessage());
            throw $e;
        }
    }

    public function findAllForUserEntity(Webauthn\PublicKeyCredentialUserEntity $publicKeyCredentialUserEntity): array {
        try {
            // The userHandle stored in credentials is the user's email
            $userHandle = $publicKeyCredentialUserEntity->getId();
            // We need to find the user_id that matches this userHandle
            $query = "SELECT uc.*, u.use_id FROM user_credentials uc JOIN user u ON uc.user_id = u.use_id WHERE u.use_mail = ?";
            $stmt = mysqli_prepare(Entity::$link, $query);
            if (!$stmt) {
                throw new Exception('Failed to prepare statement: ' . mysqli_error(Entity::$link));
            }
            mysqli_stmt_bind_param($stmt, 's', $userHandle);
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception('Failed to execute statement: ' . mysqli_stmt_error($stmt));
            }
            $result = mysqli_stmt_get_result($stmt);
            
            $sources = [];
            while ($row = mysqli_fetch_assoc($result)) {
                try {
                    $publicKeyData = $row['public_key'];
                    if (empty($publicKeyData)) {
                        error_log('Warning: Empty public key for credential ID: ' . $row['credential_id']);
                        continue;
                    }
                    
                    $credentialPublicKey = $publicKeyData;
                    $userHandleEncoded = null;
                    
                    // Extract the exact userHandle from the stored credential
                    if (substr($publicKeyData, 0, 1) === '{') {
                        $data = json_decode($publicKeyData, true);
                        if (!$data) {
                            error_log('Warning: Invalid JSON public key data for credential ID: ' . $row['credential_id']);
                            continue;
                        }
                        if (isset($data['credentialPublicKey'])) {
                            $credentialPublicKey = $data['credentialPublicKey'];
                        }
                        // Extract the exact userHandle from the stored credential
                        if (isset($data['userHandle'])) {
                            $userHandleEncoded = $data['userHandle'];
                        }
                    }
                    
                    // If we couldn't extract userHandle from JSON, use the email
                    if (empty($userHandleEncoded)) {
                        $userHandleEncoded = Base64Url::encode($userHandle);
                    }
                    
                    $arrayData = [
                        'publicKeyCredentialId' => $row['credential_id'],
                        'type' => 'public-key',
                        'transports' => [],
                        'attestationType' => 'none',
                        'trustPath' => ['type' => 'empty'],
                        'aaguid' => '00000000-0000-0000-0000-000000000000',
                        'credentialPublicKey' => $credentialPublicKey,
                        'userHandle' => $userHandleEncoded,
                        'counter' => intval($row['counter'])
                    ];
                    $sources[] = Webauthn\PublicKeyCredentialSource::createFromArray($arrayData);
                } catch (Throwable $e) {
                    error_log('Warning: Failed to load credential ' . $row['credential_id'] . ': ' . $e->getMessage());
                    continue;
                }
            }
            return $sources;
        } catch (Exception $e) {
            error_log('Error in findAllForUserEntity: ' . $e->getMessage());
            throw $e;
        }
    }

    public function saveCredentialSource(Webauthn\PublicKeyCredentialSource $publicKeyCredentialSource): void {
        // During registration, update the counter and save new credentials
        // During login verification, just update the counter
        
        $credentialId = Base64Url::encode($publicKeyCredentialSource->getPublicKeyCredentialId());
        $counter = $publicKeyCredentialSource->getCounter();
        
        // Check if credential already exists
        $checkQuery = "SELECT credential_id FROM user_credentials WHERE credential_id = ?";
        $checkStmt = mysqli_prepare(Entity::$link, $checkQuery);
        mysqli_stmt_bind_param($checkStmt, 's', $credentialId);
        mysqli_stmt_execute($checkStmt);
        $checkResult = mysqli_stmt_get_result($checkStmt);
        
        if (mysqli_num_rows($checkResult) > 0) {
            // Credential exists - just update the counter (used during login)
            $updateQuery = "UPDATE user_credentials SET counter = ? WHERE credential_id = ?";
            $updateStmt = mysqli_prepare(Entity::$link, $updateQuery);
            mysqli_stmt_bind_param($updateStmt, 'is', $counter, $credentialId);
            mysqli_stmt_execute($updateStmt);
            return;
        }
        
        // New credential - insert it (used during registration)
        if (!isset($_SESSION['id']) || $_SESSION['id'] <= 0) {
            throw new Exception('Session ID not set - unable to save credential');
        }
        $userId = $_SESSION['id'];
        
        // Vérifier que l'utilisateur existe
        $userCheckQuery = "SELECT use_id FROM user WHERE use_id = ?";
        $checkStmt = mysqli_prepare(Entity::$link, $userCheckQuery);
        mysqli_stmt_bind_param($checkStmt, 'i', $userId);
        mysqli_stmt_execute($checkStmt);
        $checkResult = mysqli_stmt_get_result($checkStmt);
        if (mysqli_num_rows($checkResult) === 0) {
            throw new Exception('Utilisateur non trouvé: ' . $userId);
        }
        
        $query = "INSERT INTO user_credentials (user_id, credential_id, public_key, counter, device_name) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE counter = VALUES(counter)";
        $stmt = mysqli_prepare(Entity::$link, $query);
        if (!$stmt) {
            throw new Exception('Database prepare failed: ' . mysqli_error(Entity::$link));
        }
        $publicKey = Base64Url::encode($publicKeyCredentialSource->getCredentialPublicKey());
        $deviceName = 'WebAuthn Device';
        
        mysqli_stmt_bind_param($stmt, 'issis', $userId, $credentialId, $publicKey, $counter, $deviceName);
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Database execute failed: ' . mysqli_stmt_error($stmt));
        }
    }
}

class Ctr_passkey extends Ctr_controleur {

    public function __construct($action) {
        parent::__construct("passkey", $action);
        $api_actions = ['register', 'verify', 'login_options', 'login_verify'];
        if (in_array($action, $api_actions)) {
        $this->gabarit = null; // Ceci empêchera l'inclusion de inc_gabarit.php
    }
        $a = "a_$action";
        $this->$a();
    }

    function a_login() {
        // Page de login avec passkey (obsolète - utiliser a_login_options à la place)
        $this->a_login_options();
    }

    function a_login_options() {
        // Générer les options de requête pour la connexion
        $challenge = random_bytes(32);
        $_SESSION['webauthn_login_challenge'] = $challenge;

        // Récupérer toutes les credentials enregistrées
        $query = "SELECT credential_id FROM user_credentials";
        $result = mysqli_query(Entity::$link, $query);
        $allowCredentials = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $allowCredentials[] = new PublicKeyCredentialDescriptor(
                PublicKeyCredentialDescriptor::CREDENTIAL_TYPE_PUBLIC_KEY,
                Base64Url::decode($row['credential_id'])
            );
        }

        $options = PublicKeyCredentialRequestOptions::create(
            $challenge
        );
        if (!empty($allowCredentials)) {
            $options = $options->allowCredentials($allowCredentials);
        }
        $options = $options->setUserVerification(AuthenticatorSelectionCriteria::USER_VERIFICATION_REQUIREMENT_PREFERRED)
         ->setTimeout(60000);

        header('Content-Type: application/json');
        header('Cache-Control: no-store');
        // Générer le JSON
        $json_output = json_encode($options);
        // Envoyer la réponse au navigateur
        echo $json_output;
        exit;
    }

    function a_login_view() {
        require $this->gabarit;
    }

    function a_activate() {
        error_log("Session id in a_activate: " . ($_SESSION['id'] ?? 'not set'));
        if (!isset($_SESSION["id"]) || $_SESSION["id"] <= 0) {
            htmlredirect("index.php?m=passkey&a=login");
            exit;
        }
        
        // Vérifier que l'utilisateur est vérifié (use_profil != 1)
        // Si use_profil == 1, rediriger vers la page d'attente de vérification
        if (isset($_SESSION["profil"]) && $_SESSION["profil"] == 1) {
            htmlredirect("index.php?m=user&a=mailconf");
            exit;
        }
        
        require $this->gabarit;
    }

    function a_register() {
        if (!isset($_SESSION["id"]) || $_SESSION["id"] <= 0) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(['error' => 'Utilisateur non authentifié']);
            exit;
        }

        // Vérifier que l'utilisateur existe dans la base de données
        $userCheckQuery = "SELECT use_id FROM user WHERE use_id = ?";
        $stmt = mysqli_prepare(Entity::$link, $userCheckQuery);
        mysqli_stmt_bind_param($stmt, 'i', $_SESSION['id']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) === 0) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(['error' => 'Utilisateur non trouvé dans la base de données']);
            exit;
        }

        $host = parse_url(SITE_URL, PHP_URL_HOST) ?: ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $rpEntity = new PublicKeyCredentialRpEntity('Prismalab', $host);

        $userHandle = (string) $_SESSION['id'];
        $userEntity = new PublicKeyCredentialUserEntity(
            $userHandle,
            $_SESSION["mail"],
            $_SESSION["name"] ?? $_SESSION["mail"]
        );

        $challenge = random_bytes(32);
        $_SESSION['webauthn_challenge'] = $challenge;

        $pubKeyCredParams = [
            new PublicKeyCredentialParameters('public-key', -7),
            new PublicKeyCredentialParameters('public-key', -257),
        ];

        $authenticatorSelection = (new AuthenticatorSelectionCriteria())
            ->setUserVerification(AuthenticatorSelectionCriteria::USER_VERIFICATION_REQUIREMENT_PREFERRED);

        $options = PublicKeyCredentialCreationOptions::create(
            $rpEntity,
            $userEntity,
            $challenge,
            $pubKeyCredParams
        )->setAuthenticatorSelection($authenticatorSelection)
         ->setAttestation(PublicKeyCredentialCreationOptions::ATTESTATION_CONVEYANCE_PREFERENCE_NONE)
         ->setTimeout(60000);

        header('Content-Type: application/json');
        header('Cache-Control: no-store');
        echo json_encode($options);
        exit;
    }

    function a_verify() {
       if (!isset($_SESSION["id"]) || $_SESSION["id"] <= 0 || !isset($_SESSION['webauthn_challenge'])) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(['error' => 'Session invalide']);
            exit;
        }

        // Vérifier que l'utilisateur existe dans la base de données
        $userCheckQuery = "SELECT use_id FROM user WHERE use_id = ?";
        $stmt = mysqli_prepare(Entity::$link, $userCheckQuery);
        mysqli_stmt_bind_param($stmt, 'i', $_SESSION['id']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) === 0) {
            header('HTTP/1.1 400 Bad Request');
            echo json_encode(['error' => 'Utilisateur non trouvé dans la base de données', 'session_id' => $_SESSION['id']]);
            exit;
        }

        $rawInput = file_get_contents('php://input');
        $data = json_decode($rawInput, true);
        if (!$data) {
            header('HTTP/1.1 400 Bad Request');
            echo json_encode(['error' => 'Données invalides']);
            exit;
        }

        // Debug: écrire les données brutes reçues dans un fichier
        $debugData = "=== VERIFY DEBUG ===\n";
        $debugData .= "Raw input: " . $rawInput . "\n";
        $debugData .= "Parsed data: " . json_encode($data) . "\n";
        $debugData .= "Data keys: " . json_encode(array_keys($data)) . "\n";
        $debugData .= "ID value: " . ($data['id'] ?? 'NOT SET') . "\n";
        $debugData .= "Session ID: " . ($_SESSION['id'] ?? 'NOT SET') . "\n";

        // Vérifier que 'id' existe
        if (!isset($data['id']) || empty($data['id'])) {
            error_log("ERROR: 'id' is missing or empty. Data: " . json_encode($data));
            header('HTTP/1.1 400 Bad Request');
            echo json_encode(['error' => 'Le paramètre "id" est manquant ou vide']);
            exit;
        }

        try {
            // Configuration du repository
            $publicKeyCredentialSourceRepository = new SimplePublicKeyCredentialSourceRepository();

            // Configuration des validateurs
            $attestationStatementSupportManager = new AttestationStatementSupportManager();
            $attestationStatementSupportManager->add(new NoneAttestationStatementSupport());

            $coseAlgorithmManagerFactory = new ManagerFactory();
            $coseAlgorithmManagerFactory->add('ES256', new ECDSA\ES256());
            $coseAlgorithmManagerFactory->add('ES256K', new ECDSA\ES256K());
            $coseAlgorithmManagerFactory->add('RS256', new RSA\RS256());
            $coseAlgorithmManagerFactory->add('PS256', new RSA\PS256());
            $coseAlgorithmManagerFactory->add('Ed25519', new EdDSA\Ed25519());

            $attestationStatementSupportManager->add(new PackedAttestationStatementSupport($coseAlgorithmManagerFactory->create(['ES256','ES256K','RS256','PS256','Ed25519'])));
            $attestationStatementSupportManager->add(new FidoU2FAttestationStatementSupport());
            $attestationObjectLoader = AttestationObjectLoader::create($attestationStatementSupportManager);
            $publicKeyCredentialLoader = PublicKeyCredentialLoader::create($attestationObjectLoader);

            // Chargement et validation de la réponse
            $publicKeyCredential = $publicKeyCredentialLoader->loadArray($data);
            $authenticatorResponse = $publicKeyCredential->getResponse();

            if (!$authenticatorResponse instanceof Webauthn\AuthenticatorAttestationResponse) {
                throw new Exception('Réponse d\'attestation invalide');
            }

            $authenticatorAttestationResponseValidator = new AuthenticatorAttestationResponseValidator(
                $attestationStatementSupportManager,
                $publicKeyCredentialSourceRepository,
                new IgnoreTokenBindingHandler(),
                new Webauthn\AuthenticationExtensions\ExtensionOutputCheckerHandler()
            );

            $host = parse_url(SITE_URL, PHP_URL_HOST) ?: ($_SERVER['HTTP_HOST'] ?? 'localhost');
            $rpEntity = new PublicKeyCredentialRpEntity('Prismalab', $host);

            
            $userEntity = new PublicKeyCredentialUserEntity(
                $_SESSION['id'],
                $_SESSION["mail"],
                $_SESSION["name"] ?? $_SESSION["mail"]
            );

            $publicKeyCredentialCreationOptions = PublicKeyCredentialCreationOptions::create(
                $rpEntity,
                $userEntity,
                $_SESSION['webauthn_challenge'],
                [
                    new PublicKeyCredentialParameters('public-key', -7),
                    new PublicKeyCredentialParameters('public-key', -257),
                ]
            )->setAuthenticatorSelection(
                (new AuthenticatorSelectionCriteria())
                    ->setUserVerification(AuthenticatorSelectionCriteria::USER_VERIFICATION_REQUIREMENT_PREFERRED)
            )->setAttestation(PublicKeyCredentialCreationOptions::ATTESTATION_CONVEYANCE_PREFERENCE_NONE)
             ->setTimeout(60000);

            // Création d'une requête HTTP simulée pour le validateur
            $serverRequest = new class($_SERVER['HTTP_HOST']) implements \Psr\Http\Message\ServerRequestInterface {
                private $host;
                public function __construct($host) { $this->host = $host; }
                public function getServerParams() { return $_SERVER; }
                public function getCookieParams() { return $_COOKIE; }
                public function withCookieParams(array $cookies) { return $this; }
                public function getQueryParams() { return $_GET; }
                public function withQueryParams(array $query) { return $this; }
                public function getUploadedFiles() { return $_FILES; }
                public function withUploadedFiles(array $uploadedFiles) { return $this; }
                public function getParsedBody() { return null; }
                public function withParsedBody($data) { return $this; }
                public function getAttributes() { return []; }
                public function getAttribute($name, $default = null) { return $default; }
                public function withAttribute($name, $value) { return $this; }
                public function withoutAttribute($name) { return $this; }
                public function getRequestTarget() { return $_SERVER['REQUEST_URI']; }
                public function withRequestTarget($requestTarget) { return $this; }
                public function getMethod() { return $_SERVER['REQUEST_METHOD']; }
                public function withMethod($method) { return $this; }
                public function getUri() { 
                    return new class($this->host) implements \Psr\Http\Message\UriInterface {
                        private $host;
                        public function __construct($host) { $this->host = $host; }
                        public function getScheme() { 
                            // WebAuthn allows http for localhost development
                            return 'http';
                        }
                        public function getAuthority() { return $this->host; }
                        public function getUserInfo() { return ''; }
                        public function getHost() { return $this->host; }
                        public function getPort() { return null; }
                        public function getPath() { return ''; }
                        public function getQuery() { return ''; }
                        public function getFragment() { return ''; }
                        public function withScheme($scheme) { return $this; }
                        public function withUserInfo($user, $password = null) { return $this; }
                        public function withHost($host) { return $this; }
                        public function withPort($port) { return $this; }
                        public function withPath($path) { return $this; }
                        public function withQuery($query) { return $this; }
                        public function withFragment($fragment) { return $this; }
                        public function __toString() { return 'http://' . $this->host; }
                    };
                }
                public function withUri(\Psr\Http\Message\UriInterface $uri, $preserveHost = false) { return $this; }
                public function getProtocolVersion() { return '1.1'; }
                public function withProtocolVersion($version) { return $this; }
                public function getHeaders() { return []; }
                public function hasHeader($name) { return false; }
                public function getHeader($name) { return []; }
                public function getHeaderLine($name) { return ''; }
                public function withHeader($name, $value) { return $this; }
                public function withAddedHeader($name, $value) { return $this; }
                public function withoutHeader($name) { return $this; }
                public function getBody() { return new class() implements \Psr\Http\Message\StreamInterface {
                    public function __toString() { return ''; }
                    public function close() {}
                    public function detach() { return null; }
                    public function getSize() { return 0; }
                    public function tell() { return 0; }
                    public function eof() { return true; }
                    public function isSeekable() { return false; }
                    public function seek($offset, $whence = SEEK_SET) {}
                    public function rewind() {}
                    public function isWritable() { return false; }
                    public function write($string) { return 0; }
                    public function isReadable() { return false; }
                    public function read($length) { return ''; }
                    public function getContents() { return ''; }
                    public function getMetadata($key = null) { return null; }
                }; }
                public function withBody(\Psr\Http\Message\StreamInterface $body) { return $this; }
            };

            $publicKeyCredentialSource = $authenticatorAttestationResponseValidator->check(
                $authenticatorResponse,
                $publicKeyCredentialCreationOptions,
                $serverRequest,
                ['localhost', '127.0.0.1']
            );            

            // Sauvegarde de la source d'identification
            $publicKeyCredentialSourceRepository->saveCredentialSource($publicKeyCredentialSource);

            // Nettoyage de la session
            unset($_SESSION['webauthn_challenge']);

            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Passkey enregistrée avec succès']);
            
        } catch (Exception $e) {
            $previous = $e->getPrevious();
            $debug = [
                'message' => $e->getMessage(),
                'previous' => $previous ? $previous->getMessage() : null,
                'trace' => $e->getTraceAsString(),
            ];

            header('HTTP/1.1 400 Bad Request');
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Erreur lors de la vérification: ' . $e->getMessage(),
                'debug' => $debug,
            ]);
        }
        exit;
    }

    function a_login_verify() {
        // Start output buffering to prevent any stray output
        ob_start();
        
        // Custom error handler to catch fatal errors - MUST BE FIRST
        set_error_handler(function($errno, $errstr, $errfile, $errline) {
            ob_clean(); // Clear any buffered output
            error_log("Error [$errno] $errstr in $errfile:$errline");
            
            // Only send error response for actual errors, not warnings
            if ($errno !== E_WARNING && $errno !== E_NOTICE && $errno !== E_DEPRECATED && $errno !== E_USER_NOTICE) {
                header('Content-Type: application/json');
                echo json_encode([
                    'error' => "Error: $errstr",
                    'file' => $errfile,
                    'line' => $errline,
                ]);
                exit;
            }
            return true; // Don't execute PHP internal error handler for warnings
        });
        
        // Register shutdown handler to catch fatal errors
        register_shutdown_function(function() {
            $error = error_get_last();
            if ($error !== null && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
                ob_clean(); // Clear any buffered output
                header('Content-Type: application/json');
                echo json_encode([
                    'error' => 'Fatal error: ' . $error['message'],
                    'file' => $error['file'],
                    'line' => $error['line'],
                ]);
                exit;
            }
        });
        
        header('Content-Type: application/json');
        
        // Enable all error reporting for debugging
        ini_set('display_errors', '0');
        
        if (!isset($_SESSION['webauthn_login_challenge'])) {
            header('HTTP/1.1 401 Unauthorized');
            echo json_encode(['error' => 'Challenge manquant']);
            exit;
        }

        $rawData = file_get_contents('php://input');
        error_log('Raw input data: ' . substr($rawData, 0, 500));     
        $data = json_decode($rawData, true);
        if (!$data) {
            error_log('Failed to decode JSON');
            header('HTTP/1.1 400 Bad Request');
            echo json_encode(['error' => 'Données invalides']);
            exit;
        }
        

        try {
                
            // Configuration du repository
            $publicKeyCredentialSourceRepository = new SimplePublicKeyCredentialSourceRepository();

            // Configuration des validateurs - build the algorithm manager using factory
            // The ManagerFactory requires add() to register algorithms, then create() with string aliases
            $algorithmFactory = new ManagerFactory();
            $algorithmFactory->add('RS256', new RSA\RS256());
            $algorithmFactory->add('RS512', new RSA\RS512());
            $algorithmFactory->add('PS256', new RSA\PS256());
            $algorithmFactory->add('PS512', new RSA\PS512());
            $algorithmFactory->add('ES256', new ECDSA\ES256());
            $algorithmFactory->add('ES256K', new ECDSA\ES256K());
            $algorithmFactory->add('ES384', new ECDSA\ES384());
            $algorithmFactory->add('ES512', new ECDSA\ES512());
            $algorithmFactory->add('Ed25519', new EdDSA\Ed25519());
            
            $coseAlgorithmManager = $algorithmFactory->create(['RS256', 'RS512', 'PS256', 'PS512', 'ES256', 'ES256K', 'ES384', 'ES512', 'Ed25519']); 
            $attestationStatementSupportManager = new AttestationStatementSupportManager();
            $attestationStatementSupportManager->add(new NoneAttestationStatementSupport());
            $attestationStatementSupportManager->add(new PackedAttestationStatementSupport($coseAlgorithmManager));
            $attestationStatementSupportManager->add(new FidoU2FAttestationStatementSupport());
            $publicKeyCredentialLoader = PublicKeyCredentialLoader::create(
                AttestationObjectLoader::create($attestationStatementSupportManager)
            );

            // Chargement et validation de la réponse
            $publicKeyCredential = $publicKeyCredentialLoader->loadArray($data);
            

            // Vérification explicite de l'existence de la Passkey en base de données
            if ($publicKeyCredentialSourceRepository->findOneByCredentialId($publicKeyCredential->getRawId()) === null) {
                throw new Exception("cette Passkey n'existe pas. Avez-vous deja enregistré votre passkey ?");
            }
            
            $authenticatorResponse = $publicKeyCredential->getResponse();


            if (!$authenticatorResponse instanceof AuthenticatorAssertionResponse) {
                throw new Exception('Réponse d\'assertion invalide');
            }

            $authenticatorAssertionResponseValidator = new AuthenticatorAssertionResponseValidator(
                $publicKeyCredentialSourceRepository,
                new IgnoreTokenBindingHandler(),
                new ExtensionOutputCheckerHandler(),
                $coseAlgorithmManager
            );
            $authenticatorAssertionResponseValidator->setCounterChecker(new ThrowExceptionIfInvalid());

            $host = parse_url(SITE_URL, PHP_URL_HOST) ?: ($_SERVER['HTTP_HOST'] ?? 'localhost');
            $rpEntity = new PublicKeyCredentialRpEntity('Prismalab', $host);

            // Création d'une requête HTTP simulée
            $serverRequest = new class($_SERVER['HTTP_HOST']) implements \Psr\Http\Message\ServerRequestInterface {
                private $host;
                public function __construct($host) { $this->host = $host; }
                public function getServerParams() { return $_SERVER; }
                public function getCookieParams() { return $_COOKIE; }
                public function withCookieParams(array $cookies) { return $this; }
                public function getQueryParams() { return $_GET; }
                public function withQueryParams(array $query) { return $this; }
                public function getUploadedFiles() { return $_FILES; }
                public function withUploadedFiles(array $uploadedFiles) { return $this; }
                public function getParsedBody() { return null; }
                public function withParsedBody($data) { return $this; }
                public function getAttributes() { return []; }
                public function getAttribute($name, $default = null) { return $default; }
                public function withAttribute($name, $value) { return $this; }
                public function withoutAttribute($name) { return $this; }
                public function getRequestTarget() { return $_SERVER['REQUEST_URI']; }
                public function withRequestTarget($requestTarget) { return $this; }
                public function getMethod() { return $_SERVER['REQUEST_METHOD']; }
                public function withMethod($method) { return $this; }
                public function getUri() { 
                    return new class($this->host) implements \Psr\Http\Message\UriInterface {
                        private $host;
                        public function __construct($host) { $this->host = $host; }
                        public function getScheme() { return 'http'; }
                        public function getAuthority() { return $this->host; }
                        public function getUserInfo() { return ''; }
                        public function getHost() { return $this->host; }
                        public function getPort() { return null; }
                        public function getPath() { return ''; }
                        public function getQuery() { return ''; }
                        public function getFragment() { return ''; }
                        public function withScheme($scheme) { return $this; }
                        public function withUserInfo($user, $password = null) { return $this; }
                        public function withHost($host) { return $this; }
                        public function withPort($port) { return $this; }
                        public function withPath($path) { return $this; }
                        public function withQuery($query) { return $this; }
                        public function withFragment($fragment) { return $this; }
                        public function __toString() { return 'http://' . $this->host; }
                    };
                }
                public function withUri(\Psr\Http\Message\UriInterface $uri, $preserveHost = false) { return $this; }
                public function getProtocolVersion() { return '1.1'; }
                public function withProtocolVersion($version) { return $this; }
                public function getHeaders() { return []; }
                public function hasHeader($name) { return false; }
                public function getHeader($name) { return []; }
                public function getHeaderLine($name) { return ''; }
                public function withHeader($name, $value) { return $this; }
                public function withAddedHeader($name, $value) { return $this; }
                public function withoutHeader($name) { return $this; }
                public function getBody() { return new class() implements \Psr\Http\Message\StreamInterface {
                    public function __toString() { return ''; }
                    public function close() {}
                    public function detach() { return null; }
                    public function getSize() { return 0; }
                    public function tell() { return 0; }
                    public function eof() { return true; }
                    public function isSeekable() { return false; }
                    public function seek($offset, $whence = SEEK_SET) {}
                    public function rewind() {}
                    public function isWritable() { return false; }
                    public function write($string) { return 0; }
                    public function isReadable() { return false; }
                    public function read($length) { return ''; }
                    public function getContents() { return ''; }
                    public function getMetadata($key = null) { return null; }
                }; }
                public function withBody(\Psr\Http\Message\StreamInterface $body) { return $this; }
            };

            $publicKeyCredentialSource = $authenticatorAssertionResponseValidator->check(
                $publicKeyCredential->getRawId(),
                $authenticatorResponse,
                PublicKeyCredentialRequestOptions::create($_SESSION['webauthn_login_challenge']),
                $serverRequest,
                null, // userHandle - let the validator check it from the response
                [$rpEntity->getId()] // securedRelyingPartyId
            );
            
            // Update the counter in the database after successful assertion
            // This is required by the WebAuthn specification
            $credentialIdEncoded = Base64Url::encode($publicKeyCredentialSource->getPublicKeyCredentialId());
            $newCounter = $publicKeyCredentialSource->getCounter();
            $counterUpdateQuery = "UPDATE user_credentials SET counter = ? WHERE credential_id = ?";
            $counterStmt = mysqli_prepare(Entity::$link, $counterUpdateQuery);
            if ($counterStmt) {
                mysqli_stmt_bind_param($counterStmt, 'is', $newCounter, $credentialIdEncoded);
                mysqli_stmt_execute($counterStmt);
            }

            // Récupérer l'utilisateur via userHandle
            // getUserHandle() returns the decoded user email (as it was stored during registration)
            $userHandleString = $publicKeyCredentialSource->getUserHandle();
            // The userHandle is the email address
            $userEmail = $userHandleString;
            $userQuery = "SELECT * FROM user WHERE use_mail = ?";
            $stmt = mysqli_prepare(Entity::$link, $userQuery);
            mysqli_stmt_bind_param($stmt, 's', $userEmail);
            mysqli_stmt_execute($stmt);
            $userResult = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($userResult);
            if (!$user) {
                throw new Exception('Utilisateur non trouvé: ' . $userEmail);
            }

            // Mettre à jour la session
            $_SESSION["name"] = $user["use_name"];
            $_SESSION["profil"] = $user["use_profil"];
            $_SESSION["id"] = $user["use_id"];
            $_SESSION["mail"] = $user["use_mail"];
            $_SESSION["level"] = $user["use_level"];
            $_SESSION["my_xp"] = $user["use_xp"];

            // Nettoyage de la session
            unset($_SESSION['webauthn_login_challenge']);

            ob_end_clean();
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Connexion réussie']);
            
        } catch (Exception $e) {
            ob_end_clean(); // Clear any buffered output
            error_log('Login verify exception: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            
            $debug = [
                'message' => $e->getMessage(),
                'previous' => $e->getPrevious() ? $e->getPrevious()->getMessage() : null,
                'trace' => $e->getTraceAsString(),
            ];

            header('HTTP/1.1 400 Bad Request');
            header('Content-Type: application/json');
            echo json_encode([
                'error' => 'Erreur lors de la vérification: ' . $e->getMessage(),
                'debug' => $debug,
            ]);
        }
        exit;
    }
}
