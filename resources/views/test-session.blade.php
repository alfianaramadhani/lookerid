<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Session & CSRF</title>
    <meta name="csrf-token" content="{{ $csrf_token }}">
    <style>
        body {
            font-family: sans-serif;
            padding: 2rem;
            background: #f4f4f4;
        }
        button {
            padding: 0.6rem 1rem;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #1e40af;
        }
        pre {
            background: white;
            padding: 1rem;
            border-radius: 6px;
            margin-top: 1rem;
        }
    </style>
</head>
<body>
    <h1>🔍 Test Session & CSRF</h1>
    <p>Tekan tombol di bawah untuk mengirim POST request ke server.</p>

    <button id="sendBtn">Kirim Request</button>

    <pre id="result">Hasil akan muncul di sini...</pre>

    <script>
        document.getElementById('sendBtn').addEventListener('click', function () {
            fetch('/test-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ test: 'ok' })
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('result').textContent = JSON.stringify(data, null, 2);
            })
            .catch(err => {
                document.getElementById('result').textContent = 'Error: ' + err;
            });
        });
    </script>
</body>
</html>
