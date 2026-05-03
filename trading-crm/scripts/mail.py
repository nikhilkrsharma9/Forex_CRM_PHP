import sys
import smtplib
import base64
from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText

def send_activation_email(to_email, encode_email_body):
    from_email = "minhaj@fitorealestate.com"  # Your email address
    password = "U;a=)A[0Qc10"  # Your email password

    # Create the email
    msg = MIMEMultipart()
    msg['From'] = from_email
    msg['To'] = to_email.strip()  # Ensure no extra spaces or quotes
    msg['Subject'] = "Activate Your Account"
    email_body = base64.b64decode(encode_email_body).decode('utf-8')

    # Attach the email body
    msg.attach(MIMEText(email_body, 'html'))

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
    if len(sys.argv) != 3:
        print("Usage: python send_email.py <to_email> <email_body>")
        sys.exit(1)

    to_email = sys.argv[1]
    encode_email_body = sys.argv[2]  # The HTML body passed from CodeIgniter
    send_activation_email(to_email, encode_email_body)
