<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anti-Hacker Lab - Result</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
        }
        h1 {
            font-size: 24px;
            margin-bottom: 30px;
            color: #333;
        }
        .result-section {
            margin-bottom: 25px;
            padding: 20px;
            border-radius: 6px;
            background: #d4edda;
            border-left: 4px solid #28a745;
        }
        .result-section h2 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #333;
        }
        .output {
            font-family: 'Courier New', monospace;
            background: white;
            padding: 10px;
            border-radius: 4px;
            font-size: 14px;
            word-break: break-all;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Anti-Hacker Lab</h1>
        
        <div class="result-section">
            <h2>Output</h2>
            <div class="output"><?= esc($user_input) ?></div>
        </div>
        
        <a href="/antihackerlab" class="back-link">← Back to Form</a>
    </div>
</body>
</html>
