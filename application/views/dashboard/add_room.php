<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Room - Belle's Hotel Reservation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 800px; margin: 40px auto; padding: 20px; }
        .form-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .form-header { margin-bottom: 30px; }
        .form-header h2 { color: #333; font-size: 24px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: #333; font-weight: 500; margin-bottom: 8px; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 5px; font-size: 14px; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: #2ecc71; }
        .form-actions { display: flex; gap: 10px; margin-top: 30px; }
        .btn { padding: 12px 30px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-primary { background: #2ecc71; color: white; }
        .btn-primary:hover { background: #27ae60; }
        .btn-secondary { background: #95a5a6; color: white; }
        .btn-secondary:hover { background: #7f8c8d; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-error   { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .upload-hint { font-size: 12px; color: #888; margin-top: 6px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-plus-circle"></i> Add New Room</h2>
            </div>

            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $this->session->flashdata('error'); ?></div>
            <?php endif; ?>
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?></div>
            <?php endif; ?>

            <form action="<?php echo site_url('dashboard/add_room'); ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Room Number</label>
                    <input type="text" name="room_number" required placeholder="e.g., 101">
                </div>

                <div class="form-group">
                    <label>Room Type</label>
                    <select name="room_type" required>
                        <option value="">Select Type</option>
                        <option value="Standard Room">Standard Room</option>
                        <option value="Deluxe Room">Deluxe Room</option>
                        <option value="Double Room">Double Room</option>
                        <option value="Suite Room">Suite Room</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Price per Night (₱)</label>
                    <input type="number" name="price" step="0.01" required placeholder="e.g., 2500.00">
                </div>

                <div class="form-group">
                    <label>Capacity (Number of People)</label>
                    <input type="number" name="capacity" required placeholder="e.g., 2">
                </div>

                <div class="form-group">
                    <label>Features</label>
                    <textarea name="features" rows="3" required placeholder="e.g., TV, Free WiFi, with own Comfort Room (CR)"></textarea>
                </div>

                <div class="form-group">
                    <label>Room Image <span style="color:#e74c3c;">*</span></label>
                    <input type="file" name="image_file" id="image_file" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewFile(this)" style="width:100%;padding:10px;border:1px solid #e0e0e0;border-radius:5px;font-size:13px;" required>
                    <div class="upload-hint"><i class="fas fa-info-circle"></i> Accepted: JPG, PNG, GIF, WEBP &mdash; Max 5MB</div>
                    <div id="previewBox" style="margin-top:10px;display:none;">
                        <img id="imgPreview" src="" alt="Preview" style="width:100%;max-height:220px;object-fit:cover;border-radius:8px;border:1px solid #e0e0e0;">
                    </div>
                    <input type="hidden" name="image_url" value="">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Room</button>
                    <a href="<?php echo site_url('dashboard'); ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <script>
    function previewFile(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imgPreview').src = e.target.result;
                document.getElementById('previewBox').style.display = 'block';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
</body>
</html>
