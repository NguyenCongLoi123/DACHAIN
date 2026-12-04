<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khôi phục mật khẩu - DACHAIN</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; margin: 0; padding: 0; background-color: #f8fafc; color: #334155; }
        .wrapper { width: 100%; padding-bottom: 40px; background-color: #f8fafc; }
        .main { background-color: #ffffff; margin: 20px auto; width: 100%; max-width: 600px; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border-spacing: 0; }
        .header-banner { background: linear-gradient(135deg, #8C3A32 0%, #B85A4F 100%); padding: 40px 20px; text-align: center; }
        .content { padding: 40px 30px; line-height: 1.6; }
        .footer { text-align: center; padding: 30px; font-size: 13px; color: #94a3b8; }
        .btn-gradient { background: linear-gradient(135deg, #8C3A32 0%, #B85A4F 100%); color: #ffffff !important; padding: 14px 28px; text-decoration: none; border-radius: 12px; display: inline-block; font-weight: bold; box-shadow: 0 4px 12px rgba(140, 58, 50, 0.3); }
        .logo-text { color: #ffffff; font-size: 28px; font-weight: 800; letter-spacing: 1px; margin: 0; text-transform: uppercase; }
        .logo-sub { color: rgba(255, 255, 255, 0.8); font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="main">
            <tr>
                <td class="header-banner">
                    <h1 class="logo-text">DACHAIN</h1>
                    <div class="logo-sub">Cổng thông tin DACHAIN</div>
                </td>
            </tr>
            <tr>
                <td class="content">
                    <div style="text-align: center;">
                        <h2 style="color: #1e293b; font-size: 24px; margin-bottom: 20px;">Khôi phục mật khẩu tài khoản</h2>
                        <p style="font-size: 16px; color: #64748b;">Chào bạn,</p>
                        <p style="font-size: 16px; color: #64748b;">Chúng tôi nhận được yêu cầu khôi phục mật khẩu cho tài khoản của bạn trên hệ thống <strong>DACHAIN</strong>. Vui lòng click vào nút bên dưới để tiến hành thiết lập mật khẩu mới:</p>
                        <div style="margin: 35px 0;">
                            <a href="{{ config('app.frontend_url') }}/reset-password?token={{ urlencode($token) }}&role={{ urlencode($role) }}" class="btn-gradient">Đặt lại mật khẩu</a>
                        </div>
                        <p style="font-size: 14px; color: #94a3b8; margin-bottom: 30px;">Đường dẫn khôi phục mật khẩu này có hiệu lực trong vòng <strong>60 phút</strong>. Tuyệt đối không chia sẻ liên kết này cho bất kỳ ai.</p>
                        <div style="margin-top: 50px; padding-top: 25px; border-top: 1px solid #e2e8f0;">
                            <p style="font-size: 13px; color: #94a3b8;">Nếu bạn không yêu cầu khôi phục mật khẩu này, vui lòng bỏ qua email này hoặc liên hệ với bộ phận hỗ trợ của chúng tôi để bảo vệ an toàn tài khoản.</p>
                        </div>
                    </div>
                </td>
            </tr>
            <tr>
                <td class="footer">
                    <div style="margin-bottom: 15px;">
                        <a href="{{ config('app.frontend_url') }}" style="color: #94a3b8; text-decoration: none; margin: 0 10px;">Trang chủ</a> | 
                        <a href="{{ config('app.frontend_url') }}/lien-he" style="color: #94a3b8; text-decoration: none; margin: 0 10px;">Hỗ trợ</a> | 
                        <a href="{{ config('app.frontend_url') }}/chinh-sach" style="color: #94a3b8; text-decoration: none; margin: 0 10px;">Bảo mật</a>
                    </div>
                    <p style="margin: 5px 0;">© 2026 DACHAIN. All rights reserved.</p>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
