<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Belle's Hotel Reservation</title>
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
            min-height: 550px;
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
            margin-bottom: 18px;
            position: relative;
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

        .form-group input::placeholder {
            color: #999;
            font-size: 13px;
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
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 14px;
        }

        .btn-register {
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
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .btn-register:hover {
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

        .welcome-section {
            flex: 1;
            background: linear-gradient(135deg, #0d5f6f 0%, #0a4a56 100%);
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
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            top: -150px;
            right: -150px;
        }

        .welcome-section::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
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

        .btn-login {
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

        .btn-login:hover {
            background: white;
            color: #0d5f6f;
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
            .welcome-section { order: -1; min-height: 160px; padding: 30px 20px; }
            .welcome-content h1 { font-size: 22px; }
            .form-section { padding: 30px 20px; }
            .form-header h2 { font-size: 24px; margin-bottom: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-section">
            <div class="form-header">
                <h2>Registration</h2>
            </div>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-error">
                    <?php echo $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo site_url('auth/register'); ?>" method="post">
                <div class="form-group">
                    <input type="text" name="full_name" placeholder="Username" value="<?php echo set_value('full_name'); ?>" required>
                    <i class="fas fa-user"></i>
                    <?php echo form_error('full_name', '<div class="error-text">', '</div>'); ?>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" value="<?php echo set_value('email'); ?>" required>
                    <i class="fas fa-envelope"></i>
                    <?php echo form_error('email', '<div class="error-text">', '</div>'); ?>
                </div>

                <div class="form-group">
                    <input type="text" name="phone" placeholder="Phone" value="<?php echo set_value('phone'); ?>" required>
                    <i class="fas fa-phone"></i>
                    <?php echo form_error('phone', '<div class="error-text">', '</div>'); ?>
                </div>

                <div class="form-group">
                    <select name="role" required style="width: 100%; padding: 12px 40px 12px 15px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #f8f9fa;">
                        <option value="">Select User Type</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                    <i class="fas fa-user-shield"></i>
                    <?php echo form_error('role', '<div class="error-text">', '</div>'); ?>
                </div>

                <div class="form-group">
                    <input type="password" id="password" name="password" placeholder="Password" required oninput="checkStrength(this.value)">
                    <i class="fas fa-eye-slash" id="togglePwd" onclick="togglePass('password','togglePwd')" style="cursor:pointer;"></i>
                    <?php echo form_error('password', '<div class="error-text">', '</div>'); ?>
                    <ul id="pwdRules" style="list-style:none;margin-top:8px;padding:0;font-size:12px;">
                        <li id="r-len"  style="color:#ccc;"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 8 characters</li>
                        <li id="r-low"  style="color:#ccc;"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 lowercase letter</li>
                        <li id="r-up"   style="color:#ccc;"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 uppercase letter</li>
                        <li id="r-num"  style="color:#ccc;"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 number or special character</li>
                    </ul>
                </div>
                <div class="form-group">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                    <i class="fas fa-eye-slash" id="toggleCpwd" onclick="togglePass('confirm_password','toggleCpwd')" style="cursor:pointer;"></i>
                    <?php echo form_error('confirm_password', '<div class="error-text">', '</div>'); ?>
                </div>

                <button type="submit" class="btn-register">Register</button>
            </form>

            <div class="social-login">
                <div class="social-icons">
                </div>
            </div>
        </div>

        <div class="welcome-section">
            <div class="welcome-content">
                <h1>Welcome Back!</h1>
                <p>Already have an Account</p>
                <a href="<?php echo site_url('auth/login'); ?>" class="btn-login">Login</a>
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

function checkStrength(val) {
    var rules = {
        'r-len': val.length >= 8,
        'r-low': /[a-z]/.test(val),
        'r-up':  /[A-Z]/.test(val),
        'r-num': /[0-9!@#$%^&*()\-_=+\[\]{};':",.<>?\/\\|`~]/.test(val)
    };
    for (var id in rules) {
        var el = document.getElementById(id);
        el.style.color = rules[id] ? '#2ecc71' : '#ccc';
        el.querySelector('i').className = rules[id]
            ? 'fas fa-check-circle' : 'fas fa-circle';
        el.querySelector('i').style.fontSize = rules[id] ? '10px' : '7px';
        el.querySelector('i').style.marginRight = '6px';
    }
}

document.getElementById('password').addEventListener('input', function() {
    var val = this.value;
    var bar = document.getElementById('strengthBar');
    var fill = document.getElementById('strengthFill');
    var text = document.getElementById('strengthText');
    if (!val) { bar.style.display='none'; text.textContent=''; return; }
    bar.style.display = 'block';
    var score = 0;
    if (val.length >= 8)  score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    var levels = [
        { w:'25%',  color:'#e74c3c', label:'Weak' },
        { w:'50%',  color:'#e67e22', label:'Fair' },
        { w:'75%',  color:'#f1c40f', label:'Good' },
        { w:'100%', color:'#2ecc71', label:'Strong' }
    ];
    var l = levels[score > 0 ? score - 1 : 0];
    fill.style.width = l.w;
    fill.style.background = l.color;
    text.style.color = l.color;
    text.textContent = l.label;
});
</script>
</body>
</html>
            </div>
        </div>
    </div>
</body>
</html>
