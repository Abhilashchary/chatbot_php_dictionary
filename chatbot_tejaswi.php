<?php
function fetchFromAPI($query) {
    $url = 'https://api.dictionaryapi.dev/api/v2/entries/en/' . urlencode($query);
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (isset($data[0]['meanings'][0]['definitions'][0]['definition'])) {
        return $data[0]['meanings'][0]['definitions'][0]['definition'];
    }

    return "Sorry, I couldn't find a definition for that word.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userMessage = strtolower(trim($_POST['message']));
    $response = fetchFromAPI($userMessage);
    echo $response;
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Advanced Modern Chatbot with Dictionary API</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #74b9ff, #0984e3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        #chatContainer {
            background-color: #fff;
            width: 420px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
        }
        #chatHeader {
            background-color: #0984e3;
            color: white;
            padding: 20px;
            font-size: 1.2em;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        #chatBox {
            height: 400px;
            overflow-y: auto;
            padding: 20px;
            background-color: #f1f2f6;
        }
        #chatBox div {
            margin-bottom: 12px;
        }
        .user { color: #1e90ff; }
        .bot { color: #2ed573; }
        #inputContainer {
            display: flex;
            padding: 15px;
            background-color: #fff;
            border-top: 1px solid #eee;
        }
        input[type="text"] {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 25px;
            background-color: #f1f2f6;
            outline: none;
        }
        button {
            margin-left: 10px;
            background-color: #0984e3;
            color: white;
            border: none;
            border-radius: 25px;
            padding: 12px 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
        }
        button i {
            margin-left: 8px;
        }
        button:hover {
            background-color: #74b9ff;
        }
    </style>
    <script>
        function sendMessage() {
            const userMessage = document.getElementById('userMessage').value;
            const chatBox = document.getElementById('chatBox');
            if (userMessage.trim() === '') return;

            chatBox.innerHTML += `<div class="user"><strong>You:</strong> ${userMessage}</div>`;

            fetch('', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `message=${encodeURIComponent(userMessage)}`
            })
            .then(response => response.text())
            .then(data => {
                chatBox.innerHTML += `<div class="bot"><strong>Bot:</strong> ${data}</div>`;
                document.getElementById('userMessage').value = '';
                chatBox.scrollTop = chatBox.scrollHeight;
            });
        }
    </script>
</head>
<body>
    <div id="chatContainer">
        <div id="chatHeader">
            <i class="fas fa-robot"></i>&nbsp; Advanced Chatbot
        </div>
        <div id="chatBox"></div>
        <div id="inputContainer">
            <input type="text" id="userMessage" placeholder="Ask for a word definition..." />
            <button onclick="sendMessage()">Send <i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
</body>
</html>
