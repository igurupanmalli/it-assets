<?php require 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Asset - IT Asset Manager</title>
    <link rel="stylesheet" href="styles/dashboard.css">
</head>
<body>

    <div class="sidebar">
        <h2>IT ASSET MGR</h2>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="add-asset.php" class="active">Add New Asset</a>
            <a href="#">Manage Users</a>
            <a href="#">Auditor Reports</a>
            <a href="logout.php" style="margin-top: 50px; color: #e74c3c;">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <h1>Add New IT Asset</h1>
        
        <div class="card" style="max-width: 700px;">
            <form action="save-asset.php" method="POST">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Asset Tag (Unique ID)</label>
                    <input type="text" name="asset_tag" placeholder="e.g. IT-LAP-001" required 
                           style="width: 100%; padding: 10px; margin-top: 5px;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Category</label>
                    <select name="category" style="width: 100%; padding: 10px; margin-top: 5px;">
                        <option value="Laptop">Laptop</option>
                        <option value="Desktop">Desktop</option>
                        <option value="Monitor">Monitor</option>
                        <option value="Router">Router</option>
                        <option value="Tab">Tab</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Model & Serial Number</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" name="model" placeholder="Model (e.g. Dell G15)" style="flex: 1; padding: 10px;">
                        <input type="text" name="serial" placeholder="Serial No" style="flex: 1; padding: 10px;">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Initial Status</label>
                    <select name="status" style="width: 100%; padding: 10px; margin-top: 5px;">
                        <option value="1">Available</option>
                        <option value="2">In Use</option>
                        <option value="3">Under Maintenance</option>
                    </select>
                </div>

                <button type="submit" class="btn" 
                        style="background: #3498db; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer;">
                    Save Asset to Inventory
                </button>
            </form>
        </div>
    </div>

</body>
</html>