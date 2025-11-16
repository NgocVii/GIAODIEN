<?php
// Tệp: index.php (Phong cách Hồng Pastel & Mềm mại)
session_start();

$is_logged_in = $_SESSION['logged_in'] ?? false;
$user_name = $_SESSION['user_name'] ?? 'Khách';
$message = '';

if (!isset($_SESSION['purchase_history'])) {
    $_SESSION['purchase_history'] = [];
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'login_success') {
        $message = "Đăng nhập thành công! Chào mừng trở lại, " . htmlspecialchars($user_name) . ".";
    } elseif ($_GET['status'] === 'logout_success') {
        $message = "Bạn đã đăng xuất thành công.";
    }
}

// --- Dữ liệu giả định cho Vé (Hãy thay thế các URL ảnh này!) ---
$tickets = [
    1 => ['name' => 'Vé Thường', 'price' => 100000, 'desc' => 'Vé vào cửa cơ bản, không bao gồm ưu tiên và khu vực đặc biệt. Thích hợp cho những ai muốn trải nghiệm sự kiện với chi phí thấp nhất.', 'image' => 'https://images.unsplash.com/photo-1517457210927-f50e7f78191e?w=800&q=80'],
    2 => ['name' => 'Vé VIP', 'price' => 500000, 'desc' => 'Ưu tiên vào cửa nhanh, khu vực xem riêng tư, quà tặng độc quyền và một đồ uống miễn phí. Nâng tầm trải nghiệm của bạn với những đặc quyền cao cấp.', 'image' => 'https://images.unsplash.com/photo-1543310452-94458f35c82e?w=800&q=80'],
    3 => ['name' => 'Vé Siêu VIP', 'price' => 1000000, 'desc' => 'Ưu tiên đặc biệt hàng đầu, gặp mặt nghệ sĩ (tùy sự kiện), lounge riêng sang trọng, đồ ăn nhẹ và đồ uống không giới hạn. Trải nghiệm đẳng cấp nhất.', 'image' => 'https://images.unsplash.com/photo-1534433621450-cb9285093551?w=800&q=80'],
    4 => ['name' => 'Vé Early Bird', 'price' => 75000, 'desc' => 'Vé giảm giá cho những người đăng ký sớm nhất, số lượng có hạn. Nhanh tay để nhận ưu đãi tốt nhất!', 'image' => 'https://images.unsplash.com/photo-1527357745701-94944d189b7b?w=800&q=80'],
];

$ticket_detail_id = $_GET['view_ticket'] ?? null;
$selected_ticket = $tickets[$ticket_detail_id] ?? null;
$show_history = isset($_GET['history']);

