**list_التوصيلات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التوصيلات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-emerald-600 {
            background-color: #0d9488;
        }
        .text-teal-500 {
            color: #0097a7;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <div class="container mx-auto p-4 mt-4">
        <div class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-white mr-2">مرحباً, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="text-teal-500 hover:text-white">تسجيل الخروج</a>
            </div>
        </div>
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-white text-3xl">التوصيلات</h1>
            <a href="create_التوصيلات.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="bg-gray-200 rounded w-full py-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-200" placeholder="بحث...">
            <button id="search-btn" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr>
                    <th class="border border-gray-200 p-2">الرقم</th>
                    <th class="border border-gray-200 p-2">العنوان</th>
                    <th class="border border-gray-200 p-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be fetched here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const recordsTbody = document.getElementById('records');

        searchBtn.addEventListener('click', () => {
            const searchQuery = searchInput.value.trim();
            fetch('../backend/التوصيلات.php?search=' + searchQuery)
                .then(response => response.json())
                .then(data => {
                    recordsTbody.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-200 p-2">${record.id}</td>
                            <td class="border border-gray-200 p-2">${record.address}</td>
                            <td class="border border-gray-200 p-2">
                                <a href="edit_التوصيلات.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        recordsTbody.appendChild(row);
                    });
                })
                .catch(error => console.error(error));
        });

        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا السجل؟')) {
                fetch('../backend/التوصيلات.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف السجل بنجاح');
                        window.location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف السجل');
                    }
                })
                .catch(error => console.error(error));
            }
        }

        fetch('../backend/التوصيلات.php')
            .then(response => response.json())
            .then(data => {
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border border-gray-200 p-2">${record.id}</td>
                        <td class="border border-gray-200 p-2">${record.address}</td>
                        <td class="border border-gray-200 p-2">
                            <a href="edit_التوصيلات.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                            <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    recordsTbody.appendChild(row);
                });
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>

**backend/التوصيلات.php**

<?php
// Database connection
$conn = mysqli_connect('localhost', 'username', 'password', 'database');

// Search query
$search = $_GET['search'] ?? '';

// Fetch records
$query = "SELECT * FROM توصيلات";
if ($search) {
    $query .= " WHERE address LIKE '%$search%'";
}
$result = mysqli_query($conn, $query);

// Return records as JSON
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data);

// Delete record
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_POST['id'];
    $query = "DELETE FROM توصيلات WHERE id = '$id'";
    mysqli_query($conn, $query);
    echo json_encode(['success' => true]);
}
?>