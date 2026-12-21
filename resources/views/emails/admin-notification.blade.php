<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $heading }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f8fafc;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#0f172a;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;">
                    <tr>
                        <td style="background-color:#0f172a;padding:24px 28px;color:#ffffff;">
                            <div style="font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#94a3b8;font-weight:700;">Eventio Admin Alert</div>
                            <h1 style="margin:6px 0 0;font-size:20px;line-height:1.3;font-weight:700;color:#ffffff;">{{ $heading }}</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.6;color:#334155;">{{ $summary }}</p>

                            @if(!empty($details))
                                <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:24px;">
                                    @foreach($details as $label => $value)
                                        <tr>
                                            <td style="padding:10px 16px;font-size:13px;font-weight:600;color:#64748b;border-bottom:1px solid #e2e8f0;width:38%;">{{ $label }}</td>
                                            <td style="padding:10px 16px;font-size:13px;color:#0f172a;border-bottom:1px solid #e2e8f0;">{{ $value }}</td>
                                        </tr>
                                    @endforeach
                                </table>
                            @endif

                            @if(!empty($actionUrl))
                                <a href="{{ $actionUrl }}" style="display:inline-block;background-color:#4f46e5;color:#ffffff;text-decoration:none;font-size:14px;font-weight:600;padding:12px 20px;border-radius:10px;">
                                    {{ $actionLabel ?? 'Open Admin Panel' }}
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px;background-color:#f8fafc;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">
                            Sent automatically by {{ config('app.name', 'Eventio') }}.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
