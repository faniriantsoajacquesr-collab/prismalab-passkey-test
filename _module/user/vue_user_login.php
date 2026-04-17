<h2>Connexion</h2>
<div class="formulaire_div">
	<p><?=$titlemsg;?></p>
	
	<!-- LOGIN STANDARD USERNAME/PASSWORD -->
	<div id="login-form-container">
		<form method="post" action="<?=hlien("user","login")?>">
			<?=token_pop()?>
			<div class='form-group'>
				<label for='inputlogin'>Entrez votre adresse mail ou votre pseudo.</label>
				<input id='inputlogin' name='inputlogin' type='text' required  class='form-control' />
			</div>
			<div class='form-group'>
				<label for='use_password'>Entrez votre  mot de passe.</label>
				<input id='use_password' name='use_password' type='password' required   class='form-control' />
			</div>
			<div class="formulaire_bouton">
				<input class="button slide bouton_form" type="submit" name="btsubmit" value="valider"/>
				<a class="user_mdp_lost" href="index.php?m=user&a=forget">Oups... j'ai oublié mon mot de passe</a>
			</div>
		</form>
	</div>

	<!-- PASSKEY LOGIN BUTTON -->
	<div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd;">
		<p style="text-align: center; color: #666;">OU</p>
		<div style="text-align: center; margin-top: 15px;">
			<button id="passkey-login-btn" class="button slide" onclick="loginWithPasskey()">
				Se connecter avec un Passkey
			</button>
		</div>
	</div>
</div>

<script>
// Helper functions for Base64Url conversion
const base64urlToBuffer = (base64url) => {
	// Add padding if needed
	const base64 = base64url
		.replace(/\-/g, '+')
		.replace(/_/g, '/');
	const padLen = (4 - (base64.length % 4)) % 4;
	const padded = base64 + '='.repeat(padLen);
	
	// Decode
	const binary = atob(padded);
	const bytes = new Uint8Array(binary.length);
	for (let i = 0; i < binary.length; i++) {
		bytes[i] = binary.charCodeAt(i);
	}
	return bytes;
};

const bufferToBase64url = (buffer) => {
	const bytes = new Uint8Array(buffer);
	let binary = '';
	for (let i = 0; i < bytes.byteLength; i++) {
		binary += String.fromCharCode(bytes[i]);
	}
	const base64 = btoa(binary);
	return base64
		.replace(/\+/g, '-')
		.replace(/\//g, '_')
		.replace(/=/g, '');
};

async function loginWithPasskey() {
	try {
		// Récupérer les options de connexion du serveur
		const response = await fetch('index.php?m=passkey&a=login_options', {
			method: 'GET'
		});
		
		if (!response.ok) {
			throw new Error('Failed to get login options');
		}
		
		const options = await response.json();
		
		// Créer les options pour la requête WebAuthn
		const credentialRequestOptions = {
			challenge: base64urlToBuffer(options.challenge),
			timeout: options.timeout || 60000,
			userVerification: options.userVerification || 'preferred',
			allowCredentials: options.allowCredentials ? options.allowCredentials.map(cred => ({
				type: cred.type,
				id: base64urlToBuffer(cred.id),
				transports: cred.transports || []
			})) : []
		};
		
		// Lancer l'authentification
		const assertion = await navigator.credentials.get({ publicKey: credentialRequestOptions });
		
		if (!assertion) {
			alert('Authentification annulée');
			return;
		}
		
		// Envoyer la réponse au serveur pour vérification
		const verifyResponse = await fetch('index.php?m=passkey&a=login_verify', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json'
			},
			body: JSON.stringify({
				id: assertion.id,
				rawId: bufferToBase64url(assertion.rawId),
				type: assertion.type,
				response: {
					clientDataJSON: bufferToBase64url(assertion.response.clientDataJSON),
					authenticatorData: bufferToBase64url(assertion.response.authenticatorData),
					signature: bufferToBase64url(assertion.response.signature),
					userHandle: assertion.response.userHandle ? bufferToBase64url(assertion.response.userHandle) : null
				},
				clientExtensionResults: assertion.getClientExtensionResults()
			})
		});
		
		const result = await verifyResponse.json();
		
		if (result.success) {
			// Redirection après succès
			window.location.href = 'index.php?m=user&a=index';
		} else {
			alert('Erreur d\'authentification: ' + (result.error || 'Erreur inconnue'));
		}
	} catch (error) {
		console.error('Erreur passkey:', error);
		alert('Erreur lors de l\'authentification par passkey: ' + error.message);
	}
}
</script>