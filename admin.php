<?php
session_start();
include 'db.php';

/*--
if (!isset($_SESSION['admin_logged_in'])) {
   header("Location: index.php"); // Kicks you out if not logged in
  exit();
}--*/


// A. ADD PRODUCT
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO products (name, price, category, stock, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsss", $name, $price, $category, $stock, $image);
    $stmt->execute();
    header("Location: admin.php"); // Refresh
}

// B. UPDATE PRODUCT (Price & Stock)
if (isset($_POST['update_product'])) {
    $id = $_POST['prod_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    
    $stmt = $conn->prepare("UPDATE products SET name=?, price=?, stock=? WHERE id=?");
    $stmt->bind_param("sdii", $name, $price, $stock, $id);
    $stmt->execute();
    header("Location: admin.php");
}

// C. DELETE PRODUCT
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: admin.php");
}

// D. UPDATE ORDER STATUS (Make sure this block is present!)
if (isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    // Prepare the update statement
    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $order_id);
    
    if($stmt->execute()) {
        // Success: Refresh the page to see changes
        header("Location: admin.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; margin: 0; display: flex; }
        
        /* Sidebar */
        .sidebar { width: 250px; background: #333; color: white; height: 100vh; position: fixed; padding: 20px; }
        .sidebar h2 { color: #00f2ea; text-align: center; margin-bottom: 40px; }
        .nav-link { display: block; color: #ccc; padding: 15px; text-decoration: none; border-bottom: 1px solid #444; }
        .nav-link:hover, .nav-link.active { background: #444; color: white; border-left: 4px solid #00f2ea; }

        /* Main Content */
        .main-content { margin-left: 290px; padding: 40px; width: 100%; }
        
        /* Tables */
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 30px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #00f2ea; color: #000; }
        
        /* Forms */
        .form-box { background: white; padding: 20px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-radius: 8px; }
        input, select { padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; width: 100%; box-sizing: border-box; }
        button { padding: 10px 20px; background: #333; color: white; border: none; cursor: pointer; border-radius: 4px; }
        button:hover { background: #000; }
        .btn-delete { background: #ff4444; color: white; text-decoration: none; padding: 5px 10px; border-radius: 4px; font-size: 0.8rem; }
        .status-badge { padding: 5px 10px; border-radius: 15px; font-size: 0.8rem; font-weight: bold; }
        
        /* Status Colors */
        .Pending { background: #fff3cd; color: #856404; }
        .Shipped { background: #d1ecf1; color: #0c5460; }
        .Delivered { background: #d4edda; color: #155724; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="#products" class="nav-link" onclick="showSection('products')"><i class="fas fa-box"></i> Manage Products</a>
        <a href="#orders" class="nav-link" onclick="showSection('orders')"><i class="fas fa-shopping-cart"></i> Manage Orders</a>
        <a href="index.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        
        <div id="section-products">
            <h1>Product Management</h1>
            
            <div class="form-box">
                <h3>Add New Product</h3>
                <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;">
                    <input type="text" name="name" placeholder="Product Name" required>
                    <input type="text" name="category" placeholder="Category (Mobile, Audio...)" required>
                    <input type="number" name="price" placeholder="Price" required>
                    <input type="number" name="stock" placeholder="Stock Qty" required>
                    <input type="text" name="image" placeholder="Image URL" required>
                    <button type="submit" name="add_product" style="grid-column: span 3; background: #00f2ea; color: black;">Add Product</button>
                </form>
            </div>

            <h3>Current Inventory</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th> <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
                    while($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <form method="POST">
                            <td><?php echo $row['id']; ?></td>
                            <td><input type="text" name="name" value="<?php echo $row['name']; ?>"></td>
                            <td><input type="number" name="price" value="<?php echo $row['price']; ?>"></td>
                            <td><input type="number" name="stock" value="<?php echo $row['stock']; ?>" style="width: 60px;"></td>
                            <td>
                                <input type="hidden" name="prod_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="update_product" style="background: #28a745; padding: 5px 10px; font-size: 0.8rem;">Update</button>
                                <a href="admin.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this?')">Delete</a>
                            </td>
                        </form>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div id="section-orders" style="display: none;">
            <h1>Customer Orders</h1>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Current Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $orders = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
                    while($ord = $orders->fetch_assoc()):
                    ?>
                    <tr>
                        <td>#<?php echo $ord['id']; ?></td>
                        <td><?php echo $ord['customer_email']; ?></td>
                        <td>₹<?php echo $ord['total_amount']; ?></td>
                        <td><?php echo date('M d, Y', strtotime($ord['order_date'])); ?></td>
                        <td>
                            <span class="status-badge <?php echo $ord['status']; ?>">
                                <?php echo $ord['status']; ?>
                            </span>
                       <td>
    <form method="POST" action="admin.php" style="display: flex; gap: 5px;">
        
        <input type="hidden" name="order_id" value="<?php echo $ord['id']; ?>">
        
        <select name="status" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
            <option value="Pending" <?php if($ord['status']=='Pending') echo 'selected'; ?>>Pending</option>
            <option value="Shipped" <?php if($ord['status']=='Shipped') echo 'selected'; ?>>Shipped</option>
            <option value="Delivered" <?php if($ord['status']=='Delivered') echo 'selected'; ?>>Delivered</option>
            <option value="Cancelled" <?php if($ord['status']=='Cancelled') echo 'selected'; ?>>Cancelled</option>
        </select>
        
        <button type="submit" name="update_order" style="
            background: #28a745; 
            color: white; 
            border: none; 
            padding: 5px 10px; 
            cursor: pointer; 
            border-radius: 4px;">
            Save
        </button>
    </form>
</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

    <script>
        function showSection(id) {
            document.getElementById('section-products').style.display = 'none';
            document.getElementById('section-orders').style.display = 'none';
            document.getElementById('section-' + id).style.display = 'block';
        }
    </script>
</body>
</html>