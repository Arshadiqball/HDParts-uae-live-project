<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HD Parts API - Home & General Documentation</title>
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
    </style>
</head>
<body>

    {{-- API Information Section --}}
    <div style="max-width: 1460px; margin: 0 auto 20px auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 15px;">
            <h1 style="margin: 0 0 5px 0; color: #333; font-size: 28px;">HD Parts API - Home & General</h1>
            <div style="color: #666; font-size: 16px; margin-bottom: 10px;">Home page functionality, promotions, search, and brand listings</div>
            <div style="display: inline-block; background: #007bff; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold;">
                Version 2.0.0
            </div>
        </div>
    </div>

    <div id="swagger-ui"></div>

    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui-bundle.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5.9.0/swagger-ui-standalone-preset.js"></script>
    <script>
        window.onload = function() {
            const ui = SwaggerUIBundle({
                url: "/swagger-docs/home-general-api.yaml",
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
                docExpansion: "list",
                filter: true,
                showExtensions: true,
                showCommonExtensions: true,
                tryItOutEnabled: true,
                persistAuthorization: true
            });

            window.ui = ui;
        }
    </script>
</body>
</html>