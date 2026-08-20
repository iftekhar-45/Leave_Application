<!DOCTYPE html>
<html>
<head>
    <title>Smart Leave Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            padding: 30px 15px;
            background: linear-gradient(-45deg, #6a11cb, #2575fc, #ff4b91, #00c6ff);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            transition: 0.4s;
        }

        body.dark {
            background: linear-gradient(-45deg, #050505, #151515, #24113d, #061c2d);
            background-size: 400% 400%;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Floating background circles */

        .bubble {
            position: fixed;
            border-radius: 50%;
            opacity: 0.25;
            z-index: -1;
            animation: float 8s infinite ease-in-out;
        }

        .b1 {
            width: 220px;
            height: 220px;
            background: white;
            top: 5%;
            left: 5%;
        }

        .b2 {
            width: 160px;
            height: 160px;
            background: yellow;
            right: 8%;
            top: 15%;
            animation-delay: 2s;
        }

        .b3 {
            width: 250px;
            height: 250px;
            background: cyan;
            bottom: -80px;
            left: 15%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%,100% {
                transform: translateY(0) rotate(0);
            }

            50% {
                transform: translateY(-45px) rotate(180deg);
            }
        }

        /* Main container */

        .wrapper {
            width: 600px;
            max-width: 100%;
            margin: auto;
        }

        .card {
            padding: 35px;
            border-radius: 30px;

            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);

            border: 1px solid rgba(255,255,255,0.4);

            box-shadow:
                0 30px 70px rgba(0,0,0,0.35);

            animation: cardEntry 1s ease;
        }

        @keyframes cardEntry {
            from {
                opacity: 0;
                transform: translateY(80px) scale(0.85);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Top bar */

        .topbar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 10px;
        }

        .theme-btn {
            border: none;
            background: rgba(255,255,255,0.25);
            color: white;
            padding: 10px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 18px;
            transition: 0.3s;
        }

        .theme-btn:hover {
            transform: scale(1.1) rotate(5deg);
        }

        /* Header */

        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }

        .logo {
            width: 80px;
            height: 80px;
            margin: auto;

            display: flex;
            justify-content: center;
            align-items: center;

            border-radius: 50%;
            background: rgba(255,255,255,0.25);

            font-size: 40px;

            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            50% {
                transform: scale(1.1);
                box-shadow: 0 0 35px rgba(255,255,255,0.8);
            }
        }

        h1 {
            margin-top: 15px;
            font-size: 30px;
        }

        .subtitle {
            margin-top: 5px;
            opacity: 0.8;
        }

        /* Form */

        label {
            display: block;
            color: white;
            font-weight: bold;
            margin: 18px 0 8px;
        }

        .input-box {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        input[type=text],
        input[type=email],
        input[type=date],
        input[type=file],
        select,
        textarea {

            width: 100%;
            padding: 14px 15px 14px 45px;

            border: none;
            outline: none;
            border-radius: 14px;

            background: rgba(255,255,255,0.92);

            font-size: 15px;

            transition: 0.3s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            transform: translateY(-3px);

            box-shadow:
                0 0 0 3px rgba(255,255,255,0.3),
                0 10px 25px rgba(0,0,0,0.25);
        }

        textarea {
            padding-left: 15px;
            min-height: 120px;
            resize: vertical;
        }

        /* Leave type */

        .leave-types {
            display: grid;
            grid-template-columns: repeat(2,1fr);
            gap: 10px;
        }

        .leave-types input {
            display: none;
        }

        .leave-types label {
            margin: 0;
            padding: 13px;
            text-align: center;

            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.4);

            border-radius: 12px;
            cursor: pointer;

            transition: 0.3s;
        }

        .leave-types label:hover {
            transform: translateY(-3px);
            background: rgba(255,255,255,0.35);
        }

        .leave-types input:checked + label {
            background: white;
            color: #6a11cb;
        }

        /* Gender */

        .gender {
            display: flex;
            gap: 12px;
        }

        .gender input {
            display: none;
        }

        .gender label {
            flex: 1;
            text-align: center;
            padding: 13px;
            margin: 0;

            border-radius: 12px;
            background: rgba(255,255,255,0.2);

            cursor: pointer;
            transition: 0.3s;
        }

        .gender label:hover {
            transform: translateY(-3px);
        }

        .gender input:checked + label {
            background: white;
            color: #6a11cb;
        }

        /* Days counter */

        .days-box {
            margin-top: 18px;
            padding: 15px;

            text-align: center;

            background: rgba(255,255,255,0.2);
            color: white;

            border-radius: 14px;

            font-size: 17px;
            font-weight: bold;
        }

        /* Character counter */

        .counter {
            text-align: right;
            color: white;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Buttons */

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .submit-btn,
        .reset-btn {

            flex: 1;

            padding: 15px;

            border: none;
            border-radius: 14px;

            color: white;
            font-size: 16px;
            font-weight: bold;

            cursor: pointer;

            transition: 0.3s;
        }

        .submit-btn {
            background: linear-gradient(90deg,#ff512f,#dd2476);
        }

        .reset-btn {
            background: rgba(0,0,0,0.35);
        }

        .submit-btn:hover,
        .reset-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.25);
        }

        /* Loading */

        .loading {
            display: none;
            text-align: center;
            color: white;
            margin-top: 15px;
        }

        .spinner {
            width: 30px;
            height: 30px;
            border: 4px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            display: inline-block;

            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Result */

        .result {
            margin-top: 30px;
            padding: 25px;

            background: rgba(255,255,255,0.94);

            border-radius: 20px;

            color: #333;

            animation: resultShow 0.8s ease;

            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
        }

        .result h2 {
            color: #16a085;
            margin-bottom: 18px;
        }

        .result p {
            margin: 10px 0;
        }

        .success-icon {
            font-size: 45px;
            animation: successPop 0.7s ease;
        }

        @keyframes successPop {
            from {
                transform: scale(0);
            }

            70% {
                transform: scale(1.3);
            }

            to {
                transform: scale(1);
            }
        }

        @keyframes resultShow {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .error {
            margin-top: 25px;
            padding: 15px;
            border-radius: 12px;

            background: #ff3838;
            color: white;

            text-align: center;

            animation: shake 0.5s;
        }

        @keyframes shake {
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }

        .footer {
            text-align: center;
            color: white;
            margin-top: 20px;
            opacity: 0.8;
            font-size: 12px;
        }

        @media(max-width:600px) {

            .card {
                padding: 25px 18px;
            }

            h1 {
                font-size: 25px;
            }

            .leave-types {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>

<body>

<div class="bubble b1"></div>
<div class="bubble b2"></div>
<div class="bubble b3"></div>


<div class="wrapper">

<div class="card">

    <!-- Theme Button -->

    <div class="topbar">

        <button
            type="button"
            class="theme-btn"
            onclick="toggleTheme()"
            id="themeButton"
        >
            🌙
        </button>

    </div>


    <!-- Header -->

    <div class="header">

        <div class="logo">
            📝
        </div>

        <h1>Leave Application</h1>

        <p class="subtitle">
            Smart College Leave Management System
        </p>

    </div>


    <!-- FORM -->

    <form
        method="POST"
        action=""
        enctype="multipart/form-data"
        onsubmit="showLoading()"
    >

        <!-- Name -->

        <label>👤 Student Name</label>

        <div class="input-box">

            <span class="input-icon">👤</span>

            <input
                type="text"
                name="student_name"
                placeholder="Enter your full name"
                required
            >

        </div>


        <!-- Email -->

        <label>📧 Email Address</label>

        <div class="input-box">

            <span class="input-icon">📧</span>

            <input
                type="email"
                name="email"
                placeholder="example@gmail.com"
                required
            >

        </div>


        <!-- Gender -->

        <label>⚧ Gender</label>

        <div class="gender">

            <input
                type="radio"
                id="male"
                name="gender"
                value="Male"
                required
            >

            <label for="male">
                👨 Male
            </label>


            <input
                type="radio"
                id="female"
                name="gender"
                value="Female"
            >

            <label for="female">
                👩 Female
            </label>

        </div>


        <!-- Department -->

        <label>🎓 Department</label>

        <div class="input-box">

            <span class="input-icon">🎓</span>

            <select name="department" required>

                <option value="">
                    -- Select Department --
                </option>

                <option value="BCA">BCA</option>
                <option value="BBA">BBA</option>
                <option value="B.Tech">B.Tech</option>
                <option value="MCA">MCA</option>

            </select>

        </div>


        <!-- Leave Type -->

        <label>📋 Leave Type</label>

        <div class="leave-types">

            <input
                type="radio"
                id="medical"
                name="leave_type"
                value="Medical"
                required
            >

            <label for="medical">
                🏥 Medical
            </label>


            <input
                type="radio"
                id="personal"
                name="leave_type"
                value="Personal"
            >

            <label for="personal">
                👤 Personal
            </label>


            <input
                type="radio"
                id="emergency"
                name="leave_type"
                value="Emergency"
            >

            <label for="emergency">
                🚨 Emergency
            </label>


            <input
                type="radio"
                id="other"
                name="leave_type"
                value="Other"
            >

            <label for="other">
                📌 Other
            </label>

        </div>


        <!-- Dates -->

        <label>📅 Leave From</label>

        <div class="input-box">

            <span class="input-icon">📅</span>

            <input
                type="date"
                name="from_date"
                id="from_date"
                required
                onchange="calculateDays()"
            >

        </div>


        <label>📅 Leave To</label>

        <div class="input-box">

            <span class="input-icon">📅</span>

            <input
                type="date"
                name="to_date"
                id="to_date"
                required
                onchange="calculateDays()"
            >

        </div>


        <!-- Automatic days -->

        <div class="days-box" id="daysBox">

            📆 Leave Duration:
            <span id="days">0</span> day(s)

        </div>


        <!-- Reason -->

        <label>💬 Reason for Leave</label>

        <textarea
            name="reason"
            id="reason"
            maxlength="300"
            placeholder="Explain the reason for your leave..."
            required
            oninput="countCharacters()"
        ></textarea>

        <div class="counter">
            <span id="charCount">0</span>/300 characters
        </div>


        <!-- File -->

        <label>📎 Supporting Document</label>

        <div class="input-box">

            <span class="input-icon">📎</span>

            <input
                type="file"
                name="document"
                accept=".pdf,.jpg,.jpeg,.png"
            >

        </div>


        <!-- Buttons -->

        <div class="buttons">

            <input
                type="submit"
                name="submit"
                value="🚀 Submit Application"
                class="submit-btn"
            >

            <button
                type="reset"
                class="reset-btn"
                onclick="resetForm()"
            >
                🔄 Reset
            </button>

        </div>


        <!-- Loading -->

        <div class="loading" id="loading">

            <div class="spinner"></div>

            <p>Submitting application...</p>

        </div>

    </form>


    <?php

    if (isset($_POST['submit'])) {

        $student_name = $_POST['student_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $department = $_POST['department'] ?? '';
        $leave_type = $_POST['leave_type'] ?? '';
        $from_date = $_POST['from_date'] ?? '';
        $to_date = $_POST['to_date'] ?? '';
        $reason = $_POST['reason'] ?? '';

        /* Basic validation */

        if (
            empty($student_name) ||
            empty($email) ||
            empty($gender) ||
            empty($department) ||
            empty($leave_type) ||
            empty($from_date) ||
            empty($to_date) ||
            empty($reason)
        ) {

            echo '
            <div class="error">
                ❌ Please fill all required fields!
            </div>
            ';

        }

        /* Date validation */

        elseif ($to_date < $from_date) {

            echo '
            <div class="error">
                ❌ Leave To Date cannot be before Leave From Date!
            </div>
            ';

        }

        else {

            /* Calculate leave days */

            $start = new DateTime($from_date);
            $end = new DateTime($to_date);

            $difference = $start->diff($end);

            $leave_days = $difference->days + 1;


            echo '

            <div class="result">

                <div class="success-icon">
                    🎉
                </div>

                <h2>
                    Application Submitted Successfully!
                </h2>

                <p>
                    <strong>👤 Student Name:</strong>
                    ' . htmlspecialchars($student_name) . '
                </p>

                <p>
                    <strong>📧 Email:</strong>
                    ' . htmlspecialchars($email) . '
                </p>

                <p>
                    <strong>⚧ Gender:</strong>
                    ' . htmlspecialchars($gender) . '
                </p>

                <p>
                    <strong>🎓 Department:</strong>
                    ' . htmlspecialchars($department) . '
                </p>

                <p>
                    <strong>📋 Leave Type:</strong>
                    ' . htmlspecialchars($leave_type) . '
                </p>

                <p>
                    <strong>📅 From:</strong>
                    ' . htmlspecialchars($from_date) . '
                </p>

                <p>
                    <strong>📅 To:</strong>
                    ' . htmlspecialchars($to_date) . '
                </p>

                <p>
                    <strong>⏳ Total Leave:</strong>
                    ' . $leave_days . ' day(s)
                </p>

                <p>
                    <strong>💬 Reason:</strong>
                    ' . htmlspecialchars($reason) . '
                </p>

                <hr>

                <p style="color:#16a085;font-weight:bold;">
                    ✅ Your leave application has been received.
                </p>

            </div>

            ';

        }

    }

    ?>


    <div class="footer">
        ✨ Smart Leave Management System
    </div>

</div>

</div>


<script>

    /* Dark / Light Mode */

    function toggleTheme() {

        document.body.classList.toggle("dark");

        let button = document.getElementById("themeButton");

        if (document.body.classList.contains("dark")) {

            button.innerHTML = "☀️";

        } else {

            button.innerHTML = "🌙";

        }

    }


    /* Calculate Leave Days */

    function calculateDays() {

        let from = document.getElementById("from_date").value;
        let to = document.getElementById("to_date").value;

        let days = document.getElementById("days");

        if (from && to) {

            let start = new Date(from);
            let end = new Date(to);

            let difference =
                (end - start) / (1000 * 60 * 60 * 24);

            if (difference >= 0) {

                days.innerHTML = difference + 1;

            } else {

                days.innerHTML = "Invalid";

            }

        } else {

            days.innerHTML = "0";

        }

    }


    /* Character Counter */

    function countCharacters() {

        let text =
            document.getElementById("reason").value;

        document.getElementById("charCount").innerHTML =
            text.length;

    }


    /* Loading Animation */

    function showLoading() {

        document.getElementById("loading").style.display =
            "block";

    }


    /* Reset */

    function resetForm() {

        document.getElementById("days").innerHTML = "0";

        document.getElementById("charCount").innerHTML = "0";

    }


    /* Prevent selecting past dates */

    let today = new Date();

    let year = today.getFullYear();

    let month =
        String(today.getMonth() + 1).padStart(2, "0");

    let day =
        String(today.getDate()).padStart(2, "0");

    let currentDate =
        year + "-" + month + "-" + day;

    document.getElementById("from_date").min =
        currentDate;

    document.getElementById("to_date").min =
        currentDate;


</script>

</body>
</html>