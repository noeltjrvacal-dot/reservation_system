<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Belle's Hotel Reservation</title>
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
        .form-group i { position: absolute; right: 15px; top: 38px; color: #999; font-size: 14px; }
        .btn { width: 100%; padding: 14px; background: linear-gradient(135deg, #00d4ff 0%, #00b8d4 100%); color: white; border: none; border-radius: 25px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; margin-bottom: 15px; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(0,212,255,0.4); }
        .back-link { text-align: center; font-size: 13px; color: #888; }
        .back-link a { color: #00d4ff; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-error   { background: #fee; color: #c33; border: 1px solid #fcc; }
        .alert-success { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }
        .reset-link-box { background: #f0f9ff; border: 1px solid #00d4ff; border-radius: 8px; padding: 14px; margin-bottom: 15px; font-size: 13px; color: #333; word-break: break-all; }
        .reset-link-box a { color: #00b8d4; font-weight: 600; }
    </style>
</head>
<body>
<div class="card">
    <h2><i class="fas fa-lock" style="color:#00d4ff;margin-right:8px;"></i>Forgot Password</h2>
    <p>Enter your email and we'll generate a reset link for you.</p>

    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
        <?php $token = $this->session->flashdata('reset_token'); ?>
        <?php if($token): ?>
        <div class="reset-link-box">
            <i class="fas fa-link" style="color:#00d4ff;"></i> Your reset link:<br>
            <a href="<?php echo site_url('reset_password/'.$token); ?>">
                <?php echo site_url('reset_password/'.$token); ?>
            </a>
        </div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="<?php echo site_url('forgot_password'); ?>" method="post">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
            <i class="fas fa-envelope"></i>
        </div>
        <button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Generate Reset Link</button>
    </form>

    <div class="back-link">
        <a href="<?php echo site_url('auth/login'); ?>"><i class="fas fa-arrow-left"></i> Back to Login</a>
    </div>
</div>
</body>
</html>
