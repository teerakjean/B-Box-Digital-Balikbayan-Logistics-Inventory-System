<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
$role = $_SESSION['user_type'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>B-Box Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-blue-900">B-BOX LOGISTICS</h1>
        <div class="flex items-center gap-4">
            <span class="text-sm text-gray-600">Logged in as: <b><?php echo $role; ?></b></span>
            <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">Logout</a>
        </div>
    </nav>

    <div class="container mx-auto py-10 px-4">
        
        <?php if ($role == 'Customer'): ?>
            <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <a href="send.php" class="bg-white p-10 rounded-2xl shadow-lg border-t-4 border-blue-600 text-center hover:scale-105 transition">
                    <i class="fas fa-paper-plane text-4xl text-blue-600 mb-4"></i>
                    <h3 class="text-2xl font-bold">Send a Box</h3>
                    <p class="text-gray-500">Ship items to your family.</p>
                </a>

                <a href="receive.php" class="bg-white p-10 rounded-2xl shadow-lg border-t-4 border-yellow-500 text-center hover:scale-105 transition">
                    <i class="fas fa-box-open text-4xl text-yellow-500 mb-4"></i>
                    <h3 class="text-2xl font-bold">Receive / Track</h3>
                    <p class="text-gray-500">Check arriving packages.</p>
                </a>
            </div>

        <?php elseif ($role == 'Admin'): ?>
            <div class="bg-white p-8 rounded-2xl shadow-lg">
                <h2 class="text-2xl font-bold mb-6 text-gray-800">Admin Management Panel</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="view_all_shipments.php" class="p-4 bg-blue-50 rounded-lg border border-blue-100 hover:bg-blue-100 transition">
    <h4 class="font-bold text-blue-800">Total Shipments</h4>
    <p class="text-3xl font-black">View All</p>
</a>

<a href="manage_forwarders.php" class="p-4 bg-green-50 rounded-lg border border-green-100 hover:bg-green-100 transition">
    <h4 class="font-bold text-green-800">Logistics Partners</h4>
    <p class="text-3xl font-black">Manage J&T/Flash</p>
</a>
                    <a href="admin_tracking.php" class="p-4 bg-gray-800 text-white rounded-lg text-center hover:bg-black">
                        Manage Deliveries & Dates
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div>  
</body>
</html>