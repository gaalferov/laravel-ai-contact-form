<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { border-bottom: 2px solid #e5e7eb; padding-bottom: 16px; margin-bottom: 20px; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 12px; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        .badge-sales { background: #dbeafe; color: #1d4ed8; }
        .badge-support { background: #fef3c7; color: #92400e; }
        .badge-partnership { background: #d1fae5; color: #065f46; }
        .badge-spam { background: #fee2e2; color: #991b1b; }
        .badge-other { background: #f3f4f6; color: #374151; }
        .badge-high { background: #fee2e2; color: #991b1b; }
        .badge-normal { background: #f3f4f6; color: #374151; }
        .badge-low { background: #f0fdf4; color: #166534; }
        .meta { background: #f9fafb; border-radius: 8px; padding: 16px; margin-bottom: 20px; }
        .meta dt { font-weight: 600; font-size: 12px; text-transform: uppercase; color: #6b7280; margin-top: 8px; }
        .meta dt:first-child { margin-top: 0; }
        .meta dd { margin: 2px 0 0 0; }
        .message-body { background: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; white-space: pre-wrap; }
        .ai-note { font-size: 12px; color: #9ca3af; margin-top: 20px; border-top: 1px solid #e5e7eb; padding-top: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin: 0 0 8px 0;">New contact form submission</h2>
        <span class="badge badge-{{ $category }}">{{ $category }}</span>
        <span class="badge badge-{{ $urgency }}">{{ $urgency }} urgency</span>
    </div>

    <dl class="meta">
        <dt>From</dt>
        <dd>{{ $senderName }} &lt;{{ $senderEmail }}&gt;</dd>

        <dt>Subject</dt>
        <dd>{{ $messageSubject }}</dd>

        <dt>AI Classification</dt>
        <dd>{{ $reason }}</dd>
    </dl>

    <h3>Message</h3>
    <div class="message-body">{{ $messageBody }}</div>

    <p class="ai-note">
        This email was classified by AI and routed to your team automatically.
        Category: {{ $category }} | Urgency: {{ $urgency }}
    </p>
</body>
</html>
