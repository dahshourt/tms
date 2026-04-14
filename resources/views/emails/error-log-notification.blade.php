<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>TMS Error Alert</title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td {
            font-family: Arial, Helvetica, sans-serif !important;
        }
    </style>
    <![endif]-->
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f4f4f4;">
    <tr>
        <td style="padding: 20px 0;">
            <!-- Main Container -->
            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="95%"
                   style="max-width: 1200px; margin: 0 auto; background-color: #ffffff; border-radius: 8px;">
                <!-- Header -->
                <tr>
                    <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); background-color: #667eea; padding: 25px 30px; text-align: center; border-radius: 8px 8px 0 0;">
                        <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: bold;">🚨 TMS Error Alert</h1>
                        <p style="margin: 5px 0 0 0; color: #ffffff; font-size: 14px; opacity: 0.9;">A new error has been logged in the system</p>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding: 30px;">
                        <!-- Alert Box -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                               style="background-color: #fee; border-left: 4px solid #c00; margin-bottom: 25px;">
                            <tr>
                                <td style="padding: 15px 20px;">
                                    <h2 style="margin: 0 0 8px 0; color: #c00; font-size: 16px; font-weight: bold;">Error Message</h2>
                                    <p style="margin: 0; font-size: 14px; color: #333;">{{ data_get($errorData, 'message') }}</p>
                                </td>
                            </tr>
                        </table>

                        <!-- Spacer -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tr>
                                <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                            </tr>
                        </table>

                        <!-- Section: Log Information -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 15px;">
                            <tr>
                                <td style="padding: 0 0 10px 0; border-bottom: 2px solid #667eea;">
                                    <h3 style="margin: 0; color: #667eea; font-size: 16px; font-weight: 600;">Log Information</h3>
                                </td>
                            </tr>
                        </table>
                        
                        <!-- Spacer -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tr>
                                <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                            </tr>
                        </table>
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 20px;">
                            <tr>
                                <!-- Log ID -->
                                <td width="23%" style="padding: 0 10px 0 0; vertical-align: top;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                           style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                        <tr>
                                            <td style="padding: 15px;">
                                                <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">LOG ID</div>
                                                <div style="font-size: 14px; color: #2d3748; font-weight: 500;"><strong style="color: #c00;">#{{ data_get($errorData, 'log_id') }}</strong></div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>

                                <!-- Error Level -->
                                <td width="23%" style="padding: 0 10px; vertical-align: top;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                           style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                        <tr>
                                            <td style="padding: 15px;">
                                                <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">ERROR LEVEL</div>
                                                <div style="font-size: 14px; color: #2d3748; font-weight: 500;"><strong style="color: #c00;">{{ data_get($errorData, 'level_name') }}</strong></div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>

                                <!-- Timestamp -->
                                <td width="23%" style="padding: 0 10px; vertical-align: top;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                           style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                        <tr>
                                            <td style="padding: 15px;">
                                                <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">TIMESTAMP</div>
                                                <div style="font-size: 14px; color: #2d3748; font-weight: 500;">{{ data_get($errorData, 'timestamp') }}</div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>

                                <!-- Log Hash -->
                                <td width="23%" style="padding: 0 0 0 10px; vertical-align: top;">
                                    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                           style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                        <tr>
                                            <td style="padding: 15px;">
                                                <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">LOG HASH</div>
                                                <div style="font-size: 11px; color: #2d3748; font-weight: 500; font-family: monospace;">{{ data_get($errorData, 'log_hash', 'N/A') }}</div>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>

                        <!-- Spacer -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tr>
                                <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                            </tr>
                        </table>

                        <!-- Section: Request Information -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 15px;">
                            <tr>
                                <td style="padding: 0 0 10px 0; border-bottom: 2px solid #667eea;">
                                    <h3 style="margin: 0; color: #667eea; font-size: 16px; font-weight: 600;">
                                        @if(isset($errorData['url']) && str_starts_with($errorData['url'], 'php artisan'))
                                            Cron Job Information
                                        @else
                                            Request Information
                                        @endif
                                    </h3>
                                </td>
                            </tr>
                        </table>
                        
                        <!-- Spacer -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tr>
                                <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                            </tr>
                        </table>
                        
                        @if(data_get($errorData, 'url') && str_starts_with(data_get($errorData, 'url'), 'php artisan'))
                            <!-- Cron Job Command -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                   style="background-color: #fff3cd; border: 2px solid #ffc107; margin-bottom: 15px;">
                                <tr>
                                    <td style="padding: 15px 20px;">
                                        <div style="font-size: 12px; color: #856404; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; font-weight: 600;">CRON JOB COMMAND</div>
                                        <div style="font-size: 15px; color: #856404; font-weight: 600; word-break: break-all; font-family: 'Courier New', Courier, monospace; line-height: 1.6;">{{ data_get($errorData, 'url') }}</div>
                                    </td>
                                </tr>
                            </table>
                        @else
                            <!-- HTTP Method & IP Address -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 15px;">
                                <tr>
                                    <!-- HTTP Method -->
                                    <td width="48%" style="padding: 0 10px 0 0; vertical-align: top;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                               style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                            <tr>
                                                <td style="padding: 15px;">
                                                    <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">HTTP METHOD</div>
                                                    <div style="font-size: 14px; color: #2d3748; font-weight: 500;">{{ data_get($errorData, 'http_method', 'N/A') }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>

                                    <!-- IP Address -->
                                    <td width="48%" style="padding: 0 0 0 10px; vertical-align: top;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                               style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                            <tr>
                                                <td style="padding: 15px;">
                                                    <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">IP ADDRESS</div>
                                                    <div style="font-size: 14px; color: #2d3748; font-weight: 500;">{{ data_get($errorData, 'ip_address', 'N/A') }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- URL -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                   style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; margin-bottom: 15px;">
                                <tr>
                                    <td style="padding: 15px;">
                                    <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">URL</div>
                                    <div style="font-size: 12px; color: #2d3748; font-weight: 500; word-break: break-all;">{{ data_get($errorData, 'url', 'N/A') }}</div>
                                    </td>
                                </tr>
                            </table>
                        @endif

                        <!-- Referer URL -->
                        @if(data_get($errorData, 'referer_url'))
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                   style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; margin-bottom: 25px;">
                                <tr>
                                    <td style="padding: 15px;">
                                        <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">REFERER URL</div>
                                        <div style="font-size: 12px; color: #2d3748; font-weight: 500; word-break: break-all;">{{ data_get($errorData, 'referer_url') }}</div>
                                    </td>
                                </tr>
                            </table>
                        @else
                            <div style="margin-bottom: 25px;"></div>
                        @endif

                        <!-- Section: User Information -->
                        @if(data_get($errorData, 'user_name'))
                            <!-- Spacer -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                                </tr>
                            </table>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 15px;">
                                <tr>
                                    <td style="padding: 0 0 10px 0; border-bottom: 2px solid #667eea;">
                                        <h3 style="margin: 0; color: #667eea; font-size: 16px; font-weight: 600;">User Information</h3>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Spacer -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                                </tr>
                            </table>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 20px;">
                                <tr>
                                    <!-- User Name -->
                                    <td width="31%" style="padding: 0 10px 0 0; vertical-align: top;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                               style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                            <tr>
                                                <td style="padding: 15px;">
                                                    <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">USER NAME</div>
                                                    <div style="font-size: 14px; color: #2d3748; font-weight: 500;">{{ data_get($errorData, 'user_name') }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>

                                    <!-- User Email -->
                                    <td width="31%" style="padding: 0 10px; vertical-align: top;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                               style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                            <tr>
                                                <td style="padding: 15px;">
                                                    <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">USER EMAIL</div>
                                                    <div style="font-size: 14px; color: #2d3748; font-weight: 500;">{{ data_get($errorData, 'user_email') }}</div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>

                                    <!-- User Group -->
                                    @if(data_get($errorData, 'user_group'))
                                        <td width="31%" style="padding: 0 0 0 10px; vertical-align: top;">
                                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                                   style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px;">
                                                <tr>
                                                    <td style="padding: 15px;">
                                                        <div style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; font-weight: 600;">USER GROUP</div>
                                                        <div style="font-size: 14px; color: #2d3748; font-weight: 500;">{{ data_get($errorData, 'user_group') }}</div>
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                    @endif
                                </tr>
                            </table>
                        @endif

                        <!-- Section: Additional Context -->
                        @if(data_get($errorData, 'context') && count(data_get($errorData, 'context', [])) > 0)
                            <!-- Spacer -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                                </tr>
                            </table>

                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin-bottom: 15px;">
                                <tr>
                                    <td style="padding: 0 0 10px 0; border-bottom: 2px solid #667eea;">
                                        <h3 style="margin: 0; color: #667eea; font-size: 16px; font-weight: 600;">Additional Context</h3>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Spacer -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                <tr>
                                    <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                                </tr>
                            </table>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                                   style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 6px; margin-bottom: 20px;">
                                <tr>
                                    <td style="padding: 15px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #ffffff; border: 1px solid #e9ecef;">
                                            <tr>
                                                <td style="padding: 10px; font-family: 'Courier New', Courier, monospace; font-size: 12px; color: #495057;">
                                                    <pre style="margin: 0; font-family: 'Courier New', Courier, monospace; font-size: 12px; white-space: pre-wrap; word-wrap: break-word;">{{ json_encode(data_get($errorData, 'context', []), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        @endif

                        <!-- Spacer -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tr>
                                <td style="height: 20px; line-height: 20px; font-size: 20px;">&nbsp;</td>
                            </tr>
                        </table>

                        <!-- Button -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tr>
                                <td style="text-align: center; padding: 10px 0;">
                                    <!--[if mso]>
                                    <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{ route('log-viewer.show', ['id' => data_get($errorData, 'log_id')]) }}" style="height:44px;v-text-anchor:middle;width:200px;" arcsize="14%" strokecolor="#667eea" fillcolor="#667eea">
                                        <w:anchorlock/>
                                        <center style="color:#ffffff;font-family:Arial,sans-serif;font-size:14px;font-weight:bold;">View Error Details</center>
                                    </v:roundrect>
                                    <![endif]-->
                                    <!--[if !mso]><!-->
                                    <a href="{{ route('log-viewer.show', ['id' => data_get($errorData, 'log_id')]) }}"
                                       style="display: inline-block; padding: 12px 30px; background-color: #667eea; color: #ffffff !important; text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 14px; font-family: Arial, sans-serif; border: 2px solid #667eea;">View Error Details</a>
                                    <!--<![endif]-->
                                </td>
                            </tr>
                        </table>
                        
                        <!-- Spacer -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                            <tr>
                                <td style="height: 10px; line-height: 10px; font-size: 10px;">&nbsp;</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background-color: #f8f9fa; padding: 20px; text-align: center; border-radius: 0 0 8px 8px;">
                        <p style="margin: 0 0 5px 0; color: #666; font-size: 12px;">This is an automated notification from TMS</p>
                        <p style="margin: 0; color: #666; font-size: 12px;">Please do not reply to this email</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
