<!-- resources/views/home.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calago Dental Clinic | A Better Way to Smile Brighter</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/tooth.ico') }}">
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Nunito:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --teal-900: #0a1a2e;
            --teal-700: #0f766e;
            --teal-500: #14b8a6;
            --teal-100: #d3f3ec;
            --blue-500: #3b82f6;
            --accent-blue: #2993c4;
            --coral: #ff8f7d;
            --danger: #dc2626;
            --status-amber: #d9a83c;
            --rating-gold: #f59e0b;
            --ink: #0b1220;
            --gray-600: #5b6472;
            --gray-300: #e2e8f0;
            --bg-tint-a: #eaf6f7;
            --bg-tint-b: #eef4ff;
            --white: #ffffff;
            --tooth-outline: #cdeee9;
            --tooth-blush: #ffb3a7;
            --tooth-ink: #173a3f;
            --sparkle-gold: #ffd166;
            --radius-lg: 20px;
            --radius-pill: 999px;
            --shadow-modal: 0 24px 60px -18px rgba(10, 60, 70, 0.35);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--ink);
            background: linear-gradient(160deg, var(--bg-tint-a) 0%, var(--bg-tint-b) 55%, #f7fbfc 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        .logo-text,
        .section-title,
        .stat-num,
        .btn-primary,
        .btn-secondary,
        .btn-book,
        .eyebrow {
            font-family: 'Baloo 2', sans-serif;
        }

        img {
            max-width: 100%;
        }

        /* ---------- Header ---------- */
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 48px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.06);
            position: sticky;
            top: 0;
            z-index: 50;
            transition: padding .25s ease, box-shadow .25s ease;
        }

        header.scrolled {
            padding: 12px 48px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .logo-mark-wrap {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, rgba(20, 184, 166, 0.12), rgba(15, 118, 110, 0.12));
            border: 1px solid rgba(15, 118, 110, 0.25);
            box-shadow: 0 4px 12px rgba(20, 184, 166, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            padding: 5px;
        }

        .logo-mark-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .logo-text {
            font-weight: 700;
            font-size: 17px;
            color: var(--teal-700);
            letter-spacing: -0.01em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 26px;
        }

        nav a {
            text-decoration: none;
            color: var(--ink);
            font-size: 14px;
            font-weight: 500;
            opacity: 0.8;
            transition: opacity .2s;
            white-space: nowrap;
        }

        nav a:hover {
            opacity: 1;
        }

        nav a.active {
            color: var(--teal-700);
            opacity: 1;
            font-weight: 600;
        }

        .btn-book {
            background: linear-gradient(135deg, var(--teal-500), var(--teal-700));
            color: var(--white);
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius-pill);
            font-weight: 600;
            font-size: 14.5px;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.28);
            transition: transform .15s ease, box-shadow .15s ease;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .btn-book:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.35);
        }

        /* ---------- Hero ---------- */
        .hero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 64px;
            max-width: 1280px;
            margin: 0 auto;
            padding: 100px 48px 80px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--teal-700);
            background: rgba(20, 184, 166, 0.1);
            padding: 8px 14px;
            border-radius: 14px;
            margin-bottom: 22px;
            letter-spacing: .02em;
            max-width: 100%;
        }

        .eyebrow .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--teal-500);
            animation: pulse 2s infinite;
            flex-shrink: 0;
        }

        .eyebrow.is-closed {
            color: var(--teal-700);
            background: rgba(20, 184, 166, 0.1);
        }

        .eyebrow.is-closed .dot {
            background: var(--status-amber);
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .35;
            }
        }

        h1 {
            font-size: clamp(30px, 4.6vw, 52px);
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--ink);
        }

        h1 .gradient {
            display: block;
            background: linear-gradient(100deg, var(--teal-500), var(--blue-500));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-sub {
            margin-top: 22px;
            font-size: 17px;
            line-height: 1.6;
            color: var(--gray-600);
            max-width: 440px;
        }

        .hero-sub b {
            color: var(--ink);
            font-weight: 600;
        }

        .hero-ctas {
            display: flex;
            gap: 16px;
            margin-top: 34px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--teal-700), var(--accent-blue));
            color: var(--white);
            border: none;
            padding: 14px 24px;
            border-radius: var(--radius-pill);
            font-weight: 700;
            font-size: 14.5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform .15s ease, box-shadow .15s ease;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.32);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px rgba(15, 118, 110, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary .mic {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        /* ---- running tooth mascot (hero CTA) ---- */
        .tooth-runner-wrap {
            position: relative;
            width: 20px;
            height: 22px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tooth-runner {
            width: 18px;
            height: 21px;
            transform-origin: 50% 85%;
            animation: toothRun .68s ease-in-out infinite;
        }

        .btn-primary:hover .tooth-runner {
            animation-duration: .38s;
        }

        @keyframes toothRun {

            0%,
            100% {
                transform: translateY(0) rotate(-8deg);
            }

            50% {
                transform: translateY(-2.5px) rotate(8deg);
            }
        }

        .tooth-runner-speed {
            position: absolute;
            left: -7px;
            width: 5px;
            height: 1.6px;
            border-radius: 2px;
            background: rgba(255, 255, 255, 0.85);
            animation: toothSpeedLine .68s ease-in-out infinite;
        }

        .btn-primary:hover .tooth-runner-speed {
            animation-duration: .38s;
        }

        .tooth-runner-speed.s1 {
            top: 6px;
            animation-delay: 0s;
        }

        .tooth-runner-speed.s2 {
            top: 11px;
            animation-delay: .12s;
        }

        .tooth-runner-speed.s3 {
            top: 16px;
            animation-delay: .24s;
        }

        @keyframes toothSpeedLine {

            0%,
            100% {
                opacity: 0;
                transform: translateX(2px);
            }

            50% {
                opacity: 1;
                transform: translateX(-3px);
            }
        }

        .btn-secondary {
            background: var(--white);
            color: var(--ink);
            border: 1px solid var(--gray-300);
            padding: 14px 24px;
            border-radius: var(--radius-pill);
            font-weight: 600;
            font-size: 14.5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: border-color .15s ease, transform .15s ease;
        }

        .btn-secondary .mic {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .btn-secondary:hover {
            border-color: var(--teal-500);
            transform: translateY(-2px);
        }

        .hero-ctas .btn-primary,
        .hero-ctas .btn-secondary {
            flex: 0 0 auto;
        }

        .trust {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .avatars {
            display: flex;
        }

        .avatars span {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid var(--white);
            margin-left: -10px;
            background: linear-gradient(135deg, var(--teal-500), var(--blue-500));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: var(--white);
            font-weight: 700;
        }

        .avatars img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid var(--white);
            margin-left: -10px;
            object-fit: cover;
            display: block;
        }

        .avatars img:first-child,
        .avatars span:first-child {
            margin-left: 0;
        }

        .trust-text {
            font-size: 13.5px;
            color: var(--gray-600);
            font-weight: 500;
        }

        .trust-text b {
            color: var(--ink);
        }

        /* ---------- Hero visual ---------- */
        .hero-visual {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        .glow {
            position: absolute;
            inset: -40px;
            background: radial-gradient(circle at 30% 30%, rgba(20, 184, 166, 0.35), transparent 60%),
                radial-gradient(circle at 75% 70%, rgba(59, 130, 246, 0.3), transparent 60%);
            filter: blur(30px);
            z-index: 0;
            pointer-events: none;
        }

        .room {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 560px;
            aspect-ratio: 3/2;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: 0 30px 60px -20px rgba(15, 23, 42, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        .room-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .badge-float {
            position: absolute;
            bottom: 22px;
            left: -18px;
            z-index: 2;
            background: var(--white);
            border-radius: 16px;
            padding: 14px 16px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.15);
            display: flex;
            align-items: center;
            gap: 10px;
            animation: float 4s ease-in-out infinite;
            max-width: calc(100% - 20px);
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .badge-float .icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--teal-500), var(--teal-700));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            flex-shrink: 0;
        }

        .badge-float .label {
            font-size: 11px;
            color: var(--gray-600);
            font-weight: 500;
        }

        .badge-float .value {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--ink);
        }

        /* ---------- Floating call button ---------- */
        .call-fab {
            position: fixed;
            bottom: calc(24px + env(safe-area-inset-bottom, 0px));
            right: calc(24px + env(safe-area-inset-right, 0px));
            z-index: 100;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-blue), var(--teal-500));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 26px rgba(37, 99, 235, 0.45);
            cursor: pointer;
            border: none;
            animation: ring 2.5s infinite;
        }

        @keyframes ring {
            0% {
                box-shadow: 0 10px 26px rgba(37, 99, 235, 0.45), 0 0 0 0 rgba(37, 99, 235, 0.4);
            }

            70% {
                box-shadow: 0 10px 26px rgba(37, 99, 235, 0.45), 0 0 0 16px rgba(37, 99, 235, 0);
            }

            100% {
                box-shadow: 0 10px 26px rgba(37, 99, 235, 0.45), 0 0 0 0 rgba(37, 99, 235, 0);
            }
        }

        .call-fab svg {
            width: 24px;
            height: 24px;
            stroke: var(--white);
        }

        /* ---------- Chat widget trigger ---------- */
        .chat-fab {
            position: fixed;
            bottom: calc(24px + 58px + 14px + env(safe-area-inset-bottom, 0px));
            right: calc(24px + env(safe-area-inset-right, 0px));
            z-index: 100;
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-700), var(--teal-500));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 26px rgba(15, 118, 110, 0.4);
            cursor: pointer;
            border: none;
        }

        .chat-fab svg {
            width: 24px;
            height: 24px;
            stroke: var(--white);
        }

        /* ---------- Chat widget panel ---------- */
        .chat-panel {
            position: fixed;
            bottom: calc(24px + env(safe-area-inset-bottom, 0px));
            right: calc(24px + env(safe-area-inset-right, 0px));
            z-index: 210;
            width: 360px;
            max-width: calc(100vw - 32px);
            height: 520px;
            max-height: calc(100vh - 120px);
            background: var(--white);
            border-radius: 22px;
            box-shadow: var(--shadow-modal);
            display: none;
            flex-direction: column;
            overflow: hidden;
            font-family: 'Nunito', sans-serif;
            opacity: 0;
            transform: translateY(16px);
            transition: opacity .18s ease, transform .18s ease;
        }

        .chat-panel.open {
            display: flex;
            opacity: 1;
            transform: translateY(0);
        }

        .chat-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 16px 18px;
            background: linear-gradient(135deg, var(--teal-700), var(--teal-500));
            color: var(--white);
        }

        .chat-panel-header-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chat-panel-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .chat-panel-avatar svg {
            width: 18px;
            height: 18px;
            stroke: var(--white);
        }

        .chat-panel-header h4 {
            font-size: 15px;
            font-family: 'Baloo 2', sans-serif;
            margin: 0;
        }

        .chat-panel-header p {
            font-size: 11.5px;
            opacity: 0.9;
            margin: 0;
        }

        .chat-panel-close {
            background: none;
            border: none;
            color: var(--white);
            font-size: 18px;
            cursor: pointer;
            line-height: 1;
            padding: 4px;
            opacity: 0.9;
        }

        .chat-panel-close:hover {
            opacity: 1;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: var(--bg-tint-a);
        }

        .chat-bubble {
            max-width: 82%;
            padding: 10px 13px;
            border-radius: 16px;
            font-size: 13.5px;
            line-height: 1.45;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .chat-bubble.agent {
            align-self: flex-start;
            background: var(--white);
            color: var(--ink);
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 4px rgba(10, 60, 70, 0.08);
        }

        .chat-bubble.user {
            align-self: flex-end;
            background: var(--teal-700);
            color: var(--white);
            border-bottom-right-radius: 4px;
        }

        .chat-bubble.error {
            align-self: center;
            background: #fdecea;
            color: var(--danger);
            font-size: 12.5px;
            text-align: center;
        }

        .chat-typing {
            align-self: flex-start;
            display: flex;
            gap: 4px;
            padding: 12px 14px;
            background: var(--white);
            border-radius: 16px;
            border-bottom-left-radius: 4px;
            box-shadow: 0 1px 4px rgba(10, 60, 70, 0.08);
        }

        .chat-typing span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--gray-600);
            opacity: 0.5;
            animation: chatTyping 1.2s infinite ease-in-out;
        }

        .chat-typing span:nth-child(2) {
            animation-delay: .15s;
        }

        .chat-typing span:nth-child(3) {
            animation-delay: .3s;
        }

        @keyframes chatTyping {

            0%,
            60%,
            100% {
                opacity: 0.35;
                transform: translateY(0);
            }

            30% {
                opacity: 1;
                transform: translateY(-3px);
            }
        }

        .chat-input-row {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            padding: 12px;
            border-top: 1px solid var(--gray-300);
            background: var(--white);
        }

        #turnstile-container,
        #chat-turnstile-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 65px;
            margin: 8px auto;
            width: 100%;
        }

        .chat-input-row textarea {
            flex: 1;
            resize: none;
            border: 1.5px solid var(--gray-300);
            border-radius: 14px;
            padding: 10px 12px;
            font-size: 13.5px;
            font-family: 'Nunito', sans-serif;
            color: var(--ink);
            max-height: 90px;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .chat-input-row textarea:focus {
            border-color: var(--teal-500);
            box-shadow: 0 0 0 4px rgba(15, 181, 196, 0.15);
        }

        .chat-send-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background: var(--teal-700);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            flex-shrink: 0;
            transition: background .15s ease, opacity .15s ease;
        }

        .chat-send-btn:hover {
            background: var(--teal-500);
        }

        .chat-send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .chat-send-btn svg {
            width: 17px;
            height: 17px;
            stroke: var(--white);
        }

        @media (max-width: 480px) {
            .chat-panel {
                right: 16px;
                left: 16px;
                width: auto;
                bottom: calc(16px + env(safe-area-inset-bottom, 0px));
                height: min(520px, 55vh);
                max-height: 55vh;
            }

            .chat-fab {
                right: calc(16px + env(safe-area-inset-right, 0px));
                width: 50px;
                height: 50px;
            }
        }

        /* ---------- Chat-or-voice chooser ---------- */
        .chooser-modal {
            background: var(--white);
            border-radius: 26px;
            padding: 30px 26px;
            max-width: 380px;
            width: 100%;
            box-shadow: var(--shadow-modal);
            text-align: center;
            position: relative;
            font-family: 'Nunito', sans-serif;
        }

        .chooser-modal h3 {
            font-family: 'Baloo 2', sans-serif;
            font-size: 20px;
            margin-bottom: 8px;
        }

        .chooser-subtext {
            font-size: 13px;
            color: var(--gray-600);
            margin-bottom: 22px;
            line-height: 1.5;
        }

        .chooser-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .chooser-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 20px 12px;
            border: 1.5px solid var(--gray-300);
            border-radius: 18px;
            background: #fbfefe;
            cursor: pointer;
            transition: border-color .15s ease, background .15s ease, transform .15s ease;
            font-family: 'Nunito', sans-serif;
        }

        .chooser-option:hover {
            border-color: var(--teal-500);
            background: var(--teal-100);
            transform: translateY(-2px);
        }

        .chooser-option-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent-blue), var(--teal-500));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chooser-option-icon svg {
            width: 20px;
            height: 20px;
            stroke: var(--white);
        }

        .chooser-option-label {
            font-family: 'Baloo 2', sans-serif;
            font-weight: 700;
            font-size: 14px;
            color: var(--ink);
        }

        .chooser-option-desc {
            font-size: 11.5px;
            color: var(--gray-600);
        }

        /* ---------- Modal (voice agent connect) ---------- */

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(11, 18, 32, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 200;
            padding: 20px;
        }

        .overlay.open {
            display: flex;
        }

        .modal {
            background: var(--white);
            border-radius: 24px;
            padding: 28px 22px 22px;
            max-width: 400px;
            width: 100%;
            box-shadow: var(--shadow-modal);
            text-align: center;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
            font-family: 'Nunito', sans-serif;
        }

        .modal::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(120px 80px at 12% 0%, var(--bg-tint-a) 0%, transparent 70%),
                radial-gradient(140px 90px at 100% 8%, var(--teal-100) 0%, transparent 70%);
            pointer-events: none;
            border-radius: 28px;
        }

        .modal>* {
            position: relative;
            z-index: 2;
        }

        /* ---- mascot stage ---- */
        .modal-stage {
            position: relative;
            height: 112px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-bottom: 4px;
        }

        .modal .orb {
            position: absolute;
            top: 0;
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: linear-gradient(145deg, var(--teal-500), var(--teal-700));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 14px 26px -8px rgba(10, 120, 140, 0.55);
            z-index: 2;
            animation: modalOrbPulse 2.6s ease-in-out infinite;
        }

        .modal .orb svg {
            width: 30px;
            height: 30px;
        }

        @keyframes modalOrbPulse {

            0%,
            100% {
                box-shadow: 0 14px 26px -8px rgba(10, 120, 140, 0.55), 0 0 0 0 rgba(15, 181, 196, 0.35);
            }

            50% {
                box-shadow: 0 14px 26px -8px rgba(10, 120, 140, 0.55), 0 0 0 14px rgba(15, 181, 196, 0);
            }
        }

        .sound-ring {
            position: absolute;
            top: 0;
            width: 78px;
            height: 78px;
            border-radius: 50%;
            border: 2px solid var(--teal-500);
            opacity: 0;
            animation: modalRing 2.6s ease-out infinite;
        }

        .sound-ring.r2 {
            animation-delay: .9s;
        }

        @keyframes modalRing {
            0% {
                opacity: .5;
                transform: scale(1);
            }

            100% {
                opacity: 0;
                transform: scale(1.9);
            }
        }

        .modal-tooth {
            position: absolute;
            bottom: 0;
            animation: modalBob 3.4s ease-in-out infinite;
        }

        .modal-tooth-left {
            left: 14px;
            animation-delay: .2s;
        }

        .modal-tooth-right {
            right: 10px;
            animation-delay: .7s;
        }

        .modal-tooth-back {
            left: 50%;
            transform: translateX(-50%);
            top: 4px;
            opacity: .55;
            animation-delay: 0s;
            z-index: 0;
        }

        @keyframes modalBob {

            0%,
            100% {
                transform: translateY(0) rotate(-3deg);
            }

            50% {
                transform: translateY(-10px) rotate(3deg);
            }
        }

        .modal-tooth-back {
            animation-name: modalBobBack;
        }

        @keyframes modalBobBack {

            0%,
            100% {
                transform: translateX(-50%) translateY(0) rotate(-2deg);
            }

            50% {
                transform: translateX(-50%) translateY(-8px) rotate(2deg);
            }
        }

        .modal-sparkle {
            position: absolute;
            animation: modalTwinkle 1.8s ease-in-out infinite;
        }

        @keyframes modalTwinkle {

            0%,
            100% {
                opacity: 0;
                transform: scale(.4) rotate(0deg);
            }

            50% {
                opacity: 1;
                transform: scale(1) rotate(90deg);
            }
        }

        .modal h3 {
            font-family: 'Baloo 2', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--ink);
            margin: 4px 0 6px;
        }

        .modal p {
            font-size: 13.5px;
            color: var(--gray-600);
            line-height: 1.5;
            margin: 0 auto 14px;
            max-width: 290px;
        }

        .modal .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 6px;
        }

        .modal .modal-actions button {
            flex: 1;
        }

        .modal .modal-actions .btn-primary,
        .modal .modal-actions .btn-secondary {
            font-family: 'Baloo 2', sans-serif;
            font-weight: 700;
            font-size: 14.5px;
            padding: 11px 10px;
            border-radius: 25px;
        }

        .modal .modal-actions .btn-primary {
            background: linear-gradient(135deg, var(--teal-500), var(--teal-700));
            box-shadow: 0 10px 20px -8px rgba(10, 120, 140, 0.55);
        }

        .modal .modal-actions .btn-primary:hover {
            box-shadow: 0 14px 24px -8px rgba(10, 120, 140, 0.65);
        }

        .modal .modal-actions .btn-secondary {
            color: var(--ink);
            border: 1.5px solid var(--gray-300);
        }

        .modal .modal-actions .btn-secondary:hover {
            background: var(--bg-tint-a);
            border-color: var(--gray-300);
        }

        .status-text {
            font-size: 12.5px;
            color: var(--teal-700);
            font-weight: 700;
            margin-top: 10px;
            min-height: 16px;
        }

        .transcript-box {
            text-align: left;
            max-height: 180px;
            overflow-y: auto;
            background: var(--bg-tint-a);
            border-radius: 14px;
            padding: 12px 14px;
            font-size: 13px;
            line-height: 1.5;
            color: var(--ink);
            margin-bottom: 16px;
        }

        .transcript-box .line {
            margin-bottom: 6px;
        }

        .transcript-box .line b {
            color: var(--teal-700);
        }

        #preCallForm {
            text-align: left;
            margin-bottom: 4px;
        }

        .form-field {
            margin-bottom: 10px;
        }

        .form-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: 4px;
            letter-spacing: .1px;
        }

        .required-mark {
            color: var(--coral);
        }

        .form-field input {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--gray-300);
            background: #fbfefe;
            border-radius: 13px;
            font-size: 14px;
            font-family: 'Nunito', sans-serif;
            color: var(--ink);
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }

        .form-field input::placeholder {
            color: #9db4b3;
        }

        .form-field input:focus {
            outline: none;
            border-color: var(--teal-500);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(15, 181, 196, 0.15);
        }

        .form-field input.invalid {
            border-color: var(--coral);
        }

        .form-note {
            font-size: 11.5px;
            color: var(--gray-600);
            margin: 2px 0 14px;
        }

        #startCallBtn:disabled {
            background: #cfd9d8 !important;
            opacity: 1;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
            color: #8fa2a1 !important;
        }

        .close-x {
            position: absolute;
            top: 18px;
            right: 18px;
            width: 30px;
            height: 30px;
            border: none;
            background: var(--bg-tint-a);
            color: var(--teal-700);
            border-radius: 50%;
            font-size: 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform .15s ease, background .15s ease;
            z-index: 3;
            padding: 0;
            line-height: 1;
        }

        .close-x:hover {
            background: var(--teal-100);
            transform: scale(1.08);
        }

        /* ---------- Content sections ---------- */
        .section {
            padding: 90px 48px;
        }

        .section.alt {
            background: rgba(255, 255, 255, 0.5);
        }

        .section-inner {
            max-width: 1180px;
            margin: 0 auto;
        }

        .section-eyebrow {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--teal-700);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: clamp(24px, 3.2vw, 34px);
            font-weight: 800;
            letter-spacing: -0.01em;
            margin-bottom: 44px;
            max-width: 560px;
        }

        .section-title.center {
            margin-left: auto;
            margin-right: auto;
            text-align: center;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 22px;
        }

        .card {
            background: var(--white);
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 18px;
            padding: 28px 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.09);
        }

        .card-icon {
            font-size: 26px;
            margin-bottom: 14px;
        }

        .card h3 {
            font-size: 16.5px;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 14px;
            color: var(--gray-600);
            line-height: 1.55;
        }

        .card-link {
            display: inline-block;
            margin-top: 14px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--teal-700);
            text-decoration: none;
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            font-family: inherit;
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-text {
            font-size: 16px;
            line-height: 1.7;
            color: var(--gray-600);
            margin-top: 18px;
            max-width: 460px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .stat {
            background: var(--white);
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
        }

        .stat-num {
            font-size: 26px;
            font-weight: 800;
            color: var(--teal-700);
        }

        .stat-label {
            font-size: 12.5px;
            color: var(--gray-600);
            margin-top: 4px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .menu-toggle svg {
            width: 22px;
            height: 22px;
        }

        .menu-toggle:hover {
            background: rgba(15, 23, 42, 0.06);
        }

        .mobile-nav {
            display: none;
            flex-direction: column;
            background: var(--white);
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
            padding: 6px 20px 14px;
        }

        .mobile-nav a {
            padding: 13px 2px;
            font-size: 15px;
            font-weight: 600;
            color: var(--ink);
            text-decoration: none;
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
        }

        .mobile-nav a:last-child {
            border-bottom: none;
        }

        .mobile-nav.open {
            display: flex;
        }

        /* ---------- How It Works (steps) ---------- */
        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }

        .step {
            position: relative;
            background: var(--white);
            border-radius: 18px;
            padding: 34px 24px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            border: 1px solid rgba(15, 23, 42, 0.06);
        }

        .step:not(:last-child)::after {
            content: '→';
            position: absolute;
            right: -25px;
            top: 44px;
            font-size: 20px;
            font-weight: 700;
            color: var(--teal-500);
        }

        .step-num {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-500), var(--teal-700));
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 17px;
            margin: 0 auto 18px;
            box-shadow: 0 8px 18px rgba(15, 118, 110, 0.3);
        }

        .step h3 {
            font-size: 16.5px;
            margin-bottom: 8px;
        }

        .step p {
            font-size: 14px;
            color: var(--gray-600);
            line-height: 1.55;
        }

        /* ---------- Testimonials ---------- */
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
        }

        .testimonial-card {
            background: var(--white);
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 18px;
            padding: 28px 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            display: flex;
            flex-direction: column;
        }

        .stars {
            color: var(--rating-gold);
            font-size: 14px;
            letter-spacing: 2px;
            margin-bottom: 14px;
        }

        .testimonial-text {
            font-size: 14.5px;
            line-height: 1.65;
            color: var(--ink);
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .testimonial-person {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .testimonial-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--teal-500), var(--blue-500));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .testimonial-name {
            font-size: 13.5px;
            font-weight: 700;
        }

        .testimonial-meta {
            font-size: 12px;
            color: var(--gray-600);
        }

        /* ---------- FAQ ---------- */
        .faq-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 760px;
        }

        .faq-item {
            background: var(--white);
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 14px;
            padding: 4px 22px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }

        .faq-item summary {
            cursor: pointer;
            list-style: none;
            padding: 19px 0;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary::after {
            content: '+';
            font-size: 22px;
            line-height: 1;
            color: var(--teal-700);
            font-weight: 400;
            transition: transform .25s ease;
            flex-shrink: 0;
        }

        .faq-item[open] summary::after {
            transform: rotate(45deg);
        }

        .faq-item p {
            padding-bottom: 19px;
            margin-top: -6px;
            font-size: 14px;
            color: var(--gray-600);
            line-height: 1.6;
        }

        /* ---------- CTA banner ---------- */
        .cta-banner {
            background: linear-gradient(135deg, #0d5b56 0%, #0f766e 32%, #14b8a6 68%, #2993c4 100%);
            border-radius: 28px;
            padding: 64px 40px;
            text-align: center;
            color: var(--white);
            max-width: 1180px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .cta-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 12% 15%, rgba(255, 255, 255, 0.22), transparent 45%),
                radial-gradient(circle at 88% 85%, rgba(255, 255, 255, 0.16), transparent 40%);
            pointer-events: none;
        }

        .cta-banner::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.16) 1.5px, transparent 1.5px);
            background-size: 22px 22px;
            -webkit-mask-image: radial-gradient(circle at 50% 40%, #000 0%, transparent 72%);
            mask-image: radial-gradient(circle at 50% 40%, #000 0%, transparent 72%);
            pointer-events: none;
        }

        .cta-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(30px);
            pointer-events: none;
        }

        .cta-blob.one {
            width: 180px;
            height: 180px;
            top: -60px;
            left: -40px;
            background: rgba(255, 255, 255, 0.14);
        }

        .cta-blob.two {
            width: 220px;
            height: 220px;
            bottom: -80px;
            right: -50px;
            background: rgba(10, 26, 46, 0.18);
        }

        /* ---- floating tooth mascot field ---- */
        .cta-tooth-field {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
            border-radius: 28px;
        }

        .cta-tooth {
            position: absolute;
            pointer-events: none;
            animation: ctaToothFloat 6s ease-in-out infinite;
        }

        .cta-tooth-ghost {
            bottom: -18px;
            right: 6%;
            width: 90px;
            opacity: 0.16;
            animation-duration: 7.5s;
        }

        .cta-tooth-buddy {
            bottom: -6px;
            left: 5%;
            width: 58px;
            animation-duration: 6s;
            animation-delay: .3s;
        }

        /* extra scattered mascots + outline teeth to fill the banner */
        .cta-tooth-t1 {
            top: 8%;
            left: 10%;
            width: 34px;
            opacity: 0.5;
            animation-duration: 5.2s;
            animation-delay: .1s;
        }

        .cta-tooth-t2 {
            top: 14%;
            right: 14%;
            width: 26px;
            opacity: 0.32;
            animation-duration: 6.4s;
            animation-delay: .8s;
        }

        .cta-tooth-t3 {
            top: 58%;
            left: 3%;
            width: 30px;
            opacity: 0.22;
            animation-duration: 5.8s;
            animation-delay: 1.2s;
        }

        .cta-tooth-t4 {
            top: 46%;
            right: 3%;
            width: 46px;
            opacity: 0.2;
            animation-duration: 7s;
            animation-delay: .5s;
        }

        .cta-tooth-t5 {
            bottom: 10%;
            left: 24%;
            width: 22px;
            opacity: 0.28;
            animation-duration: 5s;
            animation-delay: 1.6s;
        }

        .cta-tooth-t6 {
            bottom: 16%;
            right: 26%;
            width: 20px;
            opacity: 0.24;
            animation-duration: 6.8s;
            animation-delay: .9s;
        }

        .cta-tooth-t7 {
            top: 4%;
            left: 42%;
            width: 24px;
            opacity: 0.26;
            animation-duration: 6.1s;
            animation-delay: .4s;
        }

        .cta-tooth-t8 {
            top: 70%;
            left: 44%;
            width: 20px;
            opacity: 0.2;
            animation-duration: 5.6s;
            animation-delay: 1.9s;
        }

        .cta-sparkle {
            position: absolute;
            top: 14%;
            left: 46%;
            width: 16px;
            animation: ctaSparkleTwinkle 2.1s ease-in-out infinite;
        }

        .cta-sparkle-s2 {
            top: 26%;
            left: 20%;
            width: 11px;
            animation-delay: .6s;
        }

        .cta-sparkle-s3 {
            top: 68%;
            right: 16%;
            width: 13px;
            animation-delay: 1.1s;
        }

        .cta-sparkle-s4 {
            bottom: 18%;
            left: 12%;
            width: 10px;
            animation-delay: 1.5s;
        }

        .cta-sparkle-s5 {
            top: 36%;
            right: 30%;
            width: 12px;
            animation-delay: .3s;
        }

        @keyframes ctaToothFloat {

            0%,
            100% {
                transform: translateY(0) rotate(-4deg);
            }

            50% {
                transform: translateY(-14px) rotate(4deg);
            }
        }

        @keyframes ctaSparkleTwinkle {

            0%,
            100% {
                opacity: 0;
                transform: scale(.4) rotate(0deg);
            }

            50% {
                opacity: .85;
                transform: scale(1) rotate(90deg);
            }
        }

        .cta-banner h2 {
            font-size: clamp(22px, 3vw, 32px);
            font-weight: 800;
            margin-bottom: 12px;
            position: relative;
        }

        .cta-banner p {
            font-size: 15px;
            opacity: .92;
            max-width: 480px;
            margin: 0 auto 28px;
            position: relative;
        }

        .cta-banner .btn-primary {
            background: var(--white);
            color: var(--teal-700);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
            display: inline-flex;
            position: relative;
        }

        .cta-banner .btn-primary:hover {
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.25);
        }

        .cta-trust {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .cta-trust .avatars img {
            border-color: rgba(255, 255, 255, 0.9);
            width: 30px;
            height: 30px;
        }

        .cta-trust-text {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.92);
        }

        .cta-trust-text b {
            color: var(--white);
        }

        .cta-trust-divider {
            width: 1px;
            height: 16px;
            background: rgba(255, 255, 255, 0.35);
        }

        .cta-trust .stars {
            margin-bottom: 0;
            color: var(--sparkle-gold);
        }

        /* ---------- Footer ---------- */
        footer {
            background: var(--ink);
            color: rgba(255, 255, 255, 0.85);
            padding: 64px 48px 26px;
        }

        .footer-inner {
            max-width: 1180px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 40px;
            padding-bottom: 40px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .footer-brand .logo-text {
            color: var(--white);
        }

        .footer-about {
            font-size: 13.5px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.55);
            max-width: 280px;
        }

        .footer-social {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .footer-social a {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            text-decoration: none;
            font-size: 14px;
            transition: background .2s ease;
        }

        .footer-social a:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        .footer-col h4 {
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: rgba(255, 255, 255, 0.45);
            margin-bottom: 18px;
        }

        .footer-col a,
        .footer-col p {
            display: block;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.72);
            text-decoration: none;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .footer-col a:hover {
            color: var(--white);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 24px;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.4);
        }

        /* ---------- Scroll reveal animations ---------- */
        .reveal {
            opacity: 0;
            transform: translateY(36px);
            transition: opacity .8s cubic-bezier(.16, .84, .44, 1),
                transform .8s cubic-bezier(.16, .84, .44, 1);
            transition-delay: var(--reveal-delay, 0ms);
            will-change: opacity, transform;
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-scale {
            transform: translateY(24px) scale(.96);
        }

        .reveal-scale.visible {
            transform: translateY(0) scale(1);
        }

        /* Hero content plays on load, not on scroll */
        .hero-copy>* {
            opacity: 0;
            transform: translateY(22px);
            animation: heroIn .7s cubic-bezier(.16, .84, .44, 1) forwards;
        }

        .hero-copy .eyebrow {
            animation-delay: .05s;
        }

        .hero-copy h1 {
            animation-delay: .15s;
        }

        .hero-copy .hero-sub {
            animation-delay: .25s;
        }

        .hero-copy .hero-ctas {
            animation-delay: .35s;
        }

        .hero-copy .trust {
            animation-delay: .45s;
        }

        .hero-visual {
            opacity: 0;
            transform: translateY(28px) scale(.98);
            animation: heroIn .8s cubic-bezier(.16, .84, .44, 1) forwards;
            animation-delay: .2s;
        }

        @keyframes heroIn {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* =====================================================
           BREAKPOINT: tablets / small laptops
           ===================================================== */
        @media (max-width: 1024px) {
            .hero {
                gap: 32px;
                padding: 90px 32px 70px;
            }

            .section {
                padding: 80px 32px;
            }

            footer {
                padding: 56px 32px 24px;
            }
        }

        /* =====================================================
           BREAKPOINT: tablets & large phones (landscape)
           ===================================================== */
        @media (max-width: 900px) {
            .about-grid {
                grid-template-columns: 1fr;
                gap: 36px;
            }

            .section {
                padding: 60px 24px;
            }

            header {
                padding: 16px 20px;
            }

            header.scrolled {
                padding: 12px 20px;
            }

            nav {
                display: none;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 40px 24px 50px;
                text-align: left;
                gap: 28px;
            }

            .hero-visual {
                order: -1;
                width: 100%;
            }

            .room {
                max-width: 100%;
                width: 100%;
            }

            .badge-float {
                left: 8px;
            }

            .menu-toggle {
                display: flex;
            }

            .stat-grid {
                gap: 14px;
            }

            .steps {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .step:not(:last-child)::after {
                content: '↓';
                right: auto;
                left: 50%;
                top: auto;
                bottom: -26px;
                transform: translateX(-50%);
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 32px 24px;
            }

            .footer-brand {
                grid-column: 1 / -1;
            }

            .footer-about {
                max-width: 100%;
            }

            .reveal {
                transform: translateY(24px);
            }
        }

        /* =====================================================
           BREAKPOINT: tablets and compact desktop screens
           ===================================================== */
        @media (min-width: 481px) and (max-width: 1024px) {
            .overlay {
                padding: 16px;
            }

            .modal {
                max-width: 330px;
                padding: 26px 20px 20px;
            }

            .modal-stage {
                height: 112px;
            }
        }

        /* =====================================================
           BREAKPOINT: phones
           ===================================================== */
        @media (max-width: 480px) {
            header {
                padding: 12px 16px;
            }

            header.scrolled {
                padding: 10px 16px;
            }

            .logo-text {
                font-size: 14px;
                max-width: 130px;
            }

            .btn-book {
                padding: 9px 14px;
                font-size: 13px;
            }

            .hero {
                padding: 28px 16px 40px;
            }

            .hero-sub {
                font-size: 15px;
                max-width: 100%;
            }

            .hero-ctas {
                flex-direction: column;
            }

            .hero-ctas .btn-primary,
            .hero-ctas .btn-secondary {
                width: 100%;
            }

            .trust {
                margin-top: 28px;
            }

            .section-title {
                margin-bottom: 30px;
            }

            .section {
                padding: 46px 16px;
            }

            /* Hero image bleeds full-width, badge drops below it */
            .hero-visual {
                margin-left: -16px;
                margin-right: -16px;
                width: calc(100% + 32px);
                align-items: flex-start;
            }

            .eyebrow {
                font-size: 12px;
                align-items: flex-start;
            }

            .eyebrow .dot {
                margin-top: 4px;
            }

            .eyebrow.is-closed {
                color: var(--teal-700);
                background: rgba(20, 184, 166, 0.1);
            }

            .eyebrow.is-closed .dot {
                background: var(--status-amber);
            }

            .room {
                aspect-ratio: 4/3;
                max-width: none;
                border-radius: 0;
                box-shadow: none;
                border: none;
            }

            .glow {
                display: none;
            }

            .badge-float {
                position: static;
                margin: 26px 16px 0;
                animation: none;
                width: fit-content;
                padding: 10px 14px;
                gap: 8px;
            }

            .badge-float .icon {
                width: 30px;
                height: 30px;
            }

            .badge-float .label {
                font-size: 10px;
            }

            .badge-float .value {
                font-size: 12px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .stat-grid {
                grid-template-columns: 1fr 1fr;
            }

            .modal {
                max-width: min(320px, calc(100vw - 24px));
                padding: 22px 16px 18px;
                border-radius: 20px;
            }

            .modal-stage {
                height: 90px;
            }

            .call-fab {
                width: 50px;
                height: 50px;
                bottom: calc(18px + env(safe-area-inset-bottom, 0px));
                right: calc(18px + env(safe-area-inset-right, 0px));
            }

            .call-fab svg {
                width: 21px;
                height: 21px;
            }

            .cta-banner {
                padding: 42px 22px;
                border-radius: 20px;
            }

            .cta-tooth-ghost {
                width: 64px;
            }

            .cta-tooth-buddy {
                width: 42px;
            }

            /* thin out the scattered mascots on small screens so the copy stays readable */
            .cta-tooth-t2,
            .cta-tooth-t4,
            .cta-tooth-t6,
            .cta-tooth-t7,
            .cta-tooth-t8,
            .cta-sparkle-s3,
            .cta-sparkle-s5 {
                display: none;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .footer-brand {
                grid-column: auto;
            }

            .footer-bottom {
                flex-direction: column;
                align-items: flex-start;
            }

            .faq-item {
                padding: 4px 16px;
            }

            .reveal {
                transform: translateY(18px);
                transition-duration: .6s;
            }
        }

        /* =====================================================
           BREAKPOINT: very small phones
           ===================================================== */
        @media (max-width: 360px) {
            .logo-text {
                display: none;
            }

            .btn-book {
                padding: 8px 12px;
                font-size: 12px;
            }

            h1 {
                font-size: 27px;
            }

            .badge-float .label {
                display: none;
            }
        }

        /* =====================================================
           BREAKPOINT: large desktop enhancement
           ===================================================== */
        @media (min-width: 1440px) {
            .hero {
                max-width: 1440px;
                padding-top: 120px;
                padding-bottom: 100px;
            }

            .section-inner {
                max-width: 1320px;
            }
        }

        /* Respect users who've asked their OS/browser to reduce motion */
        @media (prefers-reduced-motion: reduce) {

            html,
            .eyebrow .dot,
            .badge-float,
            .call-fab,
            .modal .orb,
            .sound-ring,
            .modal-tooth,
            .modal-sparkle,
            .cta-tooth,
            .cta-sparkle,
            .tooth-runner,
            .tooth-runner-speed {
                scroll-behavior: auto;
                animation: none !important;
            }

            .btn-primary,
            .btn-secondary,
            .btn-book,
            .card {
                transition: none !important;
            }

            .reveal,
            .reveal-scale,
            .hero-copy>*,
            .hero-visual {
                animation: none !important;
                transition: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>

<body>

    <header id="siteHeader">
        <a href="{{ url('/') }}" class="logo" style="text-decoration:none;">
            <div class="logo-mark-wrap">
                <picture>
                    <source srcset="{{ asset('images/tooth.webp') }}" type="image/webp">
                    <img src="{{ asset('images/tooth.png') }}" alt="Calago Dental Clinic" class="logo-mark-img"
                        width="34" height="34" decoding="async">
                </picture>
            </div>
            <div class="logo-text">Calago Dental Clinic</div>
        </a>
        <nav>
            <a href="#services">Services</a>
            <a href="#about">About Us</a>
            <a href="#patients">Patients</a>
            <a href="#testimonials">Testimonials</a>
            <a href="#faq">FAQ</a>
            <a href="{{ url('/admin') }}" id="adminLoginLink" style="color:var(--teal-700);">Admin Login</a>
        </nav>
        <div class="header-right">
            <button class="btn-book" id="bookBtn">Book Online</button>
            <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>
        </div>
    </header>

    <div class="mobile-nav" id="mobileNav">
        <a href="#services">Services</a>
        <a href="#about">About Us</a>
        <a href="#patients">Patients</a>
        <a href="#testimonials">Testimonials</a>
        <a href="#faq">FAQ</a>
        <a href="{{ url('/admin') }}" style="color:var(--teal-700);">Admin Login</a>
    </div>

    <section class="hero">
        <div class="hero-copy">
            @php
                $nowManila = now()->setTimezone('Asia/Manila');
                $isWeekend = $nowManila->isWeekend();
                $isOutsideHours = $nowManila->hour < 9 || $nowManila->hour >= 17;
                $isClosed = $isWeekend || $isOutsideHours;
            @endphp
            <div class="eyebrow {{ $isClosed ? 'is-closed' : '' }}">
                <span class="dot"></span>
                {{ $isClosed ? "Closed right now — Arianna's still booking" : 'Open now — Book your visit' }}
            </div>
            <h1>A Better Way to<span class="gradient">Smile Brighter</span></h1>
            <p class="hero-sub">
                Experience modern dentistry with a personal touch. Schedule your visit today using our new
                <b>AI‑powered voice assistant, Arianna</b>.
            </p>
            <div class="hero-ctas">
                <button class="btn-primary" id="talkBtn">
                    <span class="tooth-runner-wrap">
                        <span class="tooth-runner-speed s1"></span>
                        <span class="tooth-runner-speed s2"></span>
                        <span class="tooth-runner-speed s3"></span>
                        <svg class="tooth-runner" viewBox="0 0 64 76" fill="none">
                            <path
                                d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                                fill="var(--white)" />
                            <circle cx="23" cy="26" r="3.4" fill="var(--teal-700)" />
                            <circle cx="41" cy="26" r="3.4" fill="var(--teal-700)" />
                            <path d="M24 37c3 3 13 3 16 0" stroke="var(--teal-700)" stroke-width="2.2"
                                stroke-linecap="round" />
                            <circle cx="15" cy="30" r="3.5" fill="var(--coral)" opacity="0.65" />
                            <circle cx="49" cy="30" r="3.5" fill="var(--coral)" opacity="0.65" />
                        </svg>
                    </span>
                    Talk to Receptionist
                </button>
                <button class="btn-secondary" id="viewServicesBtn">
                    <svg class="mic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="3" />
                        <line x1="3" y1="9" x2="21" y2="9" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                    </svg>
                    View Services
                </button>
            </div>
            <div class="trust">
                <div class="avatars">
                    <img src="{{ asset('images/avatar1.jpg') }}" alt="Patient" width="34" height="34"
                        loading="lazy" decoding="async">
                    <img src="{{ asset('images/avatar2.jpg') }}" alt="Patient" width="34" height="34"
                        loading="lazy" decoding="async">
                    <img src="{{ asset('images/avatar3.jpg') }}" alt="Patient" width="34" height="34"
                        loading="lazy" decoding="async">
                    <img src="{{ asset('images/avatar4.jpg') }}" alt="Patient" width="34" height="34"
                        loading="lazy" decoding="async">
                </div>
                <div class="trust-text"><b>Trusted</b> by 2,000+ patients</div>
            </div>
        </div>

        <div class="hero-visual" id="heroVisual">
            <div class="glow"></div>
            <div class="room">
                <picture>
                    <source srcset="{{ asset('images/hero-tooth.webp') }}" type="image/webp">
                    <img src="{{ asset('images/hero-tooth.png') }}" alt="Calago Dental Clinic treatment room"
                        class="room-photo" id="roomPhoto" width="1120" height="747" fetchpriority="high"
                        decoding="async">
                </picture>
            </div>
            <div class="badge-float">
                <div class="icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                </div>
                <div>
                    <div class="label">AI Agent</div>
                    <div class="value">Arianna is online</div>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="section">
        <div class="section-inner">
            <div class="section-eyebrow reveal">Services</div>
            <h2 class="section-title reveal" style="--reveal-delay:80ms;">Care built around your visit</h2>
            <div class="cards">
                <div class="card reveal reveal-scale" style="--reveal-delay:0ms;">
                    <div class="card-icon">🦷</div>
                    <h3>General Checkups</h3>
                    <p>Routine exams, cleanings, and cavity checks to keep small issues from becoming big ones.</p>
                </div>
                <div class="card reveal reveal-scale" style="--reveal-delay:90ms;">
                    <div class="card-icon">✨</div>
                    <h3>Cosmetic Dentistry</h3>
                    <p>Whitening, veneers, and bonding designed to fit naturally with your smile.</p>
                </div>
                <div class="card reveal reveal-scale" style="--reveal-delay:180ms;">
                    <div class="card-icon">🩺</div>
                    <h3>Emergency Care</h3>
                    <p>Same-week appointments for pain, breaks, or anything that can't wait.</p>
                </div>
                <div class="card reveal reveal-scale" style="--reveal-delay:270ms;">
                    <div class="card-icon">🧒</div>
                    <h3>Family &amp; Kids</h3>
                    <p>Gentle, patient-friendly visits for every age, from first tooth to golden years.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="section alt">
        <div class="section-inner about-grid">
            <div>
                <div class="section-eyebrow reveal">About Us</div>
                <h2 class="section-title reveal" style="--reveal-delay:80ms;">A clinic that picks up the phone</h2>
                <p class="about-text reveal" style="--reveal-delay:160ms;">
                    Calago Dental Clinic has served the community for over 12 years. We built Arianna, our AI voice
                    receptionist, so you never have to sit on hold to book, reschedule, or ask a quick question
                    day or night.
                </p>
            </div>
            <div class="stat-grid">
                <div class="stat reveal reveal-scale" style="--reveal-delay:0ms;">
                    <div class="stat-num">12+</div>
                    <div class="stat-label">Years in practice</div>
                </div>
                <div class="stat reveal reveal-scale" style="--reveal-delay:90ms;">
                    <div class="stat-num">2,000+</div>
                    <div class="stat-label">Patients trusted</div>
                </div>
                <div class="stat reveal reveal-scale" style="--reveal-delay:180ms;">
                    <div class="stat-num">24/7</div>
                    <div class="stat-label">Voice booking</div>
                </div>
                <div class="stat reveal reveal-scale" style="--reveal-delay:270ms;">
                    <div class="stat-num">4.9★</div>
                    <div class="stat-label">Average rating</div>
                </div>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="section">
        <div class="section-inner">
            <div class="section-eyebrow reveal center" style="text-align:center;">How It Works</div>
            <h2 class="section-title reveal center" style="--reveal-delay:80ms;">Booking takes three steps</h2>
            <div class="steps">
                <div class="step reveal reveal-scale" style="--reveal-delay:0ms;">
                    <div class="step-num">1</div>
                    <h3>Talk to Arianna</h3>
                    <p>Call the clinic or tap "Talk to Receptionist" right here on the site, Tell her what you need in
                        plain language.</p>
                </div>
                <div class="step reveal reveal-scale" style="--reveal-delay:120ms;">
                    <div class="step-num">2</div>
                    <h3>She checks availability</h3>
                    <p>Arianna instantly looks at the clinic's real schedule and offers you open slots that actually
                        work.</p>
                </div>
                <div class="step reveal reveal-scale" style="--reveal-delay:240ms;">
                    <div class="step-num">3</div>
                    <h3>You're booked</h3>
                    <p>Your appointment is confirmed on the spot, no hold music, no callbacks, no waiting for office
                        hours.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="testimonials" class="section alt">
        <div class="section-inner">
            <div class="section-eyebrow reveal center" style="text-align:center;">Testimonials</div>
            <h2 class="section-title reveal center" style="--reveal-delay:80ms;">What our patients say</h2>
            <div class="testimonial-grid">
                <div class="testimonial-card reveal reveal-scale" style="--reveal-delay:0ms;">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">"I called after hours worried about a broken tooth and Arianna booked
                        me in for the next morning. Didn't expect an AI to actually be that helpful."</p>
                    <div class="testimonial-person">
                        <div class="avatars">
                            <img src="{{ asset('images/avatar6.jpg') }}" alt="Patient" width="30"
                                height="30" loading="lazy" decoding="async">
                        </div>
                        <div>
                            <div class="testimonial-name">Rica M.</div>
                            <div class="testimonial-meta">Emergency Care patient</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card reveal reveal-scale" style="--reveal-delay:90ms;">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">"Rescheduling used to mean playing phone tag for days. Now I just talk
                        to Arianna for thirty seconds and it's done."</p>
                    <div class="testimonial-person">
                        <div class="avatars">
                            <img src="{{ asset('images/avatar5.jpg') }}" alt="Patient" width="30"
                                height="30" loading="lazy" decoding="async">
                        </div>
                        <div>
                            <div class="testimonial-name">Jerome D.</div>
                            <div class="testimonial-meta">General Checkup patient</div>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card reveal reveal-scale" style="--reveal-delay:180ms;">
                    <div class="stars">★★★★★</div>
                    <p class="testimonial-text">"My kids actually think it's cool that a voice on the phone helped book
                        their cleanings. Clinic itself is spotless and gentle with them too."</p>
                    <div class="testimonial-person">
                        <div class="avatars">
                            <img src="{{ asset('images/avatar4.jpg') }}" alt="Patient" width="30"
                                height="30" loading="lazy" decoding="async">
                        </div>
                        <div>
                            <div class="testimonial-name">Ana L.</div>
                            <div class="testimonial-meta">Family &amp; Kids patient</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="patients" class="section">
        <div class="section-inner">
            <div class="section-eyebrow reveal">Patients</div>
            <h2 class="section-title reveal" style="--reveal-delay:80ms;">Everything you need before your visit</h2>
            <div class="cards">
                <div class="card reveal reveal-scale" style="--reveal-delay:0ms;">
                    <h3>New Patient Forms</h3>
                    <p>Fill out your intake info ahead of time so your first visit starts on time.</p>
                    <a class="card-link" href="#"
                        onclick="event.preventDefault(); alert('This would link to your patient intake form.');">Download
                        forms →</a>
                </div>
                <div class="card reveal reveal-scale" style="--reveal-delay:90ms;">
                    <h3>Insurance &amp; Billing</h3>
                    <p>We work with most major providers. Ask Arianna to check your coverage over the phone.</p>
                    <a class="card-link" href="#"
                        onclick="event.preventDefault(); alert('This would link to your accepted-insurance page.');">See
                        accepted plans →</a>
                </div>
                <div class="card reveal reveal-scale" style="--reveal-delay:180ms;">
                    <h3>Manage Your Appointment</h3>
                    <p>Reschedule or cancel anytime. Just talk to Arianna, no account required.</p>
                    <button class="card-link" id="patientsCallBtn">Talk to Arianna →</button>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="section alt">
        <div class="section-inner">
            <div class="section-eyebrow reveal center" style="text-align:center;">FAQ</div>
            <h2 class="section-title reveal center" style="--reveal-delay:80ms; margin-left:auto; margin-right:auto;">
                Common questions</h2>
            <div class="faq-list reveal" style="--reveal-delay:100ms; margin:0 auto;">
                <details class="faq-item">
                    <summary>Is Arianna available 24/7?</summary>
                    <p>Yes, The voice receptionist is online around the clock, so you can book, reschedule, or cancel
                        an appointment anytime, even outside office hours.</p>
                </details>
                <details class="faq-item">
                    <summary>Do you accept walk-ins?</summary>
                    <p>We prioritize scheduled visits, but same-week slots are usually available for urgent or emergency
                        care, Ask Arianna what's open today.</p>
                </details>
                <details class="faq-item">
                    <summary>What insurance plans do you accept?</summary>
                    <p>We work with most major providers. Ask Arianna to check your specific plan, or see the accepted
                        plans list under the Patients section.</p>
                </details>
                <details class="faq-item">
                    <summary>Is the clinic good for young children?</summary>
                    <p>Absolutely — our Family &amp; Kids service is built around gentle, patient-friendly visits from a
                        child's first tooth onward.</p>
                </details>
                <details class="faq-item">
                    <summary>How do I cancel or reschedule?</summary>
                    <p>Just talk to Arianna. No account or app login required. She'll find your booking and update it
                        on the spot.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="section-inner">
            <div class="cta-banner reveal reveal-scale">
                <div class="cta-blob one"></div>
                <div class="cta-blob two"></div>

                <div class="cta-tooth-field">
                    <!-- floating ghost tooth silhouette -->
                    <svg class="cta-tooth cta-tooth-ghost" viewBox="0 0 64 76" fill="none">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                            fill="var(--white)" />
                    </svg>

                    <!-- friendly tooth buddy peeking in -->
                    <svg class="cta-tooth cta-tooth-buddy" viewBox="0 0 64 76" fill="none">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                            fill="var(--white)" opacity="0.95" />
                        <circle cx="23" cy="26" r="3.4" fill="var(--teal-700)" />
                        <circle cx="41" cy="26" r="3.4" fill="var(--teal-700)" />
                        <path d="M24 37c3 3 13 3 16 0" stroke="var(--teal-700)" stroke-width="2.2"
                            stroke-linecap="round" />
                        <circle cx="15" cy="30" r="3.5" fill="var(--coral)" opacity="0.65" />
                        <circle cx="49" cy="30" r="3.5" fill="var(--coral)" opacity="0.65" />
                    </svg>

                    <!-- extra scattered mascots + outline teeth filling the banner -->
                    <svg class="cta-tooth cta-tooth-t1" viewBox="0 0 64 76" fill="none">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                            fill="var(--white)" opacity="0.9" />
                        <circle cx="23" cy="26" r="3" fill="var(--teal-700)" />
                        <circle cx="41" cy="26" r="3" fill="var(--teal-700)" />
                        <path d="M24 36c3 3 13 3 16 0" stroke="var(--teal-700)" stroke-width="2"
                            stroke-linecap="round" />
                    </svg>

                    <svg class="cta-tooth cta-tooth-t2" viewBox="0 0 64 76" fill="none" stroke="var(--white)"
                        stroke-width="3">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z" />
                    </svg>

                    <svg class="cta-tooth cta-tooth-t3" viewBox="0 0 64 76" fill="none" stroke="var(--white)"
                        stroke-width="3">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z" />
                    </svg>

                    <svg class="cta-tooth cta-tooth-t4" viewBox="0 0 64 76" fill="none">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                            fill="var(--white)" />
                    </svg>

                    <svg class="cta-tooth cta-tooth-t5" viewBox="0 0 64 76" fill="none" stroke="var(--white)"
                        stroke-width="3">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z" />
                    </svg>

                    <svg class="cta-tooth cta-tooth-t6" viewBox="0 0 64 76" fill="none" stroke="var(--white)"
                        stroke-width="3">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z" />
                    </svg>

                    <svg class="cta-tooth cta-tooth-t7" viewBox="0 0 64 76" fill="none" stroke="var(--white)"
                        stroke-width="3">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z" />
                    </svg>

                    <svg class="cta-tooth cta-tooth-t8" viewBox="0 0 64 76" fill="none">
                        <path
                            d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                            fill="var(--white)" />
                    </svg>

                    <svg class="cta-sparkle" viewBox="0 0 24 24">
                        <path d="M12 0l2 10 10 2-10 2-2 10-2-10L0 12l10-2Z" fill="var(--sparkle-gold)" />
                    </svg>
                    <svg class="cta-sparkle cta-sparkle-s2" viewBox="0 0 24 24">
                        <path d="M12 0l2 10 10 2-10 2-2 10-2-10L0 12l10-2Z" fill="var(--white)" />
                    </svg>
                    <svg class="cta-sparkle cta-sparkle-s3" viewBox="0 0 24 24">
                        <path d="M12 0l2 10 10 2-10 2-2 10-2-10L0 12l10-2Z" fill="var(--sparkle-gold)" />
                    </svg>
                    <svg class="cta-sparkle cta-sparkle-s4" viewBox="0 0 24 24">
                        <path d="M12 0l2 10 10 2-10 2-2 10-2-10L0 12l10-2Z" fill="var(--white)" />
                    </svg>
                    <svg class="cta-sparkle cta-sparkle-s5" viewBox="0 0 24 24">
                        <path d="M12 0l2 10 10 2-10 2-2 10-2-10L0 12l10-2Z" fill="var(--sparkle-gold)" />
                    </svg>
                </div>

                <h2>Ready to smile brighter?</h2>
                <p>Talk to Arianna right now and get on the schedule in under a minute, no hold music, no forms.</p>
                <button class="btn-primary" id="ctaTalkBtn">
                    <svg class="mic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z" />
                        <path d="M19 10v2a7 7 0 0 1-14 0v-2" />
                        <line x1="12" y1="19" x2="12" y2="23" />
                        <line x1="8" y1="23" x2="16" y2="23" />
                    </svg>
                    Talk to Receptionist
                </button>
                <div class="cta-trust">
                    <div class="avatars">
                        <img src="{{ asset('images/avatar1.jpg') }}" alt="Patient" width="30" height="30"
                            loading="lazy" decoding="async">
                        <img src="{{ asset('images/avatar2.jpg') }}" alt="Patient" width="30" height="30"
                            loading="lazy" decoding="async">
                        <img src="{{ asset('images/avatar3.jpg') }}" alt="Patient" width="30" height="30"
                            loading="lazy" decoding="async">
                        <img src="{{ asset('images/avatar4.jpg') }}" alt="Patient" width="30" height="30"
                            loading="lazy" decoding="async">
                        <img src="{{ asset('images/avatar5.jpg') }}" alt="Patient" width="30" height="30"
                            loading="lazy" decoding="async">
                        <img src="{{ asset('images/avatar6.jpg') }}" alt="Patient" width="30" height="30"
                            loading="lazy" decoding="async">
                        <img src="{{ asset('images/avatar7.jpg') }}" alt="Patient" width="30" height="30"
                            loading="lazy" decoding="async">
                        <img src="{{ asset('images/avatar8.jpg') }}" alt="Patient" width="30" height="30"
                            loading="lazy" decoding="async">
                    </div>
                    <span class="cta-trust-text"><b>2,000+</b> patients trust us</span>
                    <span class="cta-trust-divider"></span>
                    <span class="stars">★★★★★</span>
                    <span class="cta-trust-text"><b>4.9</b> average rating</span>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-inner">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">
                        <div class="logo-mark-wrap">
                            <picture>
                                <source srcset="{{ asset('images/tooth.webp') }}" type="image/webp">
                                <img src="{{ asset('images/tooth.png') }}" alt="Calago Dental Clinic"
                                    class="logo-mark-img" width="34" height="34" decoding="async">
                            </picture>
                        </div>
                        <div class="logo-text">Calago Dental Clinic</div>
                    </div>
                    <p class="footer-about">Modern dentistry with a personal touch and an AI receptionist that never
                        puts you on hold.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook">f</a>
                        <a href="#" aria-label="Instagram">◎</a>
                        <a href="#" aria-label="TikTok">♪</a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Explore</h4>
                    <a href="#services">Services</a>
                    <a href="#about">About Us</a>
                    <a href="#testimonials">Testimonials</a>
                    <a href="#faq">FAQ</a>
                </div>
                <div class="footer-col">
                    <h4>Patients</h4>
                    <a href="#patients">New Patient Forms</a>
                    <a href="#patients">Insurance &amp; Billing</a>
                    <a href="{{ url('/admin') }}">Admin Login</a>
                </div>
                <div class="footer-col">
                    <h4>Contact</h4>
                    <p>Talk to Arianna anytime call or use the widget on this page.</p>
                    <p>Open 24/7 for booking</p>
                </div>
            </div>
            <div class="footer-bottom">
                <div>© <span id="footerYear"></span> Calago Dental Clinic. All rights reserved.</div>
                <div>Built with care, powered by Arianna.</div>
            </div>
        </div>
    </footer>

    <!-- Floating call trigger -->
    <button class="call-fab" id="fabBtn" aria-label="Talk to Arianna, our AI receptionist">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path
                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
        </svg>
    </button>

    <!-- Floating chat trigger -->
    <button class="chat-fab" id="chatFabBtn" aria-label="Chat with Arianna to book, reschedule, or cancel">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path
                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" />
        </svg>
    </button>

    <!-- Chat widget panel -->
    <div class="chat-panel" id="chatPanel">
        <div class="chat-panel-header">
            <div class="chat-panel-header-info">
                <div class="chat-panel-avatar">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="12" cy="8" r="3" />
                        <path d="M5 21a7 7 0 0 1 14 0" />
                    </svg>
                </div>
                <div>
                    <h4>Chat with Arianna</h4>
                    <p>Book, reschedule, or cancel</p>
                </div>
            </div>
            <button class="chat-panel-close" id="chatPanelClose" aria-label="Close chat">✕</button>
        </div>

        <div class="chat-messages" id="chatMessages"></div>

        <div id="chat-turnstile-container" aria-label="Security verification"></div>
        <div class="chat-input-row">
            <textarea id="chatInput" rows="1" placeholder="Type a message…" maxlength="1000"></textarea>
            <button class="chat-send-btn" id="chatSendBtn" aria-label="Send message" disabled>
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M22 2 11 13" />
                    <path d="M22 2 15 22l-4-9-9-4 20-7Z" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Chat-or-voice chooser -->
    <div class="overlay" id="chooserOverlay">
        <div class="chooser-modal">
            <button class="close-x" id="chooserClose" aria-label="Close">✕</button>
            <h3>How would you like to reach Arianna?</h3>
            <p class="chooser-subtext">Book, reschedule, or cancel an appointment either way — just pick what's
                easiest for you.</p>
            <div class="chooser-options">
                <button class="chooser-option" id="chooserChatOption">
                    <span class="chooser-option-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z" />
                        </svg>
                    </span>
                    <span class="chooser-option-label">Chat</span>
                    <span class="chooser-option-desc">Type your message</span>
                </button>
                <button class="chooser-option" id="chooserVoiceOption">
                    <span class="chooser-option-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                    </span>
                    <span class="chooser-option-label">Voice Call</span>
                    <span class="chooser-option-desc">Talk out loud</span>
                </button>
            </div>
        </div>
    </div>

    <!-- In-browser voice-agent modal -->
    <div class="overlay" id="overlay">
        <div class="modal">
            <button class="close-x" id="closeModal" aria-label="Close">✕</button>

            <div class="modal-stage">
                <!-- background half-tooth peeking -->
                <svg class="modal-tooth modal-tooth-back" width="42" height="50" viewBox="0 0 64 76"
                    fill="none">
                    <path
                        d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                        fill="var(--teal-100)" />
                </svg>

                <div class="orb idle" id="orb">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M12 15a3 3 0 0 0 3-3V6a3 3 0 1 0-6 0v6a3 3 0 0 0 3 3Z" fill="var(--white)" />
                        <path d="M19 11a7 7 0 0 1-14 0M12 18v3" stroke="var(--white)" stroke-width="1.8"
                            stroke-linecap="round" />
                    </svg>
                </div>
                <div class="sound-ring"></div>
                <div class="sound-ring r2"></div>

                <!-- left tooth character -->
                <svg class="modal-tooth modal-tooth-left" width="48" height="56" viewBox="0 0 64 76"
                    fill="none">
                    <path
                        d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                        fill="var(--white)" stroke="var(--tooth-outline)" stroke-width="2" />
                    <circle cx="23" cy="26" r="3.4" fill="var(--tooth-ink)" />
                    <circle cx="41" cy="26" r="3.4" fill="var(--tooth-ink)" />
                    <path d="M24 37c3 3 13 3 16 0" stroke="var(--tooth-ink)" stroke-width="2.2"
                        stroke-linecap="round" />
                    <circle cx="15" cy="30" r="3.5" fill="var(--tooth-blush)" opacity="0.7" />
                    <circle cx="49" cy="30" r="3.5" fill="var(--tooth-blush)" opacity="0.7" />
                </svg>

                <!-- right tooth character -->
                <svg class="modal-tooth modal-tooth-right" width="42" height="50" viewBox="0 0 64 76"
                    fill="none">
                    <path
                        d="M32 2C18 2 6 10 6 26c0 16 8 26 10 38 1 6 5 10 9 10s6-6 7-14c1-6 0-10 0-10s-1 4 0 10c1 8 3 14 7 14s8-4 9-10c2-12 10-22 10-38C58 10 46 2 32 2Z"
                        fill="var(--white)" stroke="var(--tooth-outline)" stroke-width="2" />
                    <path d="M19 25c1.5-2 5-2 6.5 0" stroke="var(--tooth-ink)" stroke-width="2.2"
                        stroke-linecap="round" />
                    <path d="M38 25c1.5-2 5-2 6.5 0" stroke="var(--tooth-ink)" stroke-width="2.2"
                        stroke-linecap="round" />
                    <ellipse cx="32" cy="36" rx="6" ry="4.5" fill="var(--tooth-ink)" />
                    <circle cx="49" cy="30" r="3.3" fill="var(--tooth-blush)" opacity="0.7" />
                </svg>

                <svg class="modal-sparkle" style="top:2px; left:24px; width:14px;" viewBox="0 0 24 24">
                    <path d="M12 0l2 10 10 2-10 2-2 10-2-10L0 12l10-2Z" fill="var(--sparkle-gold)" />
                </svg>
                <svg class="modal-sparkle" style="top:16px; right:20px; width:10px; animation-delay:.9s;"
                    viewBox="0 0 24 24">
                    <path d="M12 0l2 10 10 2-10 2-2 10-2-10L0 12l10-2Z" fill="var(--coral)" />
                </svg>
            </div>

            <h3>Talk to Arianna</h3>
            <p id="modalSubtext">Fill in your details below so Arianna doesn't have to ask you to spell everything out
                loud.</p>

            <div id="preCallForm">
                <div class="form-field">
                    <label for="patientName">Full Name <span class="required-mark">*</span></label>
                    <input type="text" id="patientName" placeholder="Jan Sy" autocomplete="name">
                </div>
                <div class="form-field">
                    <label for="patientEmail">Email <span class="required-mark">*</span></label>
                    <input type="email" id="patientEmail" placeholder="jan@email.com" autocomplete="email">
                </div>
                <div class="form-field">
                    <label for="patientPhone">Phone Number <span class="required-mark">*</span></label>
                    <input type="tel" id="patientPhone" placeholder="09123456789" autocomplete="tel">
                </div>
                <div id="turnstile-container" aria-label="Security verification"></div>
                <p class="form-note">All fields are required before you can start the call.</p>
            </div>

            <div id="transcriptBox" class="transcript-box" style="display:none;"></div>
            <div class="modal-actions">
                <button class="btn-secondary" id="cancelBtn">Close</button>
                <button class="btn-primary" id="startCallBtn" style="justify-content:center;" disabled>Start
                    Call</button>
            </div>
            <div class="status-text" id="statusText"></div>
        </div>
    </div>

    <script type="module">
        import {
            RetellWebClient
        } from "https://cdn.jsdelivr.net/npm/retell-client-js-sdk@2/+esm";

        const retellWebClient = new RetellWebClient();
        const turnstileSiteKey = @json(config('services.turnstile.site_key'));
        let turnstileToken = '';

        const rootStyles = getComputedStyle(document.documentElement);
        const COLOR_OK = rootStyles.getPropertyValue('--teal-700').trim();
        const COLOR_DANGER = rootStyles.getPropertyValue('--danger').trim();

        const overlay = document.getElementById('overlay');
        const statusText = document.getElementById('statusText');
        const startCallBtn = document.getElementById('startCallBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const closeModalBtn = document.getElementById('closeModal');
        const orb = document.getElementById('orb');
        const modalSubtext = document.getElementById('modalSubtext');
        const transcriptBox = document.getElementById('transcriptBox');

        let isCallActive = false;

        function openModal() {
            overlay.classList.add('open');
            resetModalState();
        }

        function closeModal() {
            if (isCallActive) {
                retellWebClient.stopCall();
            }
            overlay.classList.remove('open');
        }

        const preCallForm = document.getElementById('preCallForm');
        const patientNameInput = document.getElementById('patientName');
        const patientEmailInput = document.getElementById('patientEmail');
        const patientPhoneInput = document.getElementById('patientPhone');

        const turnstileContainer = document.getElementById('turnstile-container');
        function renderTurnstile() {
            if (!turnstileContainer || !turnstileSiteKey || !window.turnstile) return false;
            turnstile.render(turnstileContainer, {
                sitekey: turnstileSiteKey,
                callback: (token) => {
                    turnstileToken = token;
                    validatePreCallForm();
                    setTimeout(() => {
                        if (turnstileToken === token) turnstileContainer.style.display = 'none';
                    }, 3000);
                },
                'expired-callback': () => {
                    turnstileToken = '';
                    turnstileContainer.style.display = '';
                    validatePreCallForm();
                },
                'error-callback': () => {
                    turnstileToken = '';
                    turnstileContainer.style.display = '';
                    validatePreCallForm();
                },
            });
            return true;
        }

        function isValidEmail(value) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());
        }

        function isValidPhone(value) {
            const digits = value.replace(/\D/g, '');
            return digits.length >= 11;
        }

        function validatePreCallForm() {
            const nameOk = patientNameInput.value.trim().length > 1;
            const emailOk = isValidEmail(patientEmailInput.value);
            const phoneOk = isValidPhone(patientPhoneInput.value);

            const allValid = nameOk && emailOk && phoneOk && Boolean(turnstileToken);

            if (!isCallActive) {
                startCallBtn.disabled = !allValid;
            }

            return allValid;
        }

        // Only show the red "invalid" state once the person has finished with a field
        // (on blur), not while they're still mid-typing a valid value.
        function markInvalidOnBlur(input, isOk) {
            input.addEventListener('blur', () => {
                input.classList.toggle('invalid', input.value.length > 0 && !isOk(input.value));
            });
            input.addEventListener('input', () => {
                // Clear the red state as soon as the value becomes valid again,
                // but don't add it back until the next blur.
                if (isOk(input.value)) {
                    input.classList.remove('invalid');
                }
                validatePreCallForm();
            });
        }

        markInvalidOnBlur(patientNameInput, (v) => v.trim().length > 1);
        markInvalidOnBlur(patientEmailInput, isValidEmail);
        markInvalidOnBlur(patientPhoneInput, isValidPhone);
        const turnstileWait = setInterval(() => {
            if (renderTurnstile()) clearInterval(turnstileWait);
        }, 100);

        function resetModalState() {
            statusText.style.color = COLOR_OK;
            statusText.textContent = '';
            modalSubtext.textContent =
                "Fill in your details below so Arianna doesn't have to ask you to spell everything out loud.";
            transcriptBox.style.display = 'none';
            transcriptBox.innerHTML = '';
            preCallForm.style.display = 'block';
            orb.classList.add('idle');
            startCallBtn.textContent = 'Start Call';
            cancelBtn.textContent = 'Close';
            [patientNameInput, patientEmailInput, patientPhoneInput].forEach(el => el.classList.remove('invalid'));
            turnstileToken = '';
            if (window.turnstile && turnstileContainer) {
                turnstile.reset();
            }
            validatePreCallForm();
        }

        // talkBtn, fabBtn, bookBtn, patientsCallBtn, and ctaTalkBtn no longer
        // open this voice modal directly — they open the chat-or-voice
        // chooser instead (see the chooser script near the end of the page),
        // which calls this function once the guest picks "Voice Call".
        window.openAriannaVoiceModal = openModal;

        document.getElementById('viewServicesBtn').addEventListener('click', () => {
            document.getElementById('services').scrollIntoView({
                behavior: 'smooth'
            });
        });
        const menuToggle = document.getElementById('menuToggle');
        const mobileNav = document.getElementById('mobileNav');
        menuToggle.addEventListener('click', () => {
            const isOpen = mobileNav.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            });
        });
        closeModalBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal();
        });

        // Safe UUID generator: crypto.randomUUID() only exists in secure contexts
        // (https:// or localhost). Fall back to a manual UUIDv4 so booking still
        // works if the site is ever loaded over plain http.
        function generateClientId() {
            if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                return window.crypto.randomUUID();
            }
            return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
                const r = Math.random() * 16 | 0;
                const v = c === 'x' ? r : (r & 0x3 | 0x8);
                return v.toString(16);
            });
        }

        async function startVoiceCall() {
            if (!validatePreCallForm()) {
                statusText.style.color = COLOR_DANGER;
                statusText.textContent = 'Please fill in your name, email, and phone number correctly.';
                return;
            }

            startCallBtn.disabled = true;
            startCallBtn.textContent = 'Connecting…';
            statusText.style.color = COLOR_OK;
            statusText.textContent = 'Connecting you to Arianna…';

            try {
                let clientId = localStorage.getItem('voice_client_id');

                if (!clientId) {
                    clientId = generateClientId();
                    localStorage.setItem('voice_client_id', clientId);
                }
                const res = await fetch('/api/retell/web-call', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-Client-ID': clientId,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        patient_name: patientNameInput.value.trim(),
                        patient_email: patientEmailInput.value.trim(),
                        patient_phone: patientPhoneInput.value.trim(),
                        turnstile_token: turnstileToken
                    }),
                });

                const contentType = res.headers.get('content-type') || '';
                if (!contentType.includes('application/json')) {
                    throw new Error(
                        res.ok ?
                        'Unexpected response from the server. Please try again.' :
                        `The server returned an error (status ${res.status}). Please try again shortly.`
                    );
                }

                const data = await res.json();

                if (!res.ok || !data.success || !data.access_token) {
                    throw new Error(data.message || 'Could not start the call.');
                }

                await retellWebClient.startCall({
                    accessToken: data.access_token
                });
            } catch (err) {
                statusText.style.color = COLOR_DANGER;

                const message = err.message || 'Unable to start your call. Please try again later.';

                statusText.textContent = message;

                startCallBtn.disabled = false;
                startCallBtn.textContent = 'Start Call';

                console.error('Retell web call error:', err);
            }
        }

        retellWebClient.on('call_started', () => {
            isCallActive = true;
            orb.classList.remove('idle');
            modalSubtext.textContent = "You're connected with Arianna.";
            statusText.textContent = 'Listening…';
            preCallForm.style.display = 'none';
            startCallBtn.textContent = 'End Call';
            startCallBtn.disabled = false;
            cancelBtn.textContent = 'Minimize';
            transcriptBox.style.display = 'block';
        });

        retellWebClient.on('update', (update) => {
            if (!update.transcript) return;
            transcriptBox.innerHTML = '';
            update.transcript.forEach(t => {
                const line = document.createElement('div');
                line.className = 'line';

                const speaker = document.createElement('b');
                speaker.textContent = (t.role === 'agent' ? 'Arianna' : 'You') + ':';

                line.appendChild(speaker);
                // Insert a space, then the spoken text as plain text (never HTML)
                // so nothing in the transcript can ever be rendered as markup.
                line.appendChild(document.createTextNode(' ' + t.content));

                transcriptBox.appendChild(line);
            });
            transcriptBox.scrollTop = transcriptBox.scrollHeight;
        });

        retellWebClient.on('call_ended', () => {
            isCallActive = false;
            orb.classList.add('idle');
            statusText.style.color = COLOR_OK;
            statusText.textContent = 'Call ended. Thanks for calling Calago Dental Clinic!';
            startCallBtn.textContent = 'Start New Call';
            startCallBtn.disabled = false;
            cancelBtn.textContent = 'Close';

            const clientId = localStorage.getItem('voice_client_id');

            fetch('/api/retell/end-call', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Client-ID': clientId
                }
            }).catch(err => console.error('Failed to notify Laravel:', err));
        });

        retellWebClient.on('error', (err) => {
            console.error('Retell call error:', err);
            statusText.style.color = COLOR_DANGER;
            statusText.textContent = 'The call ran into a problem. Please try again.';
            isCallActive = false;
            orb.classList.add('idle');
            startCallBtn.textContent = 'Start Call';
            startCallBtn.disabled = false;
            try {
                retellWebClient.stopCall();
            } catch (stopErr) {
                console.error('Error while stopping call after failure:', stopErr);
            }
        });

        startCallBtn.addEventListener('click', () => {
            if (isCallActive) {
                retellWebClient.stopCall();
            } else {
                startVoiceCall();
            }
        });
    </script>

    <script>
        // ---------- Scroll animations & mobile polish (pure front-end, no booking logic touched) ----------
        (function() {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const header = document.getElementById('siteHeader');
            const yearEl = document.getElementById('footerYear');

            if (yearEl) yearEl.textContent = new Date().getFullYear();

            // Reveal-on-scroll for below-the-fold content
            const revealEls = document.querySelectorAll('.reveal');
            if (prefersReduced) {
                revealEls.forEach(el => el.classList.add('visible'));
            } else if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                            io.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.15,
                    rootMargin: '0px 0px -8% 0px'
                });
                revealEls.forEach(el => io.observe(el));
            } else {
                // No IntersectionObserver support — just show everything
                revealEls.forEach(el => el.classList.add('visible'));
            }

            // Header shrink + shadow on scroll (the hero photo no longer moves)
            let ticking = false;

            function onScroll() {
                const scrollY = window.scrollY || window.pageYOffset;

                if (header) {
                    header.classList.toggle('scrolled', scrollY > 10);
                }

                ticking = false;
            }

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(onScroll);
                    ticking = true;
                }
            }, {
                passive: true
            });

            onScroll();
        })();
    </script>

    <script>
        // ---------- Chat widget (Arianna via text, same n8n workflow as voice) ----------
        (function() {
            const chatFabBtn = document.getElementById('chatFabBtn');
            const chatPanel = document.getElementById('chatPanel');
            const chatPanelClose = document.getElementById('chatPanelClose');
            const chatMessages = document.getElementById('chatMessages');
            const chatInput = document.getElementById('chatInput');
            const chatSendBtn = document.getElementById('chatSendBtn');

            let chatOpen = false;
            let sending = false;
            let greeted = false;
            let chatTurnstileToken = '';
            let chatTurnstileWidgetId = null;
            let chatTurnstileVerified = @json((bool) session('chat_verified', false));
            const turnstileSiteKey = @json(config('services.turnstile.site_key'));
            const chatTurnstileContainer = document.getElementById('chat-turnstile-container');

            function renderChatTurnstile() {
                if (chatTurnstileWidgetId !== null || !turnstileSiteKey ||
                    !chatTurnstileContainer || !window.turnstile) return;
                if (chatTurnstileVerified) {
                    chatTurnstileContainer.style.display = 'none';
                    return;
                }
                chatTurnstileWidgetId = turnstile.render(chatTurnstileContainer, {
                    sitekey: turnstileSiteKey,
                    callback: (token) => {
                        chatTurnstileToken = token;
                        updateSendState();
                        setTimeout(() => {
                            if (chatTurnstileToken === token) chatTurnstileContainer.style.display = 'none';
                        }, 2000);
                    },
                    'expired-callback': () => {
                        chatTurnstileToken = '';
                        chatTurnstileContainer.style.display = '';
                        updateSendState();
                    },
                    'error-callback': () => {
                        chatTurnstileToken = '';
                        chatTurnstileContainer.style.display = '';
                        updateSendState();
                    },
                });
            }

            function generateUuid() {
                return (window.crypto && typeof window.crypto.randomUUID === 'function') ?
                    window.crypto.randomUUID() :
                    'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (c) => {
                        const r = Math.random() * 16 | 0;
                        const v = c === 'x' ? r : (r & 0x3 | 0x8);
                        return v.toString(16);
                    });
            }

            function getOrCreateId(storageKey) {
                let id = localStorage.getItem(storageKey);
                if (!id) {
                    id = generateUuid();
                    localStorage.setItem(storageKey, id);
                }
                return id;
            }

            function getOrCreateDailySessionId(storageKey, dateKey) {
                // Resets once per clinic day (Asia/Manila) so conversation memory
                // doesn't silently persist across separate visits on different days.
                const today = new Intl.DateTimeFormat('en-CA', {
                    timeZone: 'Asia/Manila'
                }).format(new Date());
                const storedDate = localStorage.getItem(dateKey);
                let id = localStorage.getItem(storageKey);

                if (!id || storedDate !== today) {
                    id = generateUuid();
                    localStorage.setItem(storageKey, id);
                    localStorage.setItem(dateKey, today);
                }
                return id;
            }

            const chatClientId = getOrCreateId('chat_client_id');
            const chatSessionId = getOrCreateDailySessionId('chat_session_id', 'chat_session_date');

            function scrollToBottom() {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }

            function addBubble(text, role) {
                const bubble = document.createElement('div');
                bubble.className = 'chat-bubble ' + role;
                bubble.textContent = text;
                chatMessages.appendChild(bubble);
                scrollToBottom();
                return bubble;
            }

            function showTyping() {
                const typing = document.createElement('div');
                typing.className = 'chat-typing';
                typing.id = 'chatTypingIndicator';
                typing.innerHTML = '<span></span><span></span><span></span>';
                chatMessages.appendChild(typing);
                scrollToBottom();
            }

            function hideTyping() {
                const typing = document.getElementById('chatTypingIndicator');
                if (typing) typing.remove();
            }

            function autoResize() {
                chatInput.style.height = 'auto';
                chatInput.style.height = Math.min(chatInput.scrollHeight, 90) + 'px';
            }

            function updateSendState() {
                chatSendBtn.disabled = sending || chatInput.value.trim().length === 0 ||
                    (!chatTurnstileVerified && !chatTurnstileToken);
            }

            async function sendMessage() {
                const text = chatInput.value.trim();
                if (!text || sending || (!chatTurnstileVerified && !chatTurnstileToken)) return;

                sending = true;
                addBubble(text, 'user');
                chatInput.value = '';
                autoResize();
                updateSendState();
                showTyping();

                try {
                    const res = await fetch('/api/chat/message', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-Client-ID': chatClientId,
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            session_id: chatSessionId,
                            message: text,
                            ...(chatTurnstileVerified ? {} : { turnstile_token: chatTurnstileToken })
                        })
                    });

                    const contentType = res.headers.get('content-type') || '';
                    if (!contentType.includes('application/json')) {
                        throw new Error('Unexpected response from the server. Please try again.');
                    }

                    const data = await res.json();
                    hideTyping();

                    if (!res.ok || !data.success) {
                        if (res.status === 422 && !chatTurnstileVerified) {
                            chatTurnstileToken = '';
                            if (window.turnstile && chatTurnstileWidgetId !== null) {
                                turnstile.reset(chatTurnstileWidgetId);
                            }
                        }
                        addBubble(data.message || "Sorry, I couldn't process that. Please try again.", 'error');
                        return;
                    }

                    if (data.chat_verified) {
                        chatTurnstileVerified = true;
                        chatTurnstileToken = '';
                        chatTurnstileContainer.style.display = 'none';
                    }

                    addBubble(data.reply || "Sorry, I didn't catch that — could you rephrase?", 'agent');
                } catch (err) {
                    hideTyping();
                    addBubble('Connection problem. Please check your internet and try again.', 'error');
                    console.error('Chat error:', err);
                } finally {
                    sending = false;
                    updateSendState();
                }
            }

            function openChat() {
                chatPanel.classList.add('open');
                chatOpen = true;
                renderChatTurnstile();

                if (!greeted) {
                    greeted = true;
                    addBubble(
                        "Hi! I'm Arianna. I can help you book, reschedule, or cancel an appointment - What would you like to do?",
                        'agent');
                }

                chatInput.focus();
            }

            function closeChat() {
                chatPanel.classList.remove('open');
                chatOpen = false;
            }

            // Exposed so the chat-or-voice chooser (see the next script block)
            // can open the chat panel when the guest picks "Chat".
            window.openAriannaChat = openChat;

            chatFabBtn.addEventListener('click', () => {
                if (chatOpen) {
                    closeChat();
                } else {
                    openChat();
                }
            });

            chatPanelClose.addEventListener('click', closeChat);

            chatInput.addEventListener('input', () => {
                autoResize();
                updateSendState();
            });

            chatInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            chatSendBtn.addEventListener('click', sendMessage);
        })();
    </script>

    <script>
        // ---------- Chat-or-voice chooser ----------
        // "Book Online", "Talk to Receptionist", the floating call button,
        // "Talk to Arianna →", and the bottom CTA all used to jump straight
        // into a voice call. Now they open this chooser first so the guest
        // decides whether they'd rather type or talk. The dedicated chat
        // bubble (chatFabBtn) is unambiguous already, so it still opens chat
        // directly without going through here.
        (function() {
            const chooserOverlay = document.getElementById('chooserOverlay');
            const chooserClose = document.getElementById('chooserClose');
            const chooserChatOption = document.getElementById('chooserChatOption');
            const chooserVoiceOption = document.getElementById('chooserVoiceOption');

            // The floating phone button is the dedicated voice widget, so it
            // opens the Retell form directly instead of showing the chooser.
            const triggerIds = ['talkBtn', 'bookBtn', 'patientsCallBtn', 'ctaTalkBtn'];
            const voiceFabBtn = document.getElementById('fabBtn');

            function openChooser() {
                chooserOverlay.classList.add('open');
            }

            function closeChooser() {
                chooserOverlay.classList.remove('open');
            }

            triggerIds.forEach((id) => {
                const btn = document.getElementById(id);
                if (btn) btn.addEventListener('click', openChooser);
            });

            if (voiceFabBtn) {
                voiceFabBtn.addEventListener('click', () => {
                    if (typeof window.openAriannaVoiceModal === 'function') {
                        window.openAriannaVoiceModal();
                    }
                });
            }

            chooserClose.addEventListener('click', closeChooser);

            chooserOverlay.addEventListener('click', (e) => {
                if (e.target === chooserOverlay) closeChooser();
            });

            chooserChatOption.addEventListener('click', () => {
                closeChooser();
                if (typeof window.openAriannaChat === 'function') {
                    window.openAriannaChat();
                }
            });

            chooserVoiceOption.addEventListener('click', () => {
                closeChooser();
                if (typeof window.openAriannaVoiceModal === 'function') {
                    window.openAriannaVoiceModal();
                }
            });
        })();
    </script>

</body>

</html>
