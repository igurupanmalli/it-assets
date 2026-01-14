<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Asset Manager</title>
    <link rel="stylesheet" href="styles/dashboard.css">
</head>
<body>

    <div class="sidebar">
        <h2>IT ASSET MGR</h2>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="add-asset.php">Add New Asset</a>
            <a href="#">Manage Users</a>
            <a href="#">Auditor Reports</a>
            <a href="logout.php" style="margin-top: 50px; color: #e74c3c;">Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <h1>IT Asset Inventory</h1>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Tag</th>
                        <th>Category</th>
                        <th>Model</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Branch</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>ASSET-001</td>
                        <td>Laptop</td>
                        <td>HP EliteBook</td>
                        <td>In Use</td>
                        <td>Kamal Perera</td>
                        <td>Colombo</td>
                    </tr>
                    <tr>
                        <td>ASSET-002</td>
                        <td>Monitor</td>
                        <td>Dell 24"</td>
                        <td>Available</td>
                        <td>-</td>
                        <td>Kandy</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>