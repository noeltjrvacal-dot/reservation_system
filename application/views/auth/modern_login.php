<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            display: flex;
            background: white;
            border-radius: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 850px;
            width: 100%;
            min-height: 500px;
        }

        .welcome-section {
            flex: 1;
            background: linear-gradient(135deg, #00d4ff 0%, #00b8d4 100%);
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 40px;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            top: -150px;
            left: -150px;
        }

        .welcome-section::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
        }

        .welcome-content {
            text-align: center;
            z-index: 1;
        }

        .welcome-content h1 {
            font-size: 32px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .welcome-content p {
            font-size: 14px;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .btn-register {
            padding: 12px 45px;
            background: transparent;
            color: white;
            border: 2px solid white;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-register:hover {
            background: white;
            color: #00d4ff;
        }

        .form-section {
            flex: 1;
            padding: 50px 45px;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header h2 {
            color: #333;
            font-size: 32px;
            margin-bottom: 35px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            color: #666;
            font-size: 13px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px 40px 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
            background: #f8f9fa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #00d4ff;
            background: white;
            box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
        }

        .form-group i {
            position: absolute;
            right: 15px;
            top: 38px;
            color: #999;
            font-size: 14px;
        }

        .forgot-password {
            text-align: right;
            margin-bottom: 20px;
        }

        .forgot-password a {
            color: #00d4ff;
            font-size: 13px;
            text-decoration: none;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #00d4ff 0%, #00b8d4 100%);
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 20px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 212, 255, 0.4);
        }

        .social-login {
            text-align: center;
        }

        .social-login p {
            color: #999;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .social-icons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .social-icons a {
            width: 42px;
            height: 42px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
            text-decoration: none;
            transition: all 0.3s;
            background: white;
        }

        .social-icons a:hover {
            background: #f8f9fa;
            border-color: #00d4ff;
            color: #00d4ff;
            transform: translateY(-2px);
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #c8e6c9;
        }

        .error-text {
            color: #c33;
            font-size: 12px;
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            .container { flex-direction: column; min-height: auto; border-radius: 20px; }
            .welcome-section { min-height: 180px; padding: 30px 20px; }
            .welcome-content h1 { font-size: 22px; }
            .form-section { padding: 30px 20px; }
            .form-header h2 { font-size: 24px; margin-bottom: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-section">
            <div class="welcome-content">
                <h1>Hello, Welcome</h1>
                <p>Don't have an Account</p>
                <a href="<?php echo site_url('auth/register'); ?>" class="btn-register">Register</a>
            </div>
        </div>

        <div class="form-section">
            <div class="form-header">
                <h2>Login</h2>
            </div>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-error">
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    <?php echo $this->session->flashdata('success'); ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo site_url('auth/login'); ?>" method="post">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="" value="<?php echo set_value('email'); ?>" required>
                    <i class="fas fa-user"></i>
                    <?php echo form_error('email', '<div class="error-text">', '</div>'); ?>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="password" name="password" placeholder="" required minlength="8" oninput="checkLoginStrength(this.value)">
                    <i class="fas fa-eye-slash" id="togglePwd" onclick="togglePass('password','togglePwd')" style="cursor:pointer;"></i>
                    <?php echo form_error('password', '<div class="error-text">', '</div>'); ?>
                    <ul id="pwdRules" style="list-style:none;margin-top:8px;padding:0;font-size:12px;display:none;">
                        <li id="l-len" style="color:#ccc;"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 8 characters</li>
                        <li id="l-low" style="color:#ccc;"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 lowercase character</li>
                        <li id="l-up"  style="color:#ccc;"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 uppercase character</li>
                        <li id="l-num" style="color:#ccc;"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 number or special character</li>
                    </ul>
                </div>

                <div class="forgot-password">
                    <a href="<?php echo site_url('forgot_password'); ?>">Forgot Password?</a>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="social-login">
                </div>
            </div>
        </div>
    </div>
<script>
function togglePass(fieldId, iconId) {
    var f = document.getElementById(fieldId);
    var i = document.getElementById(iconId);
    if (f.type === 'password') {
        f.type = 'text';
        i.classList.remove('fa-eye-slash');
        i.classList.add('fa-eye');
    } else {
        f.type = 'password';
        i.classList.remove('fa-eye');
        i.classList.add('fa-eye-slash');
    }
}

function checkLoginStrength(val) {
    var list = document.getElementById('pwdRules');
    list.style.display = val.length > 0 ? 'block' : 'none';
    var rules = {
        'l-len': val.length >= 8,
        'l-low': /[a-z]/.test(val),
        'l-up':  /[A-Z]/.test(val),
        'l-num': /[0-9!@#$%^&*()\-_=+\[\]{};':",.<>?\/\\|`~]/.test(val)
    };
    for (var id in rules) {
        var el = document.getElementById(id);
        var icon = el.querySelector('i');
        if (rules[id]) {
            el.style.color = '#2ecc71';
            icon.className = 'fas fa-check-circle';
            icon.style.fontSize = '10px';
        } else {
            el.style.color = '#ccc';
            icon.className = 'fas fa-circle';
            icon.style.fontSize = '7px';
        }
        icon.style.marginRight = '6px';
    }
}
</script>
</body>
</html>
