<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pending Approval</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin-top: 50px;
        }
        .container {
            max-width: 600px;
            margin: auto;
        }
        .box {
            border: 1px solid #fcd34d;
            background-color: #fef3c7;
            padding: 16px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: left;
        }
        .progress-container {
            width: 100%;
            background-color: #e5e7eb;
            border-radius: 8px;
            height: 16px;
            overflow: hidden;
            margin-top: 10px;
        }
        .progress-bar {
            height: 16px;
            width: 100%;
            background-color: #fbbf24;
            transition: width 1s linear;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Your registration is under review.</h1>
        <p>Please wait for approval from the AUTO admin team.</p>

        <div class="box">
            <h2>What happens next?</h2>
            <ul>
                <li>Your application is being reviewed by our admin team.</li>
                <li>You will receive an email notification once your application is approved or rejected.</li>
                <li>If approved, you can log in and access all member features.</li>
                <li>If rejected, the email will contain reasons and possible next steps.</li>
            </ul>
            <p>Thank you for your patience!</p>
        </div>

        <!-- Countdown Section -->
        <div class="mt-4">
            <p>Your session will expire in <span id="countdown">90</span> seconds.</p>
            <div class="progress-container">
                <div id="progress-bar" class="progress-bar"></div>
            </div>
        </div>
    </div>

    <script>
        let countdown = 90; // seconds
        const countdownEl = document.getElementById('countdown');
        const progressBar = document.getElementById('progress-bar');

        const timer = setInterval(() => {
            countdown--;
            countdownEl.textContent = countdown;

            const percent = (countdown / 90) * 100;
            progressBar.style.width = percent + '%';

            if (countdown <= 0) {
                clearInterval(timer);
                alert("Your session has expired!");
                window.location.href = "/"; // Redirect to landing page
            }
        }, 1000);
    </script>
</body>
</html>
