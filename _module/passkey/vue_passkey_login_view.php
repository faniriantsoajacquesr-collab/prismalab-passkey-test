<h1>Connexion avec Passkey</h1>
<p>Utilisez votre clé d'authentification pour vous connecter.</p>
<button id="loginBtn" type="button">Se connecter</button>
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
            let base64 = btoa(String.fromCharCode(...new Uint8Array(buffer)));
            return base64.replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
        };

        const prepareOptions = (options) => {
            options.challenge = base64UrlToBuffer(options.challenge);
            if (options.allowCredentials) {
                options.allowCredentials = options.allowCredentials.map(credential => ({
                    ...credential,
                    id: base64UrlToBuffer(credential.id),
                }));
            }
            return options;
        };

        document.getElementById('loginBtn').addEventListener('click', async () => {
            if (!window.PublicKeyCredential) {
                alert('WebAuthn n\'est pas supporté par ce navigateur.');
                return;
            }

            try {
                const response = await fetch('index.php?m=passkey&a=login');
                if (!response.ok) {
                    const text = await response.text();
                    throw new Error('Impossible de récupérer les options de connexion. ' + text);
                }
                const options = await response.json();
                const publicKey = prepareOptions(options);
                const credential = await navigator.credentials.get({ publicKey });

                // Envoi de la réponse au serveur pour vérification
                const verifyResponse = await fetch('index.php?m=passkey&a=login_verify', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        id: bufferToBase64Url(credential.rawId),
                        credentialId: bufferToBase64Url(credential.rawId),
                        type: credential.type,
                        rawId: bufferToBase64Url(credential.rawId),
                        response: {
                            clientDataJSON: bufferToBase64Url(credential.response.clientDataJSON),
                            authenticatorData: bufferToBase64Url(credential.response.authenticatorData),
                            signature: bufferToBase64Url(credential.response.signature),
                            userHandle: credential.response.userHandle ? bufferToBase64Url(credential.response.userHandle) : null
                        },
                        clientExtensionResults: credential.getClientExtensionResults()
                    })
                });

                const verifyResult = await verifyResponse.json();
                if (verifyResult.success) {
                    alert('Connexion réussie !');
                    window.location.href = 'index.php?m=user&a=index';
                } else {
                    alert('Erreur lors de la connexion: ' + verifyResult.error);
                }
            } catch (error) {
                console.error(error);
                document.getElementById('result').textContent = error.message;
            }
        });
    });
</script>