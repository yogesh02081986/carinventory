<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bright Future School</title>
    <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>">
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #06b6d4;
            --text: #0f172a;
            --muted: #64748b;
            --surface: #ffffff;
            --bg: #f8fafc;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Inter", "Segoe UI", Roboto, sans-serif;
            color: var(--text);
            background: radial-gradient(circle at top right, #e0f2fe 0%, #f8fafc 40%, #f8fafc 100%);
        }

        .hero {
            padding: 80px 0 100px;
        }

        .hero-card {
            background: var(--surface);
            border-radius: 22px;
            padding: 48px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
        }

        .badge-pill {
            display: inline-block;
            background: #e0e7ff;
            color: var(--primary);
            padding: 8px 14px;
            border-radius: 999px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        h1 {
            font-size: 46px;
            line-height: 1.1;
            margin: 0 0 18px;
            font-weight: 800;
        }

        .lead {
            color: var(--muted);
            font-size: 18px;
            margin-bottom: 28px;
            max-width: 580px;
        }

        .btn-custom {
            border: 0;
            border-radius: 12px;
            padding: 12px 22px;
            font-weight: 700;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), #7c3aed);
            color: #fff;
        }

        .btn-secondary-custom {
            background: #e2e8f0;
            color: #1e293b;
        }

        .stats {
            margin-top: 32px;
            display: grid;
            grid-template-columns: repeat(3, minmax(90px, 1fr));
            gap: 16px;
        }

        .stat {
            background: #f1f5f9;
            border-radius: 14px;
            padding: 16px;
            text-align: center;
        }

        .stat strong {
            display: block;
            font-size: 24px;
            color: var(--primary);
        }

        .features {
            margin-top: 44px;
        }

        .feature-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
            height: 100%;
        }

        .feature-card h3 {
            font-size: 20px;
            margin-top: 0;
        }

        .feature-card p {
            margin-bottom: 0;
            color: var(--muted);
        }

        footer {
            text-align: center;
            color: var(--muted);
            padding: 24px 0 36px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero { padding-top: 44px; }
            .hero-card { padding: 28px; }
            h1 { font-size: 34px; }
            .lead { font-size: 16px; }
        }
    </style>
</head>
<body>
<section class="hero">
    <div class="container">
        <div class="hero-card">
            <span class="badge-pill">Admissions Open 2026</span>
            <h1>Bright Future School</h1>
            <p class="lead">A modern school website design for students and parents with clear communication, engaging activities, and future-ready learning.</p>
            <a href="#" class="btn btn-custom btn-primary-custom">Apply Now</a>
            <a href="#" class="btn btn-custom btn-secondary-custom">Explore Programs</a>

            <div class="stats">
                <div class="stat"><strong>98%</strong>Result Rate</div>
                <div class="stat"><strong>35+</strong>Clubs</div>
                <div class="stat"><strong>1200</strong>Students</div>
            </div>

            <div class="row features">
                <div class="col-sm-4">
                    <div class="feature-card">
                        <h3>Smart Classrooms</h3>
                        <p>Technology-enabled learning spaces that make classes interactive and exciting.</p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="feature-card">
                        <h3>Qualified Faculty</h3>
                        <p>Experienced teachers focused on personal attention and student success.</p>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="feature-card">
                        <h3>Sports & Arts</h3>
                        <p>Balanced development with strong sports training and creative arts programs.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<footer>
    © <?php echo date('Y'); ?> Bright Future School • Learning Today, Leading Tomorrow.
</footer>
</body>
</html>
