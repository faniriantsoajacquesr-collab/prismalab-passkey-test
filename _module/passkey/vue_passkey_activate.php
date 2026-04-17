<style>
.passkey-container {
    max-width: 600px;
    margin: 40px auto;
    padding: 30px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    color: white;
    text-align: center;
}

.passkey-container h1 {
    margin: 0 0 20px 0;
    font-size: 28px;
    color: white;
}

.passkey-container p {
    font-size: 16px;
    line-height: 1.6;
    margin: 15px 0;
    color: rgba(255,255,255,0.95);
}

.passkey-features {
    background: rgba(255,255,255,0.1);
    border-radius: 8px;
    padding: 20px;
    margin: 25px 0;
    text-align: left;
}

.passkey-features ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.passkey-features li {
    padding: 8px 0;
    padding-left: 30px;
    position: relative;
}

.passkey-features li:before {
    content: "✓";
    position: absolute;
    left: 0;
    font-weight: bold;
    font-size: 18px;
}

.button-group {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin: 30px 0 0 0;
    flex-wrap: wrap;
}

.button-activate {
    padding: 14px 40px;
    font-size: 16px;
    font-weight: bold;
    background: white;
    color: #667eea;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    flex: 1;
    min-width: 200px;
}

.button-activate:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
}

.button-skip {
    padding: 14px 40px;
    font-size: 16px;
    background: rgba(255,255,255,0.2);
    color: white;
    border: 2px solid white;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    flex: 1;
    min-width: 200px;
}

.button-skip:hover {
    background: rgba(255,255,255,0.3);
}

#result {
    display: none;
}

.loading {
    display: none;
    text-align: center;
    margin: 20px 0;
}

.spinner {
    border: 4px solid rgba(255,255,255,0.3);
    border-top: 4px solid white;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    animation: spin 1s linear infinite;
    margin: 0 auto;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.success-message {
    display: none;
    background: white;
    color: #4CAF50;
    padding: 20px;
    border-radius: 8px;
    margin: 20px 0;
    font-weight: bold;
}

.error-message {
    display: none;
    background: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 8px;
    margin: 20px 0;
    border: 1px solid #f5c6cb;
}
</style>

<div class="passkey-container">
    <h1>🔐 Passkey Setup</h1>
    <p>Configurer une connexion sécurisée sans mot de passe</p>
    
    <div class="passkey-features">
        <ul>
            <li>Authentification biométrique rapide</li>
            <li>Sécurité maximale (empreinte digitale, reconnaissance faciale, etc.)</li>
            <li>Plus besoin de retenir de mots de passe</li>
            <li>Compatible avec tous vos appareils</li>
        </ul>
    </div>

    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p>Configuration en cours...</p>
    </div>

    <div class="success-message" id="successMessage">
        ✓ Passkey enregistrée avec succès!
    </div>

    <div class="error-message" id="errorMessage"></div>

    <div class="button-group">
        <button id="activateBtn" type="button" class="button-activate">
            ✓ Configurer mon Passkey
        </button>
    </div>

    <p style="font-size: 12px; margin-top: 30px; opacity: 0.8;">
        Les Passkeys offrent une bien meilleure sécurité que les mots de passe.
    </p>
</div>

<pre id="result"></pre>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const base64UrlToBuffer = (base64url) => {
        let base64 = base64url.replace(/-/g, '+').replace(/_/g, '/');
        while (base64.length % 4) {
            base64 += '=';
        }
        return Uint8Array.from(atob(base64), c => c.charCodeAt(0));
    };

    const bufferToBase64Url = (buffer) => {
        let binary = '';
        const bytes = new Uint8Array(buffer);
        for (let i = 0; i < bytes.byteLength; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        let base64 = btoa(binary);
        return base64.replace(/\+/g, '-').replace(/\//g, '_').replace(/=/g, '');
    };

    const prepareOptions = (options) => {
        options.challenge = base64UrlToBuffer(options.challenge);
        options.user.id = base64UrlToBuffer(options.user.id);

        if (options.excludeCredentials) {
            options.excludeCredentials = options.excludeCredentials.map(credential => ({
                ...credential,
                id: base64UrlToBuffer(credential.id),
            }));
        }

        return options;
    };

    document.getElementById('activateBtn').addEventListener('click', async () => {
        const loading = document.getElementById('loading');
        const errorMsg = document.getElementById('errorMessage');
        const successMsg = document.getElementById('successMessage');
        
        errorMsg.style.display = 'none';
        loading.style.display = 'block';

        try {
            if (!window.PublicKeyCredential) {
                throw new Error('WebAuthn n\'est pas supporté par ce navigateur.');
            }

            // Récupérer les options
            const response = await fetch('index.php?m=passkey&a=register');
            if (!response.ok) {
                const text = await response.text();
                throw new Error('Impossible de récupérer les options: ' + text);
            }

            const options = await response.json();
            const publicKey = prepareOptions(options);

            // Créer la credential
            const credential = await navigator.credentials.create({ publicKey });
            if (!credential) {
                throw new Error('Authentification annulée ou non supportée');
            }

            // Envoyer au serveur
            const body = JSON.stringify({
                id: bufferToBase64Url(credential.rawId),
                credentialId: bufferToBase64Url(credential.rawId),
                type: credential.type,
                rawId: bufferToBase64Url(credential.rawId),
                response: {
                    clientDataJSON: bufferToBase64Url(credential.response.clientDataJSON),
                    attestationObject: bufferToBase64Url(credential.response.attestationObject)
                },
                clientExtensionResults: credential.getClientExtensionResults()
            });
            
            console.log("Sending to verify endpoint:", body);
            
            const verifyResponse = await fetch('index.php?m=passkey&a=verify', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: body
            });

            const verifyResult = await verifyResponse.json();

            console.log("Verify response status:", verifyResponse.status);
            console.log("Verify result:", verifyResult);

            if (verifyResult.success) {
                loading.style.display = 'none';
                successMsg.style.display = 'block';
                setTimeout(() => {
                    window.location.href = 'index.php?m=user&a=index';
                }, 2000);
            } else {
                throw new Error(verifyResult.error || 'Erreur lors de l\'enregistrement');
            }
        } catch (error) {
            loading.style.display = 'none';
            errorMsg.textContent = '❌ ' + error.message;
            errorMsg.style.display = 'block';
            console.error('Passkey error:', error);
        }
    });
});
</script>