// Xử lý Mua vé
if (isset($_POST['buy_ticket']) && $is_logged_in) {
    $buy_id = $_POST['ticket_id'] ?? null;
    $bought_ticket = $tickets[$buy_id] ?? null;

    if ($bought_ticket) {
        $purchase_item = [
            'id' => uniqid(),
            'ticket_name' => $bought_ticket['name'],
            'price' => $bought_ticket['price'],
            'date' => date('Y-m-d H:i:s')
        ];
        $_SESSION['purchase_history'][] = $purchase_item;
        
        $message = "🎉 Bạn đã mua thành công " . $bought_ticket['name'] . " với giá " . number_format($bought_ticket['price']) . " VNĐ!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Đặt vé Sự kiện</title>
    <style>
        :root {
            /* MÀU HỒNG PASTEL */
            --primary-color: #f7a8b8; /* Hồng Pastel Đậm (Chính) */
            --secondary-color: #fff0f5; /* Nền: Hồng Rất Nhạt (Lavender Blush) */
            --text-color: #4a4a4a; /* Màu chữ Xám đậm */
            --success-color: #69a37a; /* Xanh Lá Mềm cho Mua */
            --danger-color: #e57373; /* Đỏ Mềm cho Đăng xuất */
            --info-color: #90a4ae; /* Xám Xanh Mềm cho Lịch sử */
            --card-bg: white;
            --card-shadow: rgba(0, 0, 0, 0.08);
            --border-radius-large: 15px; /* Bo góc lớn */
            --border-radius-small: 8px; /* Bo góc nhỏ cho nút */
        }

        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            margin: 0; 
            background-color: var(--secondary-color); 
            padding-top: 70px;
            color: var(--text-color);
        }
        .container { 
            max-width: 1200px; 
            margin: 20px auto; 
            background: var(--card-bg); 
            padding: 30px; 
            border-radius: var(--border-radius-large); 
            box-shadow: 0 10px 30px var(--card-shadow);
        }

        /* --- Header & Navigation --- */
        .header { 
            background-color: var(--primary-color); 
            color: white; 
            padding: 15px 30px; 
            position: fixed; 
            top: 0; left: 0; right: 0; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 8px var(--card-shadow);
            z-index: 100; 
            border-bottom-left-radius: var(--border-radius-large);
            border-bottom-right-radius: var(--border-radius-large);
        }
        .header h1 { 
            margin: 0; 
            font-size: 26px; 
            font-weight: 600; 
        }
        .nav-links a, .btn { 
            padding: 10px 15px; 
            border: none; 
            border-radius: var(--border-radius-small); 
            cursor: pointer; 
            color: white; 
            text-decoration: none; 
            display: inline-block; 
            margin-left: 10px;
            transition: background-color 0.3s, transform 0.1s;
            font-weight: 500;
        }
        .btn-success { background-color: var(--success-color); }
        .btn-danger { background-color: var(--danger-color); }
        .btn-info { background-color: var(--info-color); } 
        .btn-detail { background-color: var(--primary-color); } 
        .btn:hover { 
            filter: brightness(1.05); 
            transform: translateY(-2px); 
        }

        /* --- Message --- */
        .message { 
            padding: 15px; 
            margin-bottom: 30px; 
            border-radius: var(--border-radius-small); 
            background-color: #e6ffed; 
            color: #38761d; 
            border: 1px solid #9cc9a4; 
            font-weight: 600;
        }
        
        /* --- Ticket Grid Layout --- */
        .ticket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); 
            gap: 30px; 
            margin-top: 25px;
        }

        /* --- Individual Ticket Card --- */
        .ticket-card { 
            background-color: var(--card-bg); 
            border-radius: var(--border-radius-large); 
            overflow: hidden; 
            box-shadow: 0 4px 15px var(--card-shadow); 
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out; 
            display: flex; 
            flex-direction: column;
        }
        .ticket-card:hover { 
            transform: translateY(-8px); 
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15); 
        }
        .ticket-card img {
            width: 100%;
            height: 220px; 
            object-fit: cover; 
            display: block;
        }
        .ticket-content {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1; 
            justify-content: space-between; 
        }
        .ticket-card h3 { 
            margin-top: 0; 
            color: var(--primary-color); 
            font-size: 22px;
            margin-bottom: 10px;
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 10px;
        }
        .ticket-card p.price {
            font-size: 1.3em; 
            font-weight: 700; 
            color: var(--success-color);
            margin: 15px 0;
        }


        /* --- Detail Box (2 Cột) --- */
        .detail-box-wrapper {
            background-color: var(--card-bg);
            border-radius: var(--border-radius-large); 
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-top: 25px;
            display: flex; 
            flex-wrap: wrap; 
        }
        .detail-image-col {
            flex: 0 0 40%; 
            max-width: 40%;
        }
        .detail-image-col img {
            width: 100%;
            height: 100%; 
            min-height: 350px; 
            object-fit: cover;
            display: block;
        }
        .detail-content-col {
            flex: 0 0 60%; 
            max-width: 60%;
            padding: 30px; 
        }

        /* Responsive */
        @media (max-width: 800px) {
            .detail-box-wrapper {
                flex-direction: column;
            }
            .detail-image-col, .detail-content-col {
                flex: 0 0 100%;
                max-width: 100%;
            }
            .detail-image-col img {
                min-height: 250px;
            }
        }
        /* --- Các style nội dung chi tiết --- */
        .detail-content-col h2 {
            color: var(--primary-color);
            font-size: 30px;
            margin-top: 0;
            border-bottom: none; /* Bỏ gạch chân dưới h2 */
            padding-bottom: 0;
            margin-bottom: 30px;
        }
        .detail-content-col p {
            font-size: 1.1em;
            margin-bottom: 15px;
        }
        .detail-content-col strong {
            color: var(--text-color);
            font-weight: 600;
        }

        /* --- History Table --- */
        .history-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 25px; 
            box-shadow: 0 2px 8px var(--card-shadow);
            border-radius: var(--border-radius-large);
            overflow: hidden;
        }
        .history-table th, .history-table td { 
            border: none;
            padding: 15px; 
            text-align: left; 
        }
        .history-table th { 
            background-color: var(--primary-color); 
            color: white; 
            font-weight: 600;
        }
        .history-table tr:nth-child(even) {
            background-color: #fffafa; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🌸 Hệ thống Đặt vé</h1>
        <div class="nav-links">
            <?php if ($is_logged_in): ?>
                <span style="margin-right: 15px; font-weight: 600;">Xin chào, <?= htmlspecialchars($user_name) ?></span>
                <a href="?history=1" class="btn btn-info">📜 Lịch sử mua vé</a> 
                <a href="logout.php" class="btn btn-danger">Đăng xuất</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-success">🔑 Đăng nhập</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <?php if ($show_history && $is_logged_in): ?>
            <h2>📜 Lịch Sử Mua Vé</h2>
            <?php if (!empty($_SESSION['purchase_history'])): ?>
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Tên vé</th>
                            <th>Giá tiền</th>
                            <th>Thời gian</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $history = array_reverse($_SESSION['purchase_history']); 
                        foreach ($history as $item): 
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($item['ticket_name']) ?></td>
                            <td><?= number_format($item['price']) ?> VNĐ</td>
                            <td><?= date('H:i:s d/m/Y', strtotime($item['date'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Bạn chưa mua vé nào.</p>
            <?php endif; ?>
            <p style="margin-top: 25px;"><a href="index.php" style="color: var(--primary-color);">← Quay lại danh sách vé</a></p>


        <?php elseif ($selected_ticket): ?>
            <h2>Chi Tiết Vé</h2>
            <div class="detail-box-wrapper">
                
                <div class="detail-image-col">
                    <?php if (isset($selected_ticket['image'])): ?>
                        <img src="<?= htmlspecialchars($selected_ticket['image']) ?>" alt="<?= htmlspecialchars($selected_ticket['name']) ?>">
                    <?php endif; ?>
                </div>

                <div class="detail-content-col">
                    <h2 style="font-size: 2.2em; border: none; padding: 0; margin-bottom: 30px;">
                        <?= htmlspecialchars($selected_ticket['name']) ?>
                    </h2>
                    
                    <p style="font-size: 1.3em;">
                        <strong>Giá:</strong> 
                        <span style="color: var(--success-color); font-weight: bold;"><?= number_format($selected_ticket['price']) ?> VNĐ</span>
                    </p>
                    
                    <p><strong>Mô tả:</strong></p>
                    <p style="line-height: 1.6;"><?= nl2br(htmlspecialchars($selected_ticket['desc'])) ?></p>

                    <?php if ($is_logged_in): ?>
                        <form method="post" action="index.php?view_ticket=<?= $ticket_detail_id ?>" style="margin-top: 40px;">
                            <input type="hidden" name="ticket_id" value="<?= $ticket_detail_id ?>">
                            <button type="submit" name="buy_ticket" class="btn btn-success" style="padding: 15px 40px; font-size: 1.2em;">
                                💰 Mua Ngay
                            </button>
                        </form>
                    <?php else: ?>
                        <p style="color: var(--danger-color); margin-top: 40px; font-weight: bold;">Vui lòng <a href="login.php" style="color: var(--danger-color); text-decoration: underline;">đăng nhập</a> để mua vé.</p>
                    <?php endif; ?>
                </div>
            </div>
            <p style="margin-top: 25px;"><a href="index.php" style="color: var(--primary-color);">← Quay lại danh sách vé</a></p>

        <?php else: ?>
            <h2>🎟️ Các Loại Vé Hiện Có</h2>
            <div class="ticket-grid"> 
                <?php foreach ($tickets as $id => $ticket): ?>
                    <div class="ticket-card">
                        <img src="<?= htmlspecialchars($ticket['image']) ?>" alt="<?= htmlspecialchars($ticket['name']) ?>">
                        <div class="ticket-content">
                            <h3><?= htmlspecialchars($ticket['name']) ?></h3>
                            <p class="price">
                                <?= number_format($ticket['price']) ?> VNĐ
                            </p>
                            <a href="?view_ticket=<?= $id ?>" class="btn btn-detail">
                                Xem Chi Tiết & Mua →
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>