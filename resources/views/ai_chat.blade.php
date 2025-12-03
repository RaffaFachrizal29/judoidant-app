<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JudoIdant Artificial Intelligence</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/style.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://aai.digihome.co.id/webhook/595b5c4f-8762-4a3e-91c6-1ba410e31b7d/chat">
</head>
<body>

    <input id="msg" placeholder="Tulis pesan..." />
<button onclick="sendMsg()">Kirim</button>

<div id="chat"></div>

<script>
async function sendMsg() {
  const text = document.getElementById("msg").value;

  const res = await fetch("https://aai.digihome.co.id/webhook/595b5c4f-8762-4a3e-91c6-1ba410e31b7d/chat", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ message: text })
  });

  const data = await res.json();
  document.getElementById("chat").innerHTML += `<p>Bot: ${data.reply}</p>`;
}
</script>

</body>
</html>