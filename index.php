<?php
date_default_timezone_set('Asia/Colombo');
if (date('Y-m-d') < '2026-11-01') {
    http_response_code(200);
    //header("Location:registration.php");
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Coming Soon</title><style>html,body{height:100%;margin:0}body{display:flex;justify-content:center;align-items:center;overflow:hidden;background:#000}body::before{content:"";position:fixed;inset:-40px;background:url("images/img.png") center/cover no-repeat;filter:blur(40px) brightness(.8)}img{position:relative;max-width:75%;max-height:75%;object-fit:contain;border-radius: 25px}</style></head><body><img src="images/img.png" alt="Coming soon"></body></html>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#211C16">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="Malindu Prabodhitha">
    <title>Graduation Attendance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=IBM+Plex+Mono:wght@500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/ico" href="favicon.ico"/>

    <style>
    html, body { height: 100%; margin: 0; }
    .split-page {
    display: flex;
    min-height: 100vh;
    }
    .split-image {
    flex: 1 1 50%;
    background: url("images/backgrounds.jpg") center center / cover no-repeat;
    position: relative;
    }
    .split-image::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.45) 100%);
    }
    .split-image .split-caption {
    position: absolute;
    left: 40px;
    bottom: 40px;
    right: 40px;
    color: #fff;
    z-index: 1;
    }
    .split-image .split-caption h4 { font-weight: 600; margin-bottom: 4px; }
    .split-image .split-caption p { font-size: 13px!important; opacity: 0.85; margin: 0; }

    .split-form {
    flex: 1 1 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff;
    padding: 2rem;
    }
    .split-form-inner {
    width: 100%;
    max-width: 440px;
    }
    .split-form-inner img.logo { width: 80px; margin-bottom: 1rem; }
    .split-form-inner h5 { font-weight: 600; margin-bottom: 2px; }
    .split-form-inner p.subtitle { color: var(--text-muted, #8a9291); font-size: 13px; margin-bottom: 1.75rem; }

    #detail-seat-image:hover{
        cursor: pointer;
    }

    @media (max-width: 767.98px) {
    .split-image { display: none; }
    .split-form { padding: 1.5rem; }
    }
    </style>
</head>

<body>
<div class="split-page">
    <div class="split-image">
        <div class="split-caption">
            <h4>Metropolitan College</h4>
            <p>Graduation Management System</p>
        </div>
    </div>

    <div class="split-form">
        <div class="split-form-inner">
            <header class="header">
                <div class="seal seal--header" aria-hidden="true"><a href="">
                        <img src="images/logo.png" alt="Metropolitan College Seal" class="seal__img" style="width: 100%"></a>
                </div>
                <p class="header__eyebrow">Graduation &middot; Attendance</p>
                <h1 class="header__title">Graduation Ceremony 2026</h1>
                <p class="header__subtitle">Please confirm your attendance by entering your Metropolitan student registration number below.</p>
            </header>
            <main class="panel">
                <div class="panel__inner">

                    <form id="search-form" class="search-form" autocomplete="off">
                        <label for="reg-number" class="field-label">Student Registration Number</label>
                        <input
                                type="text"
                                id="reg-number"
                                name="registration_number"
                                class="field-input"
                                placeholder="Example : 2610454"
                                autocapitalize="characters"
                                autocomplete="off"
                                required
                        >
                        <button type="submit" id="search-btn" class="btn btn--primary">Find My Record</button>
                    </form>

                    <div id="message" class="message" hidden aria-live="polite"></div>

                    <div id="student-details" class="record" hidden>
                        <div class="record__row">
                            <span class="record__label">Seat Number / Graduation Number</span>
                            <span class="record__value" id="detail-seat"></span>
                        </div>
                        <div class="record__row">
                            <span class="record__label">Reg. Number</span>
                            <span class="record__value" id="detail-reg"></span>
                        </div>
                        <div class="record__row">
                            <span class="record__label">Name</span>
                            <span class="record__value" id="detail-name"></span>
                        </div>
                        <div class="record__row">
                            <span class="record__label">Program</span>
                            <span class="record__value" id="detail-course"></span>
                        </div>
                        <div class="record__row">
                            <span class="record__label">Contact</span>
                            <span class="record__value" id="detail-contact"></span>
                        </div>
                        <div class="record__row">
                            <span class="record__label">Email</span>
                            <span class="record__value" id="detail-faculty"></span>
                        </div>
                        <div class="record__row">
                            <span class="record__label">Registered Date</span>
                            <span class="record__value" id="detail-batch"></span>
                        </div>

                        <img src="" id="detail-seat-image" alt="Seat Image" style="max-width: 100%; margin-top: 10px; display: none;">

                        <p style="text-align: center;color: #6b7280;font-size: 12px;font-weight: bold">Click On Image to enlarge</p>

                        <button type="button" id="confirm-btn" class="btn btn--confirm" disabled>Confirm Attendance</button>
                    </div>

                    <div id="success-state" class="success" hidden aria-live="polite">
                        <div class="seal seal--stamp" aria-hidden="true">
                            <img src="images/Success.gif" alt="Metropolitan College Seal" class="seal__img"
                                 style="margin: 0 auto; display: block" width="100"
                                 height="100">
                        </div>
                        <h2 class="success__title">Attendance Recorded</h2>
                        <p class="success__name" id="success-name"></p>
                        <p class="success__time" id="success-time"></p>
                        <button type="button" id="reset-btn" class="btn btn--ghost">Look Up Another Record</button>
                    </div>

                </div>
            </main>
        </div>
    </div>
</div>

<script src="assets/js/student.js"></script>
</body>
</html>
