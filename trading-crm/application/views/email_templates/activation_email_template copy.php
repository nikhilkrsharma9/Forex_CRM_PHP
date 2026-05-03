<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Activation Email</title>
    <style>
        /* Basic reset for all email clients */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-container img {
            max-width: 150px;
        }

        h1 {
            color: #333333;
            font-size: 24px;
            text-align: center;
        }

        p {
            color: #666666;
            font-size: 16px;
            line-height: 1.6;
        }

        /* Enhanced Button Styling */
        .activation-button {
            display: inline-block;
            width: 220px;
            margin: 20px auto;
            padding: 12px 0;
            text-align: center;
            background-color: #28a745;
            background-image: linear-gradient(45deg, #28a745, #218838);
            color: #ffffff;
            text-decoration: none;
            font-size: 18px;
            border-radius: 30px;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .activation-button:hover {
            background-image: linear-gradient(45deg, #218838, #1e7e34);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(33, 136, 56, 0.4);
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #999999;
            font-size: 14px;
        }

        @media screen and (max-width: 600px) {
            .email-container {
                width: 100%;
                padding: 15px;
            }
            .activation-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="email-container">
        <!-- Logo Section -->
        <div class="logo-container">
            <img src="https://crm.testcrm.co.in/images/visionfxtradelogo.png" alt="Company Logo" style="width: 100%;">
        </div>

        <!-- Email Heading -->
        <h1>Activate Your Account</h1>

        <!-- Email Message -->
        <p>Hello Minhaj,</p>
        <p>Thank you for registering with Street FX. To complete your registration, please activate your
            account by clicking the button below:</p>

        <!-- Enhanced Activation Button -->
        <a href="#" class="activation-button">Activate My Account</a>

        <p>If the button above doesn't work, copy and paste the following link into your browser:</p>
        <p><a href="#">#</a></p>

        <!-- Footer Section -->
        <div class="footer">
            <p>If you didn’t sign up for this account, you can ignore this email.</p>
            <p>Thanks, <br> The Street FX Team</p>
        </div>
    </div>

</body>

</html>
