<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Project Inquiry</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
      background-color: #f4f4f7;
      color: #1e1e1e;
    }
    .wrapper {
      width: 100%;
      background-color: #f4f4f7;
      padding: 36px 16px;
    }
    .card {
      max-width: 600px;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
    }
    .header {
      background: linear-gradient(135deg, #0f1b36 0%, #1d2f52 100%);
      padding: 32px 28px;
      text-align: center;
      color: #ffffff;
    }
    .header h1 {
      margin: 0;
      font-size: 24px;
      font-weight: 800;
      letter-spacing: -0.02em;
    }
    .header p {
      margin: 6px 0 0;
      font-size: 14px;
      opacity: 0.9;
    }
    .content {
      padding: 32px 28px;
    }
    .field-group {
      margin-bottom: 20px;
    }
    .field-label {
      font-size: 12px;
      text-transform: uppercase;
      font-weight: 700;
      color: #C2410C;
      letter-spacing: 0.05em;
      margin-bottom: 4px;
    }
    .field-value {
      font-size: 16px;
      color: #1e1e1e;
      line-height: 1.5;
    }
    .message-box {
      background: #f9f9fc;
      border-left: 4px solid #C2410C;
      padding: 16px;
      border-radius: 6px;
      font-size: 15px;
      line-height: 1.6;
      color: #2b2b2b;
      white-space: pre-wrap;
    }
    .btn {
      display: inline-block;
      background: #C2410C;
      color: #ffffff !important;
      padding: 12px 24px;
      border-radius: 100px;
      text-decoration: none;
      font-weight: 700;
      font-size: 14px;
      margin-top: 10px;
    }
    .footer {
      background: #fafafc;
      padding: 20px 28px;
      text-align: center;
      font-size: 12px;
      color: #888888;
      border-top: 1px solid #eeeeee;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="card">
      <div class="header">
        <h1>Rank Metric Media</h1>
        <p>New Website Contact Form Submission</p>
      </div>
      <div class="content">
        <div class="field-group">
          <div class="field-label">Full Name</div>
          <div class="field-value"><strong>{{ $contact->name }}</strong></div>
        </div>

        <div class="field-group">
          <div class="field-label">Email Address</div>
          <div class="field-value">
            <a href="mailto:{{ $contact->email }}" style="color: #C2410C; text-decoration: none; font-weight: 600;">
              {{ $contact->email }}
            </a>
          </div>
        </div>

        @if(filled($contact->phone))
          <div class="field-group">
            <div class="field-label">Phone / WhatsApp</div>
            <div class="field-value">
              <a href="tel:{{ $contact->phone }}" style="color: #1e1e1e; text-decoration: none;">
                {{ $contact->phone }}
              </a>
            </div>
          </div>
        @endif

        @if(filled($contact->company))
          <div class="field-group">
            <div class="field-label">Company / Brand</div>
            <div class="field-value">{{ $contact->company }}</div>
          </div>
        @endif

        @if(filled($contact->service))
          <div class="field-group">
            <div class="field-label">Service of Interest</div>
            <div class="field-value">{{ $contact->service }}</div>
          </div>
        @endif

        @if(filled($contact->budget))
          <div class="field-group">
            <div class="field-label">Estimated Budget</div>
            <div class="field-value">{{ $contact->budget }}</div>
          </div>
        @endif

        @if(filled($contact->message))
          <div class="field-group">
            <div class="field-label">Project Details & Requirements</div>
            <div class="message-box">{{ $contact->message }}</div>
          </div>
        @endif

        <div style="text-align: center; margin-top: 30px;">
          <a href="{{ $contact->id ? route('admin.contacts.show', $contact->id) : route('admin.contacts.index') }}" class="btn">
            View & Manage Lead in Admin Panel &rarr;
          </a>
        </div>
      </div>
      <div class="footer">
        Received on {{ $contact->created_at->format('M j, Y \a\t g:i A') }} &bull; Source: {{ $contact->source ?? 'Direct Website' }} &bull; IP: {{ $contact->ip_address }}
      </div>
    </div>
  </div>
</body>
</html>
