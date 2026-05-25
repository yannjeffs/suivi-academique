<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification de Connexion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 2px solid #4CAF50;
        }
        .header h1 {
            color: #4CAF50;
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 20px 0;
        }
        .info-box {
            background-color: #f8f9fa;
            border-left: 4px solid #4CAF50;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-row {
            margin: 10px 0;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .info-value {
            color: #333;
        }
        .alert-box {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #856404;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 12px;
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: #ffffff;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px 0;
        }
        .icon {
            font-size: 48px;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <div class="icon">🔐</div>
            <h1>Nouvelle Connexion Détectée</h1>
        </div>

        <div class="content">
            <p>Bonjour <strong>{{ $userName }}</strong>,</p>

            <p>Nous vous informons qu'une connexion a été effectuée sur votre compte.</p>

            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">📅 Date et heure :</span>
                    <span class="info-value">{{ $loginTime }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">🌍 Adresse IP :</span>
                    <span class="info-value">{{ $ipAddress }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">💻 Navigateur :</span>
                    <span class="info-value">{{ $userAgent }}</span>
                </div>
            </div>

            <div class="alert-box">
                <strong>⚠️ Ce n'était pas vous ?</strong>
                <p>Si vous ne reconnaissez pas cette connexion, veuillez modifier immédiatement votre mot de passe et contacter notre support.</p>
                <a href="{{ config('app.url') }}/reset-password" class="button">Modifier mon mot de passe</a>
            </div>

            <p>Si c'est bien vous qui venez de vous connecter, vous pouvez ignorer cet email.</p>

            <p>Cordialement,<br>L'équipe {{ config('app.name') }}</p>
        </div>

        <div class="footer">
            <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Tous droits réservés.</p>
        </div>
    </div>
</body>
</html>
