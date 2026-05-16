<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Room - Belle's Hotel Reservation</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h2><i class="fas fa-edit"></i> Edit Room</h2>
            </div>

            <form action="<?php echo site_url('dashboard/edit_room/'.$room->id); ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Room Number</label>
                    <input type="text" name="room_number" value="<?php echo $room->room_number; ?>" required>
                </div>

                <div class="form-group">
                    <label>Room Type</label>
                    <select name="room_type" required>
                        <option value="Standard Room" <?php echo ($room->room_type == 'Standard Room') ? 'selected' : ''; ?>>Standard Room</option>
                        <option value="Deluxe Room" <?php echo ($room->room_type == 'Deluxe Room') ? 'selected' : ''; ?>>Deluxe Room</option>
                        <option value="Double Room" <?php echo ($room->room_type == 'Double Room') ? 'selected' : ''; ?>>Double Room</option>
                        <option value="Suite Room" <?php echo ($room->room_type == 'Suite Room') ? 'selected' : ''; ?>>Suite Room</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Price per Night (₱)</label>
                    <input type="number" name="price" step="0.01" value="<?php echo $room->price; ?>" required>
                </div>

                <div class="form-group">
                    <label>Capacity (Number of People)</label>
                    <input type="number" name="capacity" value="<?php echo $room->capacity; ?>" required>
                </div>

                <div class="form-group">
                    <label>Features</label>
                    <textarea name="features" rows="3" required><?php echo $room->features; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Room Image</label>
                    <input type="file" name="image_file" id="image_file" accept="image/*" onchange="previewFile(this)" style="width:100%;padding:10px;border:1px solid #e0e0e0;border-radius:5px;font-size:13px;">
                    <div id="previewBox" style="margin-top:10px;">
                       <img id="imgPreview"
     src="<?php echo base_url('uploads/rooms/' . $room->image_url); ?>"
     alt="Preview">
                    </div>
                    <input type="hidden" id="image_url" name="image_url" value="<?php echo $room->image_url; ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Room</button>
                    <a href="<?php echo site_url('dashboard'); ?>" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>    <script>
    function previewFile(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imgPreview').src = e.target.result;
                document.getElementById('image_url').value = '';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    function previewUrl(url) {
        document.getElementById('imgPreview').src = url || 'https://placehold.co/600x300?text=Invalid+Image';
        document.getElementById('image_file').value = '';
    }
    </script>
</body>
</html>
