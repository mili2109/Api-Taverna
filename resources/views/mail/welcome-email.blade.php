<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>A Runa da Taverna - TAVERNA</title>
    <!--[if mso]>
    <style type="text/css">
    body, table, td {font-family: Arial, Helvetica, sans-serif !important;}
    </style>
    <![endif]-->
</head>
<body style="margin: 0; padding: 0; background-color: #0a0a0a; font-family: Georgia, serif; color: #e0d6c9;">
    <center>
        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse;">
            <!-- BACKGROUND CONTAINER -->
            <tr>
                <td align="center" bgcolor="#0a0a0a" style="padding: 20px 0;">
                    <!-- MAIN CONTAINER -->
                    <table border="0" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; background-color: #151515; border: 1px solid #2a2a2a;">
                        <!-- HEADER -->
                        <tr>
                            <td align="center" bgcolor="#1a1a1a" style="padding: 30px 20px; border-bottom: 1px solid #d4af37;">
                                <h1 style="color: #d4af37; font-size: 32px; font-weight: bold; margin: 0 0 5px 0; text-transform: uppercase; letter-spacing: 2px; font-family: Georgia, serif;">A Taverna</h1>
                                <p style="color: #b3a68a; font-size: 16px; margin: 0; font-style: italic;">Que as runas guiem seu caminho</p>
                            </td>
                        </tr>

                        <!-- CONTENT -->
                        <tr>
                            <td style="padding: 30px; line-height: 1.6; font-size: 16px; color: #e0d6c9;">
                                <p style="margin: 0 0 20px 0;">Olá, <strong style="color: #d4af37;">{{$user->name}}</strong>. A escuridão sussurra seu nome.</p>
                                <p style="margin: 0 0 20px 0;">Para cruzar o limiar e adentrar nossos salões, você deve invocar a runa com sua essência.</p>

                                <!-- RUNE DECORATION -->
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin: 20px 0;">
                                    <tr>
                                        <td align="center" style="font-size: 24px; color: #d4af37; padding: 10px 0;">
                                            ✧ ✦ ✧
                                        </td>
                                    </tr>
                                </table>

                                <!-- CODE BOX -->
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin: 30px 0;">
                                    <tr>
                                        <td align="center">
                                            <table border="0" cellpadding="0" cellspacing="0" width="80%" style="border-collapse: collapse; background-color: #0d0d0d; border: 2px solid #333;">
                                                <tr>
                                                    <td align="center" style="font-family: 'Courier New', Courier, monospace; font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #d4af37; padding: 20px;">
                                                        {{$user->codigo}}
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>

                                <p style="margin: 0 0 20px 0; text-align: center;">Use sua própria magia para decifrar o código acima, ou clique no talismã abaixo para um ritual mais rápido.</p>

                                <!-- BUTTON -->
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin: 30px 0;">
                                    <tr>
                                        <td align="center">
                                            <table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; background-color: #d4af37; border-radius: 5px;">
                                                <tr>
                                                    <td align="center" width="280" style="background-color: #d4af37; padding: 15px 0; border-radius: 5px;">
<a href="{{ url('valida_mail/'.$user->codigo) }}"
   target="_blank"
   style="color: #151515; text-decoration: none; font-weight: bold; font-size: 18px; display: block;">
   ATIVAR RUNA
</a>                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>

                                <!-- RUNE DECORATION -->
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin: 20px 0;">
                                    <tr>
                                        <td align="center" style="font-size: 24px; color: #d4af37; padding: 10px 0;">
                                            ✧ ✦ ✧
                                        </td>
                                    </tr>
                                </table>

                                <p style="text-align: center; font-style: italic; margin: 20px 0 0 0;">
                                    "Que as runas guiem seu caminho e que a taverna lhe ofereça refúgio."
                                </p>
                            </td>
                        </tr>

                        <!-- FOOTER -->
                        <tr>
                            <td align="center" bgcolor="#1a1a1a" style="padding: 20px; border-top: 1px solid #2a2a2a;">
                                <p style="color: #8c8c8c; font-size: 14px; margin: 0;">© 2025 A Taverna. Todos os segredos guardados.</p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>
