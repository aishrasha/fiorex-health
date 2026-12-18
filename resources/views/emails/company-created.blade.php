<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Zaajil</title>
</head>

<body style="margin:0;padding:0;background-color:#f4f6f8;font-family:Arial,Helvetica,sans-serif;">

    <!-- Outer Wrapper -->
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8;padding:30px 0;">
        <tr>
            <td align="center">

                <!-- Email Container -->
                <table width="600" cellpadding="0" cellspacing="0"
                       style="background-color:#ffffff;border-radius:6px;overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background-color:#0d6efd;padding:20px;text-align:center;">
                            <h1 style="color:#ffffff;margin:0;font-size:24px;">
                                Medigo
                            </h1>
                            <p style="color:#e9efff;margin:5px 0 0;font-size:14px;">
                                Logistics & Delivery Management
                            </p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px;color:#333333;font-size:15px;line-height:1.6;">

                            <p>Dear <strong>{{ $company->first_name }} {{ $company->last_name }}</strong>,</p>

                            <p>
                                Welcome to <strong>Medigo</strong>!  
                                Your company account has been successfully created on our platform.
                            </p>

                            <!-- Account Details -->
                            <table width="100%" cellpadding="8" cellspacing="0"
                                   style="background:#f8f9fb;border:1px solid #e1e5ea;margin:20px 0;">
                                <tr>
                                    <td width="35%" style="font-weight:bold;">Email</td>
                                    <td>{{ $company->email }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight:bold;">Temporary Password</td>
                                    <td>{{ $password }}</td>
                                </tr>
                            </table>

                            <p>
                                For security reasons, please verify your email address to activate your account.
                            </p>

                            <!-- Button -->
                            <p style="text-align:center;margin:30px 0;">
                                <a href="{{ url('/verify-account/'.$company->id) }}"
                                   style="background:#0d6efd;color:#ffffff;text-decoration:none;
                                          padding:12px 28px;border-radius:4px;
                                          display:inline-block;font-weight:bold;">
                                    Verify Account
                                </a>
                            </p>

                            <p>
                                After verification, you will be able to log in and start managing your
                                operations using our platform.
                            </p>

                            <p>
                                If you did not request this account or need assistance,
                                please contact our support team.
                            </p>

                            <p style="margin-top:30px;">
                                Regards,<br>
                                <strong>MediGO Logistics Team</strong><br>
                                <span style="color:#666;">support@medigologistics.com</span>
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f3f6;text-align:center;padding:15px;font-size:12px;color:#777;">
                            © {{ date('Y') }} MediGO Logistics. All rights reserved.
                        </td>
                    </tr>

                </table>
                <!-- End Email Container -->

            </td>
        </tr>
    </table>

</body>
</html>
