import sys
import smtplib
from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText

def send_activation_email(to_email, activation_link,username, message):
    from_email = "minhaj@fitorealestate.com"  # Your email address
    password = "U;a=)A[0Qc10"  # Your email password

    # Create the email
    msg = MIMEMultipart()
    msg['From'] = from_email
    msg['To'] = to_email.strip()  # Ensure no extra spaces or quotes
    msg['Subject'] = "Activate Your Account"

    # Email body
    body = f"""
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Activate Your Account</title>
    </head>
    <body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">
        <div style="max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 5px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
            <div style="padding: 20px; text-align: center; background-color: #4CAF50; color: white; border-top-left-radius: 5px; border-top-right-radius: 5px;">
                <h1 style="margin: 0; font-size: 24px;">Welcome to Our Service!</h1>
            </div>
        <div style="text-align:center;background: aliceblue;padding-bottom: 5px;">
            <img src="https://crm.testcrm.co.in/images/visionfxtradelogo.png" alt="Company Logo"  style="width:100%;max-width:300px;margin-top: 20px;">
        </div>
            <div style="padding: 0px 20px;">
                <pstyle="font-size: 16px;color: #333333;line-height: 1.5;">Hello <span style="font-weight: bold;color: #4caf50;">{username}</span>,</p>
                <p style="font-size: 16px; color: #333333; line-height: 1.5;">Thank you for registering! Please click the button below to activate your account:</p>
                <a href="{activation_link}" 
                style="display: inline-block; background-color: #4CAF50; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; margin-top: 10px; font-weight: bold;">Activate My Account</a>
                <p style="font-size: 14px; color: #666666; line-height: 1.5; margin-top: 20px;">If you did not register, please ignore this email.</p>
            </div>
            <div style="padding: 20px; background-color: #f4f4f4; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;">
                <p style="font-size: 12px; color: #999999; text-align: center;">&copy; <?= date("Y") ?> Street FX. All rights reserved.</p>
            </div>
        </div>
    </body>
    </html>
    """
    # body = activation_link
    msg.attach(MIMEText(message, 'html'))

    # Send the email
    try:
        with smtplib.SMTP('fitorealestate.com', 587) as server:  # Change to your SMTP server
            server.starttls()
            server.login(from_email, password)
            server.send_message(msg)
            print("Email sent successfully.")
    except Exception as e:
        print(f"Failed to send email: {e}")

# Example usage
if __name__ == "__main__":
    to_email = sys.argv[1]  # Email address
    activation_link = sys.argv[2]  # Activation link
    username = sys.argv[3]  # Activation link
    message = sys.argv[4]  # Activation link
    send_activation_email(to_email, activation_link, username, message)
