<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject ?? __('Appointment Notification') }}</title>
    <style>
        /* Email-safe CSS */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', 'Helvetica', sans-serif;
            background-color: #f3f4f6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .email-wrapper {
            width: 100%;
            background-color: #f3f4f6;
            padding: 40px 0;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #ec4899 100%);
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            width: 60px;
            height: 60px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .email-header h1 {
            color: #ffffff;
            font-size: 28px;
            font-weight: bold;
            margin: 0;
            padding: 0;
        }
        .email-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            margin: 10px 0 0;
            padding: 0;
        }
        .email-body {
            padding: 40px 30px;
        }
        .greeting {
            color: #1f2937;
            font-size: 20px;
            font-weight: bold;
            margin: 0 0 20px;
        }
        .message {
            color: #4b5563;
            font-size: 16px;
            line-height: 1.6;
            margin: 0 0 30px;
        }
        .details-card {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
            border-radius: 12px;
            padding: 25px;
            margin: 30px 0;
            border: 2px solid #e5e7eb;
        }
        .details-title {
            color: #1f2937;
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e5e7eb;
        }
        .detail-row {
            margin: 15px 0;
            padding: 15px;
            background-color: #ffffff;
            border-radius: 8px;
            border-left: 4px solid #6366f1;
        }
        .detail-label {
            color: #6b7280;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 5px;
        }
        .detail-value {
            color: #1f2937;
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-confirmed {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-cancelled {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .button {
            display: inline-block;
            padding: 16px 32px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
        }
        .button:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        }
        .info-box {
            background-color: #dbeafe;
            border-left: 4px solid #3b82f6;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .info-box p {
            color: #1e40af;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }
        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #e5e7eb, transparent);
            margin: 30px 0;
        }
        .email-footer {
            background-color: #f9fafb;
            padding: 30px;
            text-align: center;
            border-top: 2px solid #e5e7eb;
        }
        .email-footer p {
            color: #6b7280;
            font-size: 14px;
            margin: 5px 0;
        }
        .email-footer a {
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
        }
        .social-links {
            margin: 20px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #6b7280;
            text-decoration: none;
        }
        @media only screen and (max-width: 600px) {
            .email-wrapper {
                padding: 20px 0;
            }
            .email-header {
                padding: 30px 20px;
            }
            .email-body {
                padding: 30px 20px;
            }
            .email-footer {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr>
                <td align="center">
                    <div class="email-container">
                        <!-- Header -->
                        <div class="email-header">
                            <div class="logo">
                                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                    <path d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879M12 12L9.121 9.121m0 5.758a3 3 0 10-4.243 4.243 3 3 0 004.243-4.243zm0-5.758a3 3 0 10-4.243-4.243 3 3 0 004.243 4.243z"/>
                                </svg>
                            </div>
                            <h1>{{ config('app.name', 'BarberShop Pro') }}</h1>
                            <p>{{ __('Professional Barber Services') }}</p>
                        </div>

                        <!-- Body -->
                        <div class="email-body">
                            @if($type === 'confirmation')
                                <!-- Confirmation Email -->
                                <p class="greeting">{{ __('Hello, :name!', ['name' => $appointment->client_name]) }}</p>

                                <p class="message">
                                    {{ __('Great news! Your appointment has been successfully confirmed.') }}<br>
                                    {{ __('We\'re excited to serve you and look forward to seeing you soon!') }}
                                </p>

                            @elseif($type === 'reminder')
                                <!-- Reminder Email -->
                                <p class="greeting">{{ __('Hello, :name!', ['name' => $appointment->client_name]) }}</p>

                                <p class="message">
                                    {{ __('This is a friendly reminder about your upcoming appointment.') }}<br>
                                    {{ __('We\'re looking forward to seeing you soon!') }}
                                </p>

                            @elseif($type === 'cancellation')
                                <!-- Cancellation Email -->
                                <p class="greeting">{{ __('Hello, :name!', ['name' => $appointment->client_name]) }}</p>

                                <p class="message">
                                    {{ __('We\'re sorry to inform you that your appointment has been cancelled.') }}<br>
                                    {{ __('If you have any questions or would like to reschedule, please don\'t hesitate to contact us.') }}
                                </p>
                            @endif

                            <!-- Appointment Details -->
                            <div class="details-card">
                                <h2 class="details-title">
                                    <svg width="20" height="20" style="vertical-align: middle; margin-right: 8px;" viewBox="0 0 24 24" fill="none" stroke="#1f2937" stroke-width="2">
                                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    {{ __('Appointment Details') }}
                                </h2>

                                <!-- Reference Number -->
                                <div class="detail-row">
                                    <p class="detail-label">{{ __('Reference Number') }}</p>
                                    <p class="detail-value">#{{ str_pad($appointment->id, 6, '0', STR_PAD_LEFT) }}</p>
                                </div>

                                <!-- Date -->
                                <div class="detail-row">
                                    <p class="detail-label">{{ __('Date') }}</p>
                                    <p class="detail-value">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('l, F j, Y') }}</p>
                                </div>

                                <!-- Time -->
                                <div class="detail-row">
                                    <p class="detail-label">{{ __('Time') }}</p>
                                    <p class="detail-value">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }} ({{ __('45 minutes') }})</p>
                                </div>

                                <!-- Barber -->
                                <div class="detail-row">
                                    <p class="detail-label">{{ __('Your Barber') }}</p>
                                    <p class="detail-value">{{ $appointment->slot->availability->barber->name }}</p>
                                </div>

                                <!-- Status -->
                                <div class="detail-row">
                                    <p class="detail-label">{{ __('Status') }}</p>
                                    <p>
                                        <span class="status-badge status-{{ $appointment->status }}">
                                            {{ __(ucfirst($appointment->status)) }}
                                        </span>
                                    </p>
                                </div>

                                <!-- Client Info -->
                                @if($type !== 'cancellation')
                                    <div class="detail-row">
                                        <p class="detail-label">{{ __('Contact Information') }}</p>
                                        <p class="detail-value">
                                            {{ $appointment->client_email }}<br>
                                            {{ $appointment->client_phone }}
                                        </p>
                                    </div>
                                @endif

                                <!-- Notes -->
                                @if($appointment->notes)
                                    <div class="detail-row">
                                        <p class="detail-label">{{ __('Your Notes') }}</p>
                                        <p class="detail-value" style="font-style: italic;">"{{ $appointment->notes }}"</p>
                                    </div>
                                @endif
                            </div>

                            @if($type !== 'cancellation')
                                <!-- Important Information -->
                                <div class="info-box">
                                    <p>
                                        <strong>{{ __('Important:') }}</strong><br>
                                        • {{ __('Please arrive 5 minutes before your appointment time') }}<br>
                                        • {{ __('If you need to cancel or reschedule, please contact us at least 24 hours in advance') }}<br>
                                        • {{ __('Bring a valid ID for verification') }}
                                    </p>
                                </div>

                                <!-- Add to Calendar Button -->
                                <div style="text-align: center;">
                                    <a href="{{ route('appointments.calendar', $appointment) }}" class="button">
                                        {{ __('Add to Calendar') }}
                                    </a>
                                </div>
                            @endif

                            <div class="divider"></div>

                            <!-- Closing Message -->
                            <p class="message" style="text-align: center;">
                                @if($type === 'confirmation')
                                    {{ __('Thank you for choosing us! If you have any questions, feel free to reply to this email.') }}
                                @elseif($type === 'reminder')
                                    {{ __('See you soon! If you have any questions, feel free to reply to this email.') }}
                                @else
                                    {{ __('We hope to serve you again in the future. If you have any questions, feel free to reply to this email.') }}
                                @endif
                            </p>
                        </div>

                        <!-- Footer -->
                        <div class="email-footer">
                            <p style="font-weight: bold; font-size: 16px; color: #1f2937;">{{ config('app.name', 'BarberShop Pro') }}</p>
                            <p>{{ __('Professional Barber Services') }}</p>

                            <div class="divider" style="margin: 20px 0;"></div>

                            <p>
                                {{ __('Need help?') }}
                                <a href="mailto:{{ config('mail.from.address') }}">{{ __('Contact Us') }}</a>
                            </p>

                            <p style="font-size: 12px; color: #9ca3af; margin-top: 20px;">
                                {{ __('This email was sent to') }} {{ $appointment->client_email }}<br>
                                {{ __('You\'re receiving this because you booked an appointment with us.') }}
                            </p>

                            <p style="font-size: 12px; color: #9ca3af; margin-top: 10px;">
                                &copy; {{ date('Y') }} {{ config('app.name', 'BarberShop Pro') }}. {{ __('All rights reserved.') }}
                            </p>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
