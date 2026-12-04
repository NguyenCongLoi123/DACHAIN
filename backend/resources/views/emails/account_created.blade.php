<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo tài khoản mới - DACHAIN</title>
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
        .info-table { width: 100%; margin: 25px 0; border-collapse: collapse; background-color: #f8fafc; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0; }
        .info-table td { padding: 12px 20px; border-bottom: 1px solid #e2e8f0; }
        .info-table td:first-child { font-weight: bold; color: #475569; width: 35%; }
        .info-table td:last-child { color: #1e293b; font-family: monospace; }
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
                    <div>
                        <h2 style="color: #1e293b; font-size: 22px; margin-bottom: 20px; text-align: center;">Tài khoản {{ $roleName }} đã được tạo thành công!</h2>
                        <p style="font-size: 16px; color: #64748b;">Xin chào <strong>{{ $name }}</strong>,</p>
                        <p style="font-size: 16px; color: #64748b;">Quản trị viên hệ thống <strong>DACHAIN</strong> đã tạo thành công tài khoản truy cập dành cho bạn. Dưới đây là thông tin đăng nhập chi tiết:</p>
                        
                        <table class="info-table">
                            <tr>
                                <td>Loại tài khoản</td>
                                <td>{{ $roleName }}</td>
                            </tr>
                            <tr>
                                <td>Email đăng nhập</td>
                                <td>{{ $email }}</td>
                            </tr>
                            <tr>
                                <td>Mật khẩu mặc định</td>
                                <td>{{ $password }}</td>
                            </tr>
                        </table>

                        <p style="font-size: 16px; color: #64748b; text-align: center;">Vui lòng truy cập cổng thông tin hệ thống để đăng nhập và đổi lại mật khẩu để tăng tính bảo mật:</p>
                        <div style="text-align: center; margin: 30px 0;">
                            <a href="{{ config('app.frontend_url') }}/login" class="btn-gradient">Đăng Nhập Ngay</a>
                        </div>
                        <p style="font-size: 14px; color: #94a3b8; margin-bottom: 30px; text-align: center;">Nếu bạn gặp khó khăn trong việc đăng nhập, vui lòng liên hệ bộ phận hỗ trợ kỹ thuật.</p>
                        <div style="margin-top: 50px; padding-top: 25px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="font-size: 13px; color: #94a3b8;">Hệ thống gửi thư tự động từ DACHAIN. Vui lòng không trả lời thư này.</p>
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
