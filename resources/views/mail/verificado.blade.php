<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Runa Ativada - A Taverna</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #0a0a0a;
            font-family: Georgia, serif;
            color: #e0d6c9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 600px;
            background-color: #151515;
            border: 1px solid #2a2a2a;
            border-radius: 5px;
            overflow: hidden;
        }

        .header {
            background-color: #1a1a1a;
            padding: 30px 20px;
            border-bottom: 1px solid #d4af37;
            text-align: center;
        }

        .title {
            color: #d4af37;
            font-size: 32px;
            font-weight: bold;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .subtitle {
            color: #b3a68a;
            font-size: 16px;
            margin: 0;
            font-style: italic;
        }

        .content {
            padding: 40px 30px;
            line-height: 1.6;
            font-size: 16px;
            text-align: center;
        }

        .success-icon {
            font-size: 64px;
            color: #d4af37;
            margin: 20px 0;
        }

        .rune-decoration {
            font-size: 24px;
            color: #d4af37;
            margin: 30px 0;
        }

        .button {
            display: inline-block;
            background-color: #d4af37;
            color: #151515;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            padding: 15px 40px;
            border-radius: 5px;
            margin: 20px 0;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #c19b2a;
        }

        .footer {
            background-color: #1a1a1a;
            padding: 20px;
            border-top: 1px solid #2a2a2a;
            text-align: center;
        }

        .footer-text {
            color: #8c8c8c;
            font-size: 14px;
            margin: 0;
        }

        .message-box {
            background-color: #0d0d0d;
            border: 2px solid #333;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1 class="title">A Taverna</h1>
            <p class="subtitle">Que as runas guiem seu caminho</p>
        </div>

        <!-- CONTENT -->
        <div class="content">
            <div class="success-icon">✓</div>

            <h2 style="color: #d4af37; margin-bottom: 20px;">Runa Ativada com Sucesso!</h2>

            <p style="margin: 0 0 20px 0;">
               
                Sua runa foi ativada e sua essência foi reconhecida pelos antigos.
            </p>

            <div class="rune-decoration">✧ ✦ ✧</div>

            <div class="message-box">
                <p style="margin: 0; font-style: italic;">
                    "O portal se abre diante de você. A taverna aguarda sua chegada, guerreiro."
                </p>
            </div>

            <p style="margin: 20px 0;">
                Você agora pode adentrar nossos salões e desfrutar de todos os mistérios e conhecimentos
                que a taverna tem a oferecer.
            </p>

            <a href="{{ url('/') }}" class="button">
                ENTRAR NA TAVERNA
            </a>

            <div class="rune-decoration">✧ ✦ ✧</div>

            <p style="text-align: center; font-style: italic; margin: 20px 0 0 0;">
                "Que as runas continuem a guiar seus passos e que encontre refúgio em nossos salões."
            </p>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <p class="footer-text">© 2025 A Taverna. Todos os segredos guardados.</p>
        </div>
    </div>
</body>
</html>
