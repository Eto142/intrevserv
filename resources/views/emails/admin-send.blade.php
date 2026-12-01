<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine ?? 'Notification' }}</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, Helvetica, sans-serif; -webkit-font-smoothing: antialiased;">

    <!-- Preheader Text (Hidden but useful for inbox preview) -->
    <div style="display: none; max-height: 0; overflow: hidden;">
        Official notification from intrevserv regarding {{ $subjectLine }}.
    </div>

    <!-- Main Wrapper Table -->
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f4f4f4;">
        <tr>
            <td align="center" style="padding: 30px 10px;">

                <!-- Email Container (600px) -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border: 1px solid #dddddd; border-top: 4px solid #003366;">

                    <!-- Header / Logo -->
                    <tr>
                        <td align="center" style="padding: 25px 30px; border-bottom: 1px solid #eeeeee;">
                            <!-- IMPORTANT: Replace src with a full HTTPS URL -->
                            <img src="http://intrevserv.com/logo1.png" 
                                 alt="intrevserv Logo" 
                                 width="140" 
                                 style="display: block; margin: 0 auto; border: 0; max-width: 100%; height: auto;">
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 30px 30px 20px 30px;">
                            
                            <!-- Subject Heading -->
                            <h2 style="margin: 0 0 20px 0; font-family: Arial, Helvetica, sans-serif; font-size: 18px; font-weight: bold; color: #003366; line-height: 1.4;">
                                {{ $subjectLine }}
                            </h2>

                            <!-- Main Body Text -->
                            <div style="font-family: Arial, Helvetica, sans-serif; font-size: 15px; line-height: 1.6; color: #333333; margin-bottom: 30px;">
                                {!! nl2br(e($bodyMessage)) !!}
                            </div>

                            <!-- Closing (Optional, adds legitimacy) -->
                            <p style="font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.5; color: #555555; margin-top: 30px;">
                                Sincerely,<br>
                                <strong>The intrevserv Team</strong>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer / Disclaimer -->
                    <tr>
                        <td style="padding: 20px 30px; background-color: #f9f9f9; border-top: 1px solid #eeeeee; font-family: Arial, Helvetica, sans-serif; font-size: 12px; line-height: 1.5; color: #777777;">
                            <p style="margin: 0 0 10px 0;">
                                This is an automated message. Please do not reply directly to this email.
                            </p>
                            <p style="margin: 0; font-size: 11px; color: #999999;">
                                &copy; {{ date('Y') }} intrevserv. All rights reserved.<br>
                                If you believe you received this message in error, please contact support.
                            </p>
                        </td>
                    </tr>

                </table>
                <!-- End Email Container -->

            </td>
        </tr>
    </table>
    <!-- End Main Wrapper Table -->

</body>
</html>