#!/usr/bin/env python3
import asyncio
import signal
import sys
import html
import websockets
import re

ANSI_ESCAPE_RE = re.compile(r'\x1b\[[0-9;]*[A-Za-z]')
CONTROL_RE = re.compile(r'[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]')

# Config de base
TELNET_HOST = "127.0.0.1"
TELNET_PORT = 4000

WS_HOST = "0.0.0.0"   # écoute sur toutes les interfaces
WS_PORT = 8765        # port WebSocket pour le bridge

def clean_text(text: str) -> str:
	# Supprimer les codes de couleur ANSI
	text = ANSI_ESCAPE_RE.sub('', text)
	# Supprimer les caractères de contrôle non utiles
	text = CONTROL_RE.sub('', text)
	text=text.replace("\uFFFD", "")
	text = text.replace("\r\n", "\n").replace("\r", "\n")
	return text
	

async def bridge_connection(websocket):
	"""
	Pour chaque client WebSocket :
	- ouvre une connexion telnet vers Evennia
	- fait le pont entre WebSocket <-> telnet
	"""
	
	reader = None
	writer = None

	try:
		# Connexion telnet vers Evennia
		reader, writer = await asyncio.open_connection(TELNET_HOST, TELNET_PORT)

		async def ws_to_telnet():
			# Tout ce que le JS envoie part vers Evennia
			async for message in websocket:
				data = (message + "\n").encode("utf-8", errors="replace")
				writer.write(data)
				await writer.drain()

		async def telnet_to_ws():
			# Tout ce que Evennia renvoie, on le pousse au navigateur
			while True:
				data = await reader.read(1024)
				if not data:
					# Connexion Telnet fermée
					try:
						await websocket.send("[Connexion MUD fermée par le serveur]\n")
					except Exception:
						pass
					break
				text = data.decode("utf-8", errors="ignore")
				text = clean_text(text)
				if text:
					await websocket.send(text)
				else:
					continue
					
				

		task_ws = asyncio.create_task(ws_to_telnet())
		task_telnet = asyncio.create_task(telnet_to_ws())

		done, pending = await asyncio.wait(
			{task_ws, task_telnet},
			return_when=asyncio.FIRST_COMPLETED,
		)

		for task in pending:
			task.cancel()

	except (ConnectionRefusedError, OSError) as e:
		msg = f"[Erreur de connexion au MUD: {e}]\n"
		try:
			await websocket.send(msg)
		except Exception:
			pass

	finally:
		if writer is not None:
			try:
				writer.close()
				await writer.wait_closed()
			except Exception:
				pass


async def ws_handler(websocket):
	"""
	Handler principal WebSocket.
	On ne regarde pas le path, on bridge direct.
	"""
	await bridge_connection(websocket)


async def main():
	async with websockets.serve(
		ws_handler,
		WS_HOST,
		WS_PORT,
		ping_interval=20,
		ping_timeout=120,
		max_size=None,
	):
		print(f"Bridge MUD WebSocket en écoute sur {WS_HOST}:{WS_PORT}")
		stop = asyncio.Future()

		loop = asyncio.get_running_loop()
		for sig in (signal.SIGINT, signal.SIGTERM):
			loop.add_signal_handler(sig, stop.set_result, None)

		await stop


if __name__ == "__main__":
	try:
		asyncio.run(main())
	except KeyboardInterrupt:
		sys.exit(0)
