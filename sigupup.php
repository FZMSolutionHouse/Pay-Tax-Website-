<?php
session_start();
include("include/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST") {
    $fullname = $_POST['fame'];
    $email = $_POST['email'];
    $password = $_POST['pass'];

    // Fixed variable names and added better validation
    if(!empty($email) && !empty($password) && !empty($fullname) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        // Using prepared statements to prevent SQL injection - FIXED: Added placeholders
        $query = "INSERT INTO form (fame, email, pass) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($con, $query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sss", $fullname, $email, $password);
            
            if (mysqli_stmt_execute($stmt)) {
                echo "<script type='text/javascript'>alert('Successfully Registered')</script>";
            } else {
                echo "<script type='text/javascript'>alert('Error: " . mysqli_error($con) . "')</script>";
            }
            
            mysqli_stmt_close($stmt);
        } else {
            echo "<script type='text/javascript'>alert('Error preparing statement')</script>";
        }
    } else {
        echo "<script type='text/javascript'>alert('Please fill all fields with valid data')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <title>Key Tax Consultancy - Sign Up</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #fefefeff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            padding-top: 100px; /* Account for navbar */
        }

        .signup-container {
            display: flex;
            max-width: 1000px;
            width: 100%;
            min-height: 600px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            border: 3px solid #7FB069;
        }

        .form-section {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #2d5a27;
        }

        .visual-section {
            flex: 1;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 40px;
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            color: white;
        }

        .logo svg {
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        .logo h1 {
            font-size: 24px;
            font-weight: 600;
        }

        .form-title {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
        }

        .form-subtitle {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 30px;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-input {
            width: 100%;
            padding: 15px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            font-size: 16px;
            color: #2c3e50;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: white;
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.3);
        }

        .form-input::placeholder {
            color: #888;
        }

        .password-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #2d5a27;
        }

        .password-toggle svg {
            width: 20px;
            height: 20px;
        }

        .signup-bn {
            width: 100%;
            padding: 15px;
            background: white;
            color: #2d5a27;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .signup-bn:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .remember-me input {
            margin-right: 10px;
            transform: scale(1.2);
            accent-color: white;
        }

        .remember-me label {
            color: white;
            font-size: 14px;
        }

        .divider {
            text-align: center;
            margin: 20px 0;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .signin-link {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }

        .signin-link a {
            color: white;
            text-decoration: none;
            font-weight: 600;
        }

        .signin-link a:hover {
            text-decoration: underline;
        }

        .tax-illustration {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            position: relative;
        }

        .calculator {
            background: #2d5a27;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transform: rotate(-5deg);
        }

        .calculator-screen {
            background: #34495e;
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-align: right;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 15px;
            font-family: monospace;
        }

        .calculator-buttons {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }

        .calc-btn {
            background: #ecf0f1;
            border: 2px solid #bdc3c7;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .calc-btn:hover {
            background: #d5dbdb;
            transform: translateY(-2px);
        }

        .tax-forms {
            display: flex;
            gap: 15px;
            transform: rotate(3deg);
        }

        .form-doc {
            background: white;
            border: 2px solid #2d5a27;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            width: 120px;
        }

        .form-doc-2 {
            transform: rotate(-10deg);
            margin-top: 15px;
        }

        .form-header {
            background: #2d5a27;
            color: white;
            padding: 8px;
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 15px;
        }

        .form-lines {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-line {
            height: 2px;
            background: #ecf0f1;
            border-radius: 2px;
        }

        .form-line:nth-child(1) { width: 100%; }
        .form-line:nth-child(2) { width: 80%; }
        .form-line:nth-child(3) { width: 90%; }
        .form-line:nth-child(4) { width: 70%; }

        .money-stack {
            display: flex;
            align-items: flex-end;
            gap: 10px;
            transform: rotate(-8deg);
        }

        .bill {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            padding: 15px 10px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            border: 2px solid #2d5a27;
        }

        .bill-1 {
            width: 80px;
            height: 40px;
            transform: rotate(-5deg);
        }

        .bill-2 {
            width: 80px;
            height: 40px;
            transform: rotate(5deg);
            margin-top: -10px;
        }

        .bill-3 {
            width: 80px;
            height: 40px;
            transform: rotate(-3deg);
            margin-top: -5px;
        }

        .coins {
            display: flex;
            gap: 5px;
            margin-left: 10px;
        }

        .coin {
            width: 35px;
            height: 35px;
            background: linear-gradient(45deg, #f39c12, #e67e22);
            border: 3px solid #d35400;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .coin:nth-child(2) {
            margin-top: 10px;
        }

        .coin:nth-child(3) {
            margin-top: 20px;
        }

        .tax-badge {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            transform: rotate(5deg);
        }

        .badge-icon {
            font-size: 24px;
        }

        .badge-text {
            font-weight: bold;
            font-size: 18px;
            letter-spacing: 2px;
        }

        /* Mobile Responsive Design */
        @media (max-width: 1024px) {
            body {
                padding: 90px 15px 20px 15px;
            }
            
            .signup-container {
                max-width: 800px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 80px 10px 20px 10px;
                min-height: auto;
                align-items: flex-start;
            }
            
            .signup-container {
                flex-direction: column;
                max-width: 100%;
                width: 100%;
                min-height: auto;
                margin: 0;
                border-radius: 15px;
            }

            /* Keep visual section on mobile but make it smaller */
            .visual-section {
                order: -1;
                min-height: 200px;
                padding: 20px;
                flex: none;
            }

            .form-section {
                padding: 30px 25px;
                flex: none;
            }

            .form-title {
                font-size: 26px;
                margin-bottom: 6px;
            }

            .form-subtitle {
                font-size: 14px;
                margin-bottom: 25px;
            }

            .logo h1 {
                font-size: 20px;
            }

            .logo svg {
                width: 35px;
                height: 35px;
            }

            /* Make visual elements smaller on mobile */
            .tax-illustration {
                gap: 15px;
                transform: scale(0.8);
            }

            .calculator {
                padding: 15px;
            }

            .calculator-screen {
                font-size: 20px;
                padding: 8px;
                margin-bottom: 10px;
            }

            .calc-btn {
                padding: 8px;
                font-size: 12px;
            }

            .form-doc {
                width: 100px;
                padding: 15px;
            }

            .form-header {
                font-size: 14px;
                padding: 6px;
            }

            .bill {
                width: 60px;
                height: 30px;
                padding: 10px 8px;
                font-size: 12px;
            }

            .coin {
                width: 30px;
                height: 30px;
                font-size: 14px;
            }

            .tax-badge {
                padding: 10px 20px;
            }

            .badge-text {
                font-size: 14px;
                letter-spacing: 1px;
            }

            .badge-icon {
                font-size: 20px;
            }

            .form-input {
                padding: 12px;
                font-size: 16px; /* Keep 16px to prevent zoom on iOS */
            }

            .signup-bn {
                padding: 12px;
                font-size: 16px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .remember-me {
                margin-bottom: 25px;
            }

            .divider {
                margin: 18px 0;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 70px 8px 15px 8px;
            }

            .signup-container {
                border-radius: 10px;
            }

            .form-section {
                padding: 25px 20px;
            }

            .visual-section {
                padding: 15px;
                min-height: 150px;
            }

            .tax-illustration {
                transform: scale(0.7);
            }

            .logo h1 {
                font-size: 18px;
            }

            .form-title {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <?php include 'navbar2.php'; ?>
    
    <div class="signup-container">
        <div class="form-section">
            <div class="logo">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L2 7v10c0 5.55 3.84 9.74 9 11 5.16-1.26 9-5.45 9-11V7l-10-5z"/>
                    <path d="M9 12l2 2 4-4" stroke="white" stroke-width="2" fill="none"/>
                </svg>
                <h1>Key Tax Consultancy</h1>
            </div>
            
            <h2 class="form-title">Sign up</h2>
            <p class="form-subtitle">Create an account to start managing your taxes with our expert consultancy services</p>
            
            <form method="POST">
                <div class="form-group">
                    <input type="text" class="form-input" name="fame" placeholder="Full Name" required>
                </div>
                   
                <div class="form-group">
                    <input type="email" class="form-input" name="email" placeholder="Email Address" required>
                </div>
                
                <div class="form-group">
                    <div class="password-wrapper">
                        <input type="password" class="form-input" name="pass" id="password" placeholder="Password" required>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <svg id="eye-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>
                
                <button type="submit" value="submit" class="signup-bn">Sign up</button>
                
                <div class="remember-me">
                    <input type="checkbox" id="remember" checked>
                    <label for="remember">Remember me</label>
                </div>
                
                <div class="divider">Get Started Today</div>
                
                <div class="signin-link">
                    Already have an account? <a href="login.php">Sign in</a>
                </div>
            </form>
        </div>
        
        <div class="visual-section">
            <div class="tax-illustration">
                <!-- Calculator -->
                <div class="calculator">
                    <div class="calculator-screen">2024</div>
                    <div class="calculator-buttons">
                        <div class="calc-btn">7</div>
                        <div class="calc-btn">8</div>
                        <div class="calc-btn">9</div>
                        <div class="calc-btn">+</div>
                        <div class="calc-btn">4</div>
                        <div class="calc-btn">5</div>
                        <div class="calc-btn">6</div>
                        <div class="calc-btn">-</div>
                        <div class="calc-btn">1</div>
                        <div class="calc-btn">2</div>
                        <div class="calc-btn">3</div>
                        <div class="calc-btn">=</div>
                    </div>
                </div>
                
                <!-- Tax Forms -->
                <div class="tax-forms">
                    <div class="form-doc">
                        <div class="form-header">1040</div>
                        <div class="form-lines">
                            <div class="form-line"></div>
                            <div class="form-line"></div>
                            <div class="form-line"></div>
                            <div class="form-line"></div>
                        </div>
                    </div>
                    <div class="form-doc form-doc-2">
                        <div class="form-header">W-2</div>
                        <div class="form-lines">
                            <div class="form-line"></div>
                            <div class="form-line"></div>
                            <div class="form-line"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Money Stack -->
                <div class="money-stack">
                    <div class="bill bill-1">$100</div>
                    <div class="bill bill-2">$50</div>
                    <div class="bill bill-3">$20</div>
                    <div class="coins">
                        <div class="coin">$</div>
                        <div class="coin">$</div>
                        <div class="coin">$</div>
                    </div>
                </div>
                
                <!-- Tax Badge -->
                <div class="tax-badge">
                    <div class="badge-icon">📊</div>
                    <div class="badge-text">TAX EXPERT</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                    <line x1="1" y1="1" x2="23" y2="23"/>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;
            }
        }

        // Prevent form submission issues
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = document.querySelector('.signup-bn');
            
            form.addEventListener('submit', function(e) {
                submitBtn.style.opacity = '0.7';
                submitBtn.textContent = 'Signing up...';
                submitBtn.disabled = true;
                
                // Re-enable button after 3 seconds in case of errors
                setTimeout(function() {
                    submitBtn.style.opacity = '1';
                    submitBtn.textContent = 'Sign up';
                    submitBtn.disabled = false;
                }, 3000);
            });
        });
    </script>
</body>
</html>