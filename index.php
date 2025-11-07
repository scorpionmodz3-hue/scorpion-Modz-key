<?php
// index.php — Key Login Page for RetiredGamer Mods
date_default_timezone_set("UTC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Scorpion modz Key Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: radial-gradient(circle at top, #0d1117, #000);
            color: #e6edf3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        h1 {
            color: #58a6ff;
            text-align: center;
        }
        form {
            background: #161b22;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(88,166,255,0.25);
            width: 320px;
            text-align: center;
        }
        input[type=text] {
            width: 85%;
            padding: 10px;
            margin: 12px 0;
            border: 1px solid #30363d;
            border-radius: 8px;
            background: #0d1117;
            color: white;
            font-size: 15px;
            text-align: center;
        }
        input[type=submit] {
            background: #238636;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
        }
        input[type=submit]:hover {
            background: #2ea043;
        }
        .footer {
            margin-top: 20px;
            color: #8b949e;
            font-size: 13px;
        }
        .status {
            margin-top: 8px;
            color: #8b949e;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <h1>🔑 RetiredGamer Key Login</h1>
    <form id="keyForm" action="verify_key2.php" method="POST">
        <input id="keyInput" type="text" name="key" placeholder="Enter your access key" required autocomplete="off"><br>
        <input type="submit" value="Verify Key">
    </form>

    <div class="status" id="status">Status: waiting</div>

    <div class="footer">
        Server Time (UTC): <?php echo date("Y-m-d H:i:s"); ?>
    </div>

<script>
// Auto-poll the server for the current key and auto-fill / auto-submit when it changes.
// IMPORTANT: This approach exposes the current key to the client. If this key is sensitive, consider using a secure mechanism (authentication, signed tokens, server-side only verification, or WebSockets with auth).
(function() {
    const keyInput = document.getElementById('keyInput');
    const statusEl = document.getElementById('status');
    const form = document.getElementById('keyForm');

    let lastSeenKey = null;
    const POLL_INTERVAL_MS = 5000; // how often to check the server key (5s)

    async function fetchServerKey() {
        try {
            const resp = await fetch('get_key.php', { cache: 'no-store' });
            if (!resp.ok) throw new Error('Network response not ok');
            const data = await resp.json();
            return data.key ?? null;
        } catch (err) {
            console.error('Failed to fetch key:', err);
            return null;
        }
    }

    async function poll() {
        const serverKey = await fetchServerKey();
        if (serverKey === null) {
            statusEl.textContent = 'Status: cannot reach server';
        } else {
            // If we detect the server key has changed to a new value, auto-fill and submit.
            if (lastSeenKey === null) {
                // first time poll
                lastSeenKey = serverKey;
                statusEl.textContent = 'Status: key fetched (waiting for change)';
            } else if (serverKey !== lastSeenKey) {
                lastSeenKey = serverKey;
                statusEl.textContent = 'Status: server key changed — auto-submitting';
                // Set input, and submit the form automatically
                keyInput.value = serverKey;
                // small delay to let UI update (optional)
                setTimeout(() => {
                    form.submit();
                }, 250);
                return; // after submit we stop the poll (page will reload or change)
            } else {
                // same key as before
                statusEl.textContent = 'Status: key unchanged';
            }
        }
        // continue polling
        setTimeout(poll, POLL_INTERVAL_MS);
    }

    // Optional: if the user manually types in the field, don't override the input until server changes.
    keyInput.addEventListener('input', () => {
        statusEl.textContent = 'Status: manual input';
    });

    // Start polling when page loads
    window.addEventListener('load', () => {
        poll();
    });
})();
</script>
</body>
</html>