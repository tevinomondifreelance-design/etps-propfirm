<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Certificate {{ $certificate->certificate_number }}</title>
        <style>
            :root {
                --ink: #0b1220;
                --slate: #111827;
                --muted: #6b7280;
                --brand: #22c55e;
                --line: #e5e7eb;
                --paper: #f8fafc;
                --card: #ffffff;
            }
            .theme-emerald {
                --brand: #22c55e;
                --paper: #f8fafc;
                --card: #ffffff;
            }
            .theme-slate {
                --brand: #38bdf8;
                --paper: #f1f5f9;
                --card: #ffffff;
            }
            .theme-ink {
                --brand: #0f172a;
                --paper: #f5f5f5;
                --card: #ffffff;
            }
            * { box-sizing: border-box; }
            body {
                font-family: "Manrope", "Inter", "Segoe UI", system-ui, sans-serif;
                background: var(--paper);
                color: var(--slate);
                margin: 0;
            }
            .page {
                max-width: 980px;
                margin: 32px auto 40px;
                background: var(--card);
                border: 1px solid #e2e8f0;
                border-radius: 18px;
                overflow: hidden;
                box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
            }
            .header {
                background: linear-gradient(135deg, #0b1220 0%, #0f172a 55%, #111827 100%);
                color: #f8fafc;
                padding: 28px 36px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 24px;
            }
            .brand {
                display: flex;
                align-items: center;
                gap: 14px;
            }
            .brand-title { font-size: 20px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; }
            .brand-sub { font-size: 11px; color: #cbd5f5; letter-spacing: 0.24em; text-transform: uppercase; }
            .pill {
                padding: 6px 12px;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                font-size: 11px;
                letter-spacing: 0.2em;
                text-transform: uppercase;
            }
            .content {
                padding: 42px 56px 48px;
                position: relative;
            }
            .watermark {
                position: absolute;
                inset: 40px 0 auto;
                text-align: center;
                font-size: 120px;
                font-weight: 700;
                letter-spacing: 0.18em;
                color: rgba(15, 23, 42, 0.03);
                pointer-events: none;
            }
            .headline { text-align: center; }
            .headline h1 { font-size: 34px; margin: 0; letter-spacing: 0.08em; color: var(--ink); }
            .headline p { font-size: 13px; color: var(--muted); margin: 8px 0 0; }
            .name {
                text-align: center;
                font-size: 32px;
                font-weight: 600;
                margin: 28px 0 8px;
            }
            .line { width: 260px; height: 2px; background: var(--brand); margin: 0 auto 18px; }
            .body { text-align: center; font-size: 15px; color: #334155; line-height: 1.7; max-width: 700px; margin: 0 auto; }
            .meta {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 24px;
                margin-top: 40px;
                font-size: 14px;
                color: #1f2937;
            }
            .meta .label { color: var(--muted); font-size: 11px; text-transform: uppercase; letter-spacing: 0.18em; }
            .sign {
                margin-top: 36px;
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 24px;
            }
            .sign .sig-line { width: 220px; border-bottom: 1px solid #0f172a; }
            .sign .sig-name { font-weight: 600; margin-top: 6px; }
            .seal {
                width: 92px;
                height: 92px;
                border-radius: 999px;
                border: 2px solid rgba(15, 23, 42, 0.15);
                display: grid;
                place-items: center;
                font-weight: 700;
                font-size: 10px;
                letter-spacing: 0.25em;
                text-transform: uppercase;
                color: #0f172a;
                background: #f8fafc;
            }
            .qr {
                width: 96px;
                height: 96px;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                display: grid;
                place-items: center;
                font-size: 10px;
                color: #94a3b8;
                background: #f8fafc;
            }
            .sign-block {
                display: flex;
                flex-direction: column;
                gap: 6px;
            }
            .print { text-align: center; margin: 24px 0; }
            .btn { display: inline-block; padding: 10px 18px; background: #0f172a; color: #fff; text-decoration: none; border-radius: 10px; font-size: 14px; }
            @media print {
                body { background: #fff; }
                .page { box-shadow: none; margin: 0; border: none; border-radius: 0; }
                .print { display: none; }
            }
        </style>
    </head>
    <body>
        <div class="print">
            <button class="btn" onclick="window.print()">Download / Print PDF</button>
        </div>

        @php
            $theme = request()->get('theme', 'emerald');
            $themeClass = in_array($theme, ['emerald', 'slate', 'ink'], true) ? 'theme-' . $theme : 'theme-emerald';
            $qrUrl = route('certificates.show', $certificate);
            $qrApi = 'https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=' . urlencode($qrUrl);
        @endphp
        <div class="page {{ $themeClass }}">
            <div class="header">
                <div class="brand">
                    <x-brand-icon class="h-11 w-11" />
                    <div>
                        <div class="brand-title">ETPS Capital</div>
                        <div class="brand-sub">Elite Trading Performance Systems</div>
                    </div>
                </div>
                <div class="pill">Performance Verified</div>
            </div>

            <div class="content">
                <div class="watermark">ETPS</div>

                <div class="headline">
                    <h1>Certificate of Performance</h1>
                    <p>Issued by ETPS Capital</p>
                </div>

                <div class="name">{{ $certificate->user->name }}</div>
                <div class="line"></div>

                <div class="body">
                    This certifies that the above trader successfully completed the
                    <strong>{{ strtoupper(str_replace('_', ' ', $certificate->challenge?->phase ?? 'challenge')) }}</strong>
                    evaluation under ETPS rules and demonstrated disciplined risk behavior.
                </div>

                <div class="meta">
                    <div>
                        <div class="label">Certificate ID</div>
                        <div>{{ $certificate->certificate_number }}</div>
                    </div>
                    <div>
                        <div class="label">Issued Date</div>
                        <div>{{ $certificate->issued_at?->format('F j, Y') }}</div>
                    </div>
                </div>

                <div class="sign">
                    <div class="sign-block">
                        <div class="sig-line"></div>
                        <div class="sig-name">{{ $certificate->signed_by_name ?? 'ETPS Capital' }}</div>
                        <div class="label">{{ $certificate->signed_by_title ?? 'Certification Authority' }}</div>
                    </div>
                    <div class="seal">Certified</div>
                    <div class="sign-block" style="align-items: flex-end;">
                        <img class="qr" src="{{ $qrApi }}" alt="Certificate QR" />
                        <div class="label">Verify</div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
