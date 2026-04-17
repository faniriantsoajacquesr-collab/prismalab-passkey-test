<style>
	#mud-log {
		max-height: 60vh;
		overflow-y: auto;
	}

	/* live region totalement invisible mais dans l’arbre d’accessibilité */
	.sr-only-live {
		position: absolute;
		width: 1px;
		height: 1px;
		margin: -1px;
		padding: 0;
		border: 0;
		overflow: hidden;
		clip: rect(0 0 0 0);
		clip-path: inset(50%);
		white-space: nowrap;
	}
</style>

<audio id="mud-notif" src="/media/notif.wav" preload="auto"></audio>
<h1>Console MUD Prismalab</h1>
<div id="mud-container">
	<div id="mud-log" role="region" aria-label="Historique"></div>

	<!-- live region dédiée au lecteur d’écran, invisible et vidée après usage -->
	<div id="mud-live"
	     class="sr-only-live"
	     aria-live="polite"
	     aria-atomic="true"></div>
</div>

<footer>
	<div>
		<label for="mud-input">tappez une commande.</label>
		<input type="text" id="mud-input" autocomplete="off" />
		<button id="mud-send">Envoyer</button>
	</div>
</footer>

<script>
(function() {
	const log = document.getElementById("mud-log");
	const input = document.getElementById("mud-input");
	const sendBtn = document.getElementById("mud-send");
	const notifAudio = document.getElementById("mud-notif");
	const liveRegion = document.getElementById("mud-live");

	let audioUnlocked = false;

	const MAX_LINES = 50;

	// historique de commandes pour flèche haut / bas
	const CMD_HISTORY_LIMIT = 10;
	let cmdHistory = [];
	let historyIndex = -1; // toujours "une case après" la fin

	const wsScheme = window.location.protocol === "https:" ? "wss://" : "ws://";
	const WS_URL = wsScheme + window.location.host + "/mud-stream";

	let socket = null;
	let reconnectDelay = 2000;
	let manualClose = false;

	function announceToScreenReader(text) {
		if (!liveRegion) return;
		const chunk = String(text);

		// on vide, on force un reflow, puis on remet le texte
		liveRegion.textContent = "";
		// force reflow pour que les lecteurs d’écran voient bien un changement
		void liveRegion.offsetWidth;
		liveRegion.textContent = chunk;

		// et on efface après un court délai pour éviter de retomber dessus en navigation
		setTimeout(() => {
			// on efface seulement si rien n’a changé entre-temps
			if (liveRegion.textContent === chunk) {
				liveRegion.textContent = "";
			}
		}, 2000);
	}

	// Ajoute un message dans le log visuel
	function append(text, fromServer) {
		if (!text || !log) {
			return;
		}

		const chunk = String(text);

		// Annonce au lecteur d'écran uniquement pour les messages serveur
		if (fromServer) {
			announceToScreenReader(chunk);
		}

		const htmlChunk = chunk.replace(/\n/g, "<br>");

		const lineDiv = document.createElement("div");
		lineDiv.className = "mud-line " + (fromServer ? "mud-line-server" : "mud-line-local");
		lineDiv.innerHTML = htmlChunk;
		log.appendChild(lineDiv);

		// Limiter le nombre de blocs dans l'historique
		while (log.children.length > MAX_LINES) {
			log.removeChild(log.firstChild);
		}

		// Ne pas casser la lecture si l'utilisateur est dans le log
		const active = document.activeElement;
		const userReadingHere = log.contains(active);

		if (!userReadingHere) {
			log.scrollTop = log.scrollHeight;
		}
	}

	function setStatus(msg) {
		append("[MUD] " + msg, true);
	}

	function connect() {
		manualClose = false;
		try {
			socket = new WebSocket(WS_URL);
		} catch (e) {
			setStatus("Échec ouverture WebSocket: " + e);
			return;
		}

		socket.onopen = function() {
			setStatus("Connexion établie avec le bridge MUD.");
		};

		socket.onmessage = function(event) {
			append(event.data, true);
			if (notifAudio && audioUnlocked) {
				notifAudio.currentTime = 0;
				notifAudio.play().catch(function() {});
			}
		};

		socket.onerror = function() {
			setStatus("Erreur WebSocket.");
		};

		socket.onclose = function() {
			socket = null;
			if (!manualClose) {
				setStatus("Connexion fermée, tentative de reconnexion dans " + (reconnectDelay / 1000) + "s...");
				setTimeout(connect, reconnectDelay);
			} else {
				setStatus("Connexion fermée.");
			}
		};
	}

	function pushCommandToHistory(cmd) {
		if (!cmd) return;
		cmdHistory.push(cmd);
		if (cmdHistory.length > CMD_HISTORY_LIMIT) {
			cmdHistory.shift();
		}
		historyIndex = cmdHistory.length;
	}

	function recallHistory(direction) {
		if (!cmdHistory.length) return;

		if (direction === "up") {
			if (historyIndex > 0) {
				historyIndex -= 1;
			}
		} else if (direction === "down") {
			if (historyIndex < cmdHistory.length) {
				historyIndex += 1;
			}
		}

		if (historyIndex >= 0 && historyIndex < cmdHistory.length) {
			input.value = cmdHistory[historyIndex];
		} else {
			// en dessous de la dernière commande -> champ vide
			input.value = "";
		}

		// place le curseur à la fin
		const len = input.value.length;
		input.setSelectionRange(len, len);
	}

	function sendCommand() {
		const cmd = input.value.trim();
		if (!cmd) {
			return;
		}
		if (!socket || socket.readyState !== WebSocket.OPEN) {
			setStatus("Connexion non prête, commande ignorée.");
			return;
		}

		// Déverrouillage audio
		if (!audioUnlocked && notifAudio) {
			try {
				notifAudio.muted = true;
				notifAudio.play().then(function() {
					notifAudio.pause();
					notifAudio.muted = false;
					audioUnlocked = true;
				}).catch(function() {});
			} catch (e) {}
		}

		socket.send(cmd);

		// On ne log plus la commande dans l’historique visuel.
		// append("> " + cmd, false);

		// On mémorise la commande pour l’historique clavier.
		pushCommandToHistory(cmd);

		input.value = "";
		input.focus();
	}

	sendBtn.addEventListener("click", function(e) {
		e.preventDefault();
		sendCommand();
	});

	input.addEventListener("keydown", function(e) {
		if (e.key === "Enter" && !e.shiftKey) {
			e.preventDefault();
			sendCommand();
			return;
		}

		if (e.key === "ArrowUp") {
			e.preventDefault();
			recallHistory("up");
			return;
		}

		if (e.key === "ArrowDown") {
			e.preventDefault();
			recallHistory("down");
			return;
		}
	});

	window.addEventListener("beforeunload", function() {
		if (socket && socket.readyState === WebSocket.OPEN) {
			manualClose = true;
			socket.close();
		}
	});

	window.addEventListener("load", function() {
		connect();
		input.focus();
	});
})();
</script>
