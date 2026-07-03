#!/usr/bin/env python3
"""
HakoStay Email Automation — called by EmailService.php via exec().
Usage: python send_email.py '<json_payload>'
"""
import sys
import os
import json
import smtplib
from datetime import datetime
from email.mime.text import MIMEText
from email.mime.multipart import MIMEMultipart
from dotenv import load_dotenv

# Load .env from project root (one level above this script)
_root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
load_dotenv(os.path.join(_root, '.env'))


def _env(key, default=''):
    """Read an env variable; treat 'null'/'none'/'' as the default."""
    val = os.getenv(key, default)
    if not val or val.lower() in ('null', 'none'):
        return default
    return val.strip('"').strip("'")


SMTP_HOST    = _env('MAIL_HOST',         'smtp.mailgun.org')
SMTP_PORT    = int(_env('MAIL_PORT',     '587'))
SMTP_USER    = _env('MAIL_USERNAME')
SMTP_PASS    = _env('MAIL_PASSWORD')
FROM_ADDRESS = _env('MAIL_FROM_ADDRESS', 'noreply@hako-village.com')
FROM_NAME    = _env('MAIL_FROM_NAME',    'Hako Village')

TEMPLATES_DIR = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'templates')

PAYMENT_METHOD_LABELS = {
    'online_banking': 'Online Banking (FPX)',
    'digital_wallet': 'Digital Wallet (TnG / GrabPay)',
    'credit_card':    'Credit / Debit Card',
}


def _format_date(value):
    """Convert YYYY-MM-DD or ISO 8601 → '10 July 2026'."""
    if not value:
        return ''
    s = str(value).split('T')[0].split(' ')[0]
    try:
        return datetime.strptime(s, '%Y-%m-%d').strftime('%d %B %Y')
    except ValueError:
        return s


def _format_currency(value):
    try:
        return f"RM {float(value):,.2f}"
    except (ValueError, TypeError):
        return str(value) if value else ''


def _format_datetime(value):
    if not value:
        return ''
    try:
        s = str(value).replace('T', ' ')[:19]
        dt = datetime.strptime(s, '%Y-%m-%d %H:%M:%S')
        return dt.strftime('%d %B %Y, %I:%M %p')
    except ValueError:
        return str(value)


def _render(template_name, variables):
    path = os.path.join(TEMPLATES_DIR, f'{template_name}.html')
    with open(path, 'r', encoding='utf-8') as f:
        html = f.read()
    for key, val in variables.items():
        html = html.replace(f'{{{{{key}}}}}', str(val) if val is not None else '')
    return html


def _send(to_address, to_name, subject, html_body):
    if not SMTP_USER or not SMTP_PASS:
        print(
            'ERROR: MAIL_USERNAME and MAIL_PASSWORD are not configured in .env. '
            'Add your Mailgun (or other SMTP) credentials to send real emails.',
            file=sys.stderr
        )
        sys.exit(1)

    msg = MIMEMultipart('alternative')
    msg['Subject'] = subject
    msg['From']    = f'{FROM_NAME} <{FROM_ADDRESS}>'
    msg['To']      = f'{to_name} <{to_address}>'
    msg.attach(MIMEText(html_body, 'html', 'utf-8'))

    with smtplib.SMTP(SMTP_HOST, SMTP_PORT, timeout=15) as smtp:
        smtp.ehlo()
        smtp.starttls()
        smtp.login(SMTP_USER, SMTP_PASS)
        smtp.sendmail(FROM_ADDRESS, to_address, msg.as_string())


def main():
    if len(sys.argv) < 2:
        print('Usage: send_email.py <json_payload>', file=sys.stderr)
        sys.exit(1)

    payload = json.loads(sys.argv[1])

    # Pre-compute human-readable variants so templates can use them directly
    payload['check_in_date_fmt']  = _format_date(payload.get('check_in_date'))
    payload['check_out_date_fmt'] = _format_date(payload.get('check_out_date'))
    payload['total_amount_fmt']   = _format_currency(payload.get('total_amount'))
    payload['amount_fmt']         = _format_currency(payload.get('amount'))
    payload['payment_date_fmt']   = _format_datetime(payload.get('payment_date'))
    payload['payment_method_fmt'] = PAYMENT_METHOD_LABELS.get(
        payload.get('payment_method', ''),
        str(payload.get('payment_method', '')).replace('_', ' ').title()
    )

    t = payload.get('type')

    if t == 'booking_confirmation':
        html = _render('booking_confirmation', payload)
        _send(
            payload['guest_email'],
            payload['guest_name'],
            f"Booking Confirmed — {payload['booking_ref']} | Hako Village",
            html,
        )

    elif t == 'receipt':
        html = _render('receipt', payload)
        _send(
            payload['guest_email'],
            payload['guest_name'],
            f"Payment Receipt — {payload['booking_ref']} | Hako Village",
            html,
        )

    elif t == 'welcome':
        html = _render('welcome', payload)
        _send(
            payload['guest_email'],
            payload['guest_name'],
            f"Welcome to Hako Village — Room {payload['room_number']}",
            html,
        )

    elif t == 'farewell':
        html = _render('farewell', payload)
        _send(
            payload['guest_email'],
            payload['guest_name'],
            "Thank You for Staying with Us | Hako Village",
            html,
        )

    else:
        print(f'Unknown email type: {t}', file=sys.stderr)
        sys.exit(1)


if __name__ == '__main__':
    main()
