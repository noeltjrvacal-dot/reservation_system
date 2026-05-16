<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #a8e6cf 0%, #dcedc1 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.15); padding: 50px 45px; max-width: 420px; width: 100%; }
        .card h2 { color: #333; font-size: 26px; font-weight: 600; margin-bottom: 8px; }
        .card p { color: #888; font-size: 14px; margin-bottom: 30px; }
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label { display: block; color: #666; font-size: 13px; margin-bottom: 8px; font-weight: 500; }
        .form-group input { width: 100%; padding: 12px 40px 12px 15px; border: 1px solid #e0e0e0; border-radius: 8px; font-size: 14px; background: #f8f9fa; transition: all 0.3s; }
        .form-group input:focus { outline: none; border-color: #00d4ff; background: white; box-shadow: 0 0 0 3px rgba(0,212,255,0.1); }
        .form-group i.icon { position: absolute; right: 15px; top: 38px; color: #999; font-size: 14px; cursor: pointer; }
        .btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #00d4ff 0%, #00b8d4 100%); color: white; border: none; border-radius: 25px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-bottom: 15px; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(0,212,255,0.4); }
        .back-link { text-align: center; font-size: 13px; color: #888; }
        .back-link a { color: #00d4ff; text-decoration: none; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #fee; color: #c33; border: 1px solid #fcc; }
        .error-text { color: #c33; font-size: 12px; margin-top: 5px; }
        ul.pwd-rules { list-style: none; margin-top: 8px; padding: 0; font-size: 12px; }
        ul.pwd-rules li { color: #ccc; margin-bottom: 3px; }
    </style>
</head>
<body>
<div class="card">
    <h2><i class="fas fa-key" style="color:#00d4ff;margin-right:8px;"></i>Reset Password</h2>
    <p>Resetting password for <strong><?php echo htmlspecialchars($email); ?></strong></p>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <form action="<?php echo site_url('reset_password/'.$token); ?>" method="post">
        <div class="form-group">
            <label>New Password</label>
            <input type="password" id="password" name="password" placeholder="New password" required minlength="8" oninput="checkStrength(this.value)">
            <i class="fas fa-eye-slash icon" id="togglePwd" onclick="togglePass('password','togglePwd')"></i>
            <?php echo form_error('password', '<div class="error-text">', '</div>'); ?>
            <ul class="pwd-rules" id="pwdRules">
                <li id="r-len"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 8 characters</li>
                <li id="r-low"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 lowercase character</li>
                <li id="r-up" ><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 uppercase character</li>
                <li id="r-num"><i class="fas fa-circle" style="font-size:7px;margin-right:6px;"></i>At least 1 number or special character</li>
            </ul>
        </div>
        <div class="form-group">
            <label>Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
            <i class="fas fa-eye-slash icon" id="toggleCpwd" onclick="togglePass('confirm_password','toggleCpwd')"></i>
            <?php echo form_error('confirm_password', '<div class="error-text">', '</div>'); ?>
        </div>
        <button type="submit" class="btn"><i class="fas fa-save"></i> Reset Password</button>
    </form>

    <div class="back-link">
        <a href="<?php echo site_url('auth/login'); ?>"><i class="fas fa-arrow-left"></i> Back to Login</a>
    </div>
</div>
<script>
function togglePass(fieldId, iconId) {
    var f = document.getElementById(fieldId);
    var i = document.getElementById(iconId);
    if (f.type === 'password') { f.type = 'text'; i.classList.replace('fa-eye-slash','fa-eye'); }
    else { f.type = 'password'; i.classList.replace('fa-eye','fa-eye-slash'); }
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
        var icon = el.querySelector('i');
        el.style.color = rules[id] ? '#2ecc71' : '#ccc';
        icon.className = rules[id] ? 'fas fa-check-circle' : 'fas fa-circle';
        icon.style.fontSize = rules[id] ? '10px' : '7px';
        icon.style.marginRight = '6px';
    }
}
</script>
</body>
</html>
