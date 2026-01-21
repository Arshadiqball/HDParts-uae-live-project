<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HD Parts API Documentation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui.css" />
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        #swagger-ui {
            max-width: 1460px;
            margin: 0 auto;
            padding: 20px;
        }
        .topbar {
            display: none;
        }
        .auth-container {
            background: #f8f9fa;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            max-width: 1460px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            gap: 30px;
            align-items: flex-start;
            flex-wrap: wrap;
        }
        .servers-section {
            flex: 1;
            min-width: 250px;
        }
        .auth-section {
            flex: 2;
            min-width: 400px;
        }
        .auth-input {
            width: 100%;
            max-width: 500px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            margin-right: 10px;
        }
        .auth-button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .auth-button:hover {
            background: #0056b3;
        }
        .auth-status {
            margin-top: 10px;
            font-size: 14px;
            color: #28a745;
        }
    </style>
</head>
<body>

    {{-- API Server Configuration --}}
    @php
        $servers = [
            [
                'url' => 'http://127.0.0.1:8000/api',
                'description' => 'Local development server'
            ]
        ];
        $apiInfo = [
            'title' => 'HD Parts API Documentation',
            'version' => '2.0.0',
            'description' => 'Complete API documentation for HD Parts authentication and home functionality'
        ];
    @endphp

    {{-- API Information Section --}}
    <div style="max-width: 1460px; margin: 0 auto 20px auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 15px;">
            <h1 style="margin: 0 0 5px 0; color: #333; font-size: 28px;">{{ $apiInfo['title'] }}</h1>
            <div style="color: #666; font-size: 16px; margin-bottom: 10px;">{{ $apiInfo['description'] }}</div>
            <div style="display: inline-block; background: #007bff; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">
                Version {{ $apiInfo['version'] }}
            </div>
        </div>
    </div>


    {{-- Authorization Section --}}
    <div class="auth-container">
        <div class="servers-section">
            <div style="margin-bottom: 10px;">
                <strong>🌐 Server</strong>
                <span style="color: #666; font-size: 12px;">(API Base URL)</span>
            </div>
            <div style="padding: 10px; background: white; border-radius: 4px; border: 1px solid #ddd;">
                <div style="font-size: 14px; color: #333;">
                    <strong>Local Development:</strong><br>
                    <code style="background: #f1f3f4; padding: 2px 6px; border-radius: 3px; font-size: 12px;">{{ env('APP_URL') }}/api</code>
                </div>
            </div>
        </div>
        
        <div class="auth-section">
            <div style="margin-bottom: 10px;">
                <strong>🔐 Authorization</strong>
                <span style="color: #666; font-size: 12px;">(Enter your access token from login response)</span>
            </div>
            <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 10px;">
                <input 
                    type="text" 
                    id="auth-token" 
                    class="auth-input" 
                    placeholder="Enter your access_token here (e.g., eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...)"
                    style="flex: 1; min-width: 300px;"
                />
                <button class="auth-button" onclick="saveToken()">💾 Save Token</button>
                <button class="auth-button" onclick="clearToken()" style="background: #dc3545;">🗑️ Clear</button>
            </div>
            <div id="auth-status" class="auth-status" style="display: none;"></div>
        </div>
    </div>
    <div id="swagger-ui"></div>
    
    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui-bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = function() {
            const ui = SwaggerUIBundle({
                url: "/swagger-docs/swagger-api.yaml",
                dom_id: '#swagger-ui',
                deepLinking: true,
                presets: [
                    SwaggerUIBundle.presets.apis,
                    SwaggerUIStandalonePreset
                ],
                plugins: [
                    SwaggerUIBundle.plugins.DownloadUrl
                ],
                layout: "StandaloneLayout",
                defaultModelsExpandDepth: 1,
                defaultModelExpandDepth: 1,
                docExpansion: "none",
                filter: true,
                showExtensions: true,
                showCommonExtensions: true,
                tryItOutEnabled: true,
                // Add Bearer token authorization
                requestInterceptor: (request) => {
                    const token = document.getElementById('auth-token').value;
                    if (token) {
                        request.headers['Authorization'] = 'Bearer ' + token;
                    }
                    return request;
                }
            });
            
            window.ui = ui;
        }

        // Token management functions
        function saveToken() {
            const token = document.getElementById('auth-token').value.trim();
            if (token) {
                localStorage.setItem('swagger-auth-token', token);
                showStatus('✅ Token saved! All API requests will now include this token.', '#28a745');
            } else {
                showStatus('❌ Please enter a token first.', '#dc3545');
            }
        }

        function clearToken() {
            document.getElementById('auth-token').value = '';
            localStorage.removeItem('swagger-auth-token');
            showStatus('🗑️ Token cleared.', '#6c757d');
        }

        function loadSavedToken() {
            const savedToken = localStorage.getItem('swagger-auth-token');
            if (savedToken) {
                document.getElementById('auth-token').value = savedToken;
                showStatus('📋 Saved token loaded.', '#17a2b8');
            }
        }

        function showStatus(message, color) {
            const statusDiv = document.getElementById('auth-status');
            statusDiv.textContent = message;
            statusDiv.style.color = color;
            statusDiv.style.display = 'block';
            setTimeout(() => {
                statusDiv.style.display = 'none';
            }, 3000);
        }

        // Load saved token on page load
        document.addEventListener('DOMContentLoaded', loadSavedToken);
    </script>
</body>
</html>