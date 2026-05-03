<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activate Your Account</title>
    <style>
    body{
        font-family: Cambria;
    }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
    <div style="max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 5px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
        <div style="padding: 20px; text-align: center; background-color: #4CAF50; color: white; border-top-left-radius: 5px; border-top-right-radius: 5px;">
            <h1 style="margin: 0; font-size: 24px;">Welcome to Our Service!</h1>
        </div>
        <div style="text-align:center;background: aliceblue;padding-bottom: 5px;">
            <img src="https://crm.testcrm.co.in/images/visionfxtradelogo.png" alt="Company Logo" style="width:100%;max-width:300px;margin-top: 20px;">
        </div>
        <div style="padding: 20px;">
            <p style="font-size: 16px;color: #333333;line-height: 1.5;">Dear <span style="font-weight: bold;color: #4caf50;"><?= $username ?></span>,</p>
            <p style="font-size: 16px; color: #333333; line-height: 1.5;">Congratulations on your successful registration.</p>
            <p style="font-size: 16px; color: #333333; line-height: 1.5;">Click <a href="<?php echo base_url('login') ?>">Here</a> and use the following username and password to login your account.</p>
            <a href="<?= $activation_link ?>" 
            style="display: inline-block; background-color: #4CAF50; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; margin-top: 10px; font-weight: bold;">Activate Your Account</a>

            <table class="table table-bordered table-striped" style="text-align: left;font-size: 16px;margin-top: 10px;">
                <tr>
                    <th style="padding: 4px 7px;min-width: 93px;border: 1px solid #d2d2d2;">Name</th>
                    <td style="padding: 4px 7px;min-width: 93px;border: 1px solid #d2d2d2;"><?= $username ?></td>
                </tr>
                <tr>
                    <th style="padding: 4px 7px;min-width: 93px;border: 1px solid #d2d2d2;">Username</th>
                    <td style="padding: 4px 7px;min-width: 93px;border: 1px solid #d2d2d2;"><?= $email ?></td>
                </tr>
                <tr>
                    <th style="padding: 4px 7px;min-width: 93px;border: 1px solid #d2d2d2;">Password</th>
                    <td style="padding: 4px 7px;min-width: 93px;border: 1px solid #d2d2d2;"><?= $password ?></td>
                </tr>
            </table>
            <p style="font-size: 16px; color: #333333; line-height: 1.5;">Thank you for choosing us.</p>
            <p style="font-size: 16px; color: #333333; line-height: 1.5;">Kindly Regards,<br><b>StreetFX</b></p>
        </div>
        <div style="padding: 20px; background-color: #f4f4f4; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;">
        <p style="font-size: 12px; color: #999999; text-align: center;"> If you did not register, please ignore this email.</p>
            <p style="font-size: 12px; color: #999999; text-align: center;">&copy; <?= date('Y') ?> Street FX. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
