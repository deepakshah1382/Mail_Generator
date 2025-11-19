<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Mail Generator — Template</title>
    <style>
        :root {
            --bg: #0f1724;
            --card: #0b1220;
            --accent: #2563eb;
            --muted: #9aa4b2;
            --glass: rgba(255, 255, 255, 0.03)
        }

        * {
            box-sizing: border-box;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #071029 0%, #041021 100%);
            color: #b4bac4ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px
        }

        .wrap {
            width: 100%;
            max-width: 980px
        }

        header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px
        }

        header h1 {
            font-size: 20px;
            margin: 0
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px
        }

        form {
            background: var(--card);
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(2, 6, 23, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.03)
        }

        label {
            display: block;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 6px
        }

        .input,
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.04);
            background: var(--glass);
            color: inherit;
            font-size: 14px
        }

        .row {
            display: flex;
            gap: 12px
        }

        .btn {
            display: inline-block;
            background: var(--accent);
            color: white;
            padding: 10px 14px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 600
        }

        .btn.secondary {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.06)
        }

        .preview {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            padding: 18px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.03);
            min-height: 300px
        }

        .mail-card {
            background: linear-gradient(180deg, #071728 0%, #061226 100%);
            padding: 18px;
            border-radius: 10px;
            color: #dfeefb;
            border: 1px solid rgba(235, 225, 225, 0.03)
        }

        .subject {
            font-weight: 700;
            margin-bottom: 8px
        }

        pre {
            white-space: pre-wrap;
            margin: 0;
            font-family: inherit;
            color: #d8e1e1ff
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 12px
        }

        footer {
            margin-top: 14px;
            color: var(--muted);
            font-size: 13px
        }

        @media (max-width:860px) {
            .grid {
                grid-template-columns: 1fr
            }
        }
    </style>
</head>

<body>
    <?php
    require 'db.php';

    $subject = '';
    $body = '';
    $toWhom = '';
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST'
    ) {
        $recipient = isset($_POST['recipient']) ? trim($_POST['recipient']) : '';
        $mail_type = isset($_POST['mail_type']) ? $_POST['mail_type'] : '';
        $your_name = isset($_POST['your_name']) ? trim($_POST['your_name']) : '';


        $recipient_safe = htmlspecialchars($recipient, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $your_name_safe = htmlspecialchars($your_name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $toWhom = $recipient_safe !== '' ? ucfirst($recipient_safe) : 'Recipient';

        switch ($mail_type) {
            case 'medical_leave':
                $subject = 'Request for Medical Leave';
                $body = "Dear $toWhom,\n\nI am writing to request medical leave due to health issues. Kindly grant me leave for a few days.
                \n\nSincerely,
                \n$your_name_safe";
                break;

            case 'emergency_leave':
                $subject = 'Request for Emergency Leave';
                $body = "Dear $toWhom,\n\nDue to an urgent personal matter, I request leave effective immediately. I will update you as soon as possible.\n\nRegards,\n$your_name_safe";
                break;

            case 'marriage_leave':
                $subject = 'Request for Marriage Leave';
                $body = "Dear $toWhom,\n\nI am pleased to inform you about my marriage. I kindly request leave to attend the ceremony and related events.\n\nBest Regards,\n$your_name_safe";
                break;

            case 'job_application':
                $subject = 'Job Application';
                $body = "Dear $toWhom,\n\nI am writing to apply for the position at your esteemed organization. Please find my resume attached.\n\nSincerely,\n$your_name_safe";
                break;

            default:
                $subject = 'General Mail';
                $body = "Dear $toWhom,\n\nThis is a general mail.\n\nThanks,\n$your_name_safe";
        }


        $subject_html = htmlspecialchars($subject, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $body_html = htmlspecialchars($body, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    ?>

    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    ?>


    <div class="wrap">
        <header>
            <h1>Mail Generator — Template</h1>
            <nav style="margin-left:auto;display:flex;gap:10px;align-items:center">
                <a href="login.php" class="btn secondary" style="padding:8px 10px">Logout</a>
                <div style="color:var(--muted);font-size:13px">Single-file PHP + CSS</div>
            </nav>
        </header>

        <div class="grid">
            <form method="post" novalidate>
                <div style="margin-bottom:12px">
                    <label for="recipient">Recipient name</label>
                    <input id="recipient" name="recipient" class="input" placeholder="e.g., manager" value="<?php echo isset($recipient_safe) ? $recipient_safe : ''; ?>">
                </div>

                <div style="margin-bottom:12px">
                    <label for="your_name">Your name</label>
                    <input id="your_name" name="your_name" class="input" placeholder="Your full name" value="<?php echo isset($your_name_safe) ? $your_name_safe : ''; ?>">
                </div>

                <div style="margin-bottom:12px">
                    <label for="mail_type">Mail type</label>
                    <select id="mail_type" name="mail_type" class="input">
                        <option value="medical_leave" <?php echo (isset($mail_type) && $mail_type === 'medical_leave') ? 'selected' : ''; ?>>Medical Leave</option>
                        <option value="emergency_leave" <?php echo (isset($mail_type) && $mail_type === 'emergency_leave') ? 'selected' : ''; ?>>Emergency Leave</option>
                        <option value="marriage_leave" <?php echo (isset($mail_type) && $mail_type === 'marriage_leave') ? 'selected' : ''; ?>>Marriage Leave</option>
                        <option value="job_application" <?php echo (isset($mail_type) && $mail_type === 'job_application') ? 'selected' : ''; ?>>Job Application</option>
                        <option value="general" <?php echo (isset($mail_type) && $mail_type === 'general') ? 'selected' : ''; ?>>General</option>
                    </select>
                </div>

                <div class="row" style="margin-top:12px">
                    <button type="submit" class="btn">Generate</button>
                    <button type="reset" class="btn secondary" type='submit'>Reset</button>
                </div>

                <footer>
                    Tip: after generating, use the copy button in the preview to copy subject or body.
                </footer>
            </form>

            <div class="preview">
                <div style="display:flex;justify-content:space-between;align-items:start">
                    <div style="font-size:14px;color:var(--muted)">Preview</div>
                    <div style="display:flex;gap:8px">
                        <button class="btn secondary" id="copySubject">Copy Subject</button>
                        <button class="btn" id="copyBody">Copy Body</button>
                    </div>
                </div>

                <div style="margin-top:12px">
                    <?php if (!empty($subject) || !empty($body)): ?>
                        <div class="mail-card">
                            <div class="subject">Subject: <span style="font-weight:600;color:#eaf6ff"><?php echo $subject_html; ?></span></div>
                            <div style="margin-top:6px">
                                <pre id="mailBody"><?php echo $body_html; ?></pre>
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var copyBodyBtn = document.getElementById('copyBody');
                                var copySubjectBtn = document.getElementById('copySubject');
                                copyBodyBtn.addEventListener('click', function() {
                                    var txt = document.getElementById('mailBody').innerText;
                                    navigator.clipboard.writeText(txt).then(function() {
                                        copyBodyBtn.textContent = 'Copied!';
                                        setTimeout(() => copyBodyBtn.textContent = 'Copy Body', 1200);
                                    });
                                });
                                copySubjectBtn.addEventListener('click', function() {
                                    var subject = <?php echo json_encode(isset($subject_html) ? $subject_html : ''); ?>;
                                    navigator.clipboard.writeText(subject).then(function() {
                                        copySubjectBtn.textContent = 'Copied!';
                                        setTimeout(() => copySubjectBtn.textContent = 'Copy Subject', 1200);
                                    });
                                });
                            });
                        </script>

                    <?php else: ?>
                        <div style="color:var(--muted)">No mail generated yet — fill the form and click <strong>Generate</strong>.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</body>

</html>