<?php
session_start();

// Set UTF-8 header for all responses
header('Content-Type: text/html; charset=utf-8');

function connectDB()
{
    $servername = "localhost";
    $username   = "root";
    $password   = "";
    $dbname     = "hippie";
    try {
        $conn = new PDO(
            "mysql:host=$servername;dbname=$dbname;charset=utf8mb4",
            $username,
            $password
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Explicitly set connection charset
        $conn->exec("SET NAMES utf8mb4");
        $conn->exec("SET CHARACTER SET utf8mb4");
        return $conn;
    } catch (PDOException $e) {
        die("Lỗi kết nối CSDL: " . htmlspecialchars($e->getMessage()));
    }
}

function runQuery($query, $conn, $params = [])
{
    $stmt = $conn->prepare($query);
    $stmt->setFetchMode(PDO::FETCH_ASSOC);
    $stmt->execute($params);
    return $stmt;
}

function formatPrice($price)
{
    return number_format($price, 0, '', '.') . '₫';
}

function calcDiscount($giadexuat, $giathapnhat)
{
    if ($giadexuat > 0 && $giadexuat > $giathapnhat) {
        return round((1 - $giathapnhat / $giadexuat) * 100);
    }
    return 0;
}

function isLoggedIn()
{
    return isset($_SESSION["username"]);
}

function isAdmin()
{
    return isset($_SESSION["vaitro"]) && $_SESSION["vaitro"] === "admin";
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function requireAdmin()
{
    requireLogin();
    if (!isAdmin()) {
        header("Location: index.php");
        exit();
    }
}

/* ========== CART FUNCTIONS ========== */

function getCartCount()
{
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) return 0;
    return array_sum($_SESSION['cart']);
}

function addToCart($mapb, $qty = 1)
{
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$mapb])) {
        $_SESSION['cart'][$mapb] += $qty;
    } else {
        $_SESSION['cart'][$mapb] = $qty;
    }
}

function getCartItems()
{
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) return [];

    $conn  = connectDB();
    $items = [];
    foreach ($_SESSION['cart'] as $mapb => $qty) {
        $stmt = runQuery(
            "SELECT pb.MAPB, pb.MASP, pb.TENPB, pb.KICHCO, pb.MAUSAC, pb.GIABAN,
                    sp.TENSP, sp.HINHCOVER
             FROM PHIENBANSP pb
             JOIN SANPHAM sp ON pb.MASP = sp.MASP
             WHERE pb.MAPB = :mapb",
            $conn,
            [':mapb' => $mapb]
        );
        $row = $stmt->fetch();
        // Fallback: key stored is MASP (product has no variant)
        if (!$row) {
            $stmt2 = runQuery(
                "SELECT sp.MASP AS MAPB, sp.MASP, sp.TENSP AS TENPB, NULL AS KICHCO,
                        NULL AS MAUSAC, sp.GIATHAPNHAT AS GIABAN, sp.TENSP, sp.HINHCOVER
                 FROM SANPHAM sp WHERE sp.MASP = :masp",
                $conn,
                [':masp' => $mapb]
            );
            $row = $stmt2->fetch();
        }
        if ($row) {
            $row['SOLUONG']   = $qty;
            $row['THANHTIEN'] = $row['GIABAN'] * $qty;
            $items[] = $row;
        }
    }
    return $items;
}

function getCartTotal()
{
    $items = getCartItems();
    $total = 0;
    foreach ($items as $item) {
        $total += $item['THANHTIEN'];
    }
    return $total;
}

/* ========== PAGINATION ========== */

function paginateResults($sql, $href, $pageNumber, $itemPerPage)
{
    $conn   = connectDB();
    $result = runQuery($sql, $conn);
    $count  = $result->rowCount();
    return pagination($count, $href, $pageNumber, $itemPerPage);
}

function pagination($count, $href, $pageNumber, $itemPerPage)
{
    $output = '';
    if (!isset($pageNumber) || $pageNumber < 1) $pageNumber = 1;
    if ($itemPerPage == 0) return $output;
    $totalPages = ceil($count / $itemPerPage);
    if ($totalPages <= 1) return $output;

    $output .= '<ul class="pagination justify-content-center">';
    if ($pageNumber > 1) {
        $output .= '<li class="page-item"><a class="page-link" href="' . $href . 'pageNumber=' . ($pageNumber - 1) . '">«</a></li>';
    } else {
        $output .= '<li class="page-item disabled"><a class="page-link">«</a></li>';
    }
    $start = max(1, $pageNumber - 2);
    $end   = min($totalPages, $pageNumber + 2);
    if ($start > 1) {
        $output .= '<li class="page-item"><a class="page-link" href="' . $href . 'pageNumber=1">1</a></li>';
        if ($start > 2) $output .= '<li class="page-item disabled"><a class="page-link">...</a></li>';
    }
    for ($i = $start; $i <= $end; $i++) {
        $active = ($i == $pageNumber) ? ' active' : '';
        $output .= '<li class="page-item' . $active . '"><a class="page-link" href="' . $href . 'pageNumber=' . $i . '">' . $i . '</a></li>';
    }
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) $output .= '<li class="page-item disabled"><a class="page-link">...</a></li>';
        $output .= '<li class="page-item"><a class="page-link" href="' . $href . 'pageNumber=' . $totalPages . '">' . $totalPages . '</a></li>';
    }
    if ($pageNumber < $totalPages) {
        $output .= '<li class="page-item"><a class="page-link" href="' . $href . 'pageNumber=' . ($pageNumber + 1) . '">»</a></li>';
    } else {
        $output .= '<li class="page-item disabled"><a class="page-link">»</a></li>';
    }
    $output .= '</ul>';
    return $output;
}

function getItemsPaging($sql, $conn, $link, $pageNumber, $itemPerPage)
{
    if (!isset($pageNumber) || $pageNumber < 1) $pageNumber = 1;
    $currentPage = (int)$pageNumber;
    $startPage   = ($currentPage - 1) * $itemPerPage;
    if ($startPage < 0) $startPage = 0;
    $query  = $sql . " LIMIT " . $startPage . "," . $itemPerPage;
    $result = runQuery($query, $conn);
    $items  = [];
    while ($row = $result->fetch()) {
        $items[] = $row;
    }
    if (is_array($items)) {
        $items["page_links"] = paginateResults($sql, $link, $pageNumber, $itemPerPage);
        return $items;
    }
    return [];
}

function uploadFile($target_dir, $fileToUpload)
{
    if (empty($fileToUpload["name"])) return false;
    $target_file   = $target_dir . basename($fileToUpload["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed       = ["jpg", "jpeg", "png", "gif", "webp"];
    if (!in_array($imageFileType, $allowed)) return false;
    if ($fileToUpload["size"] > 5000000) return false;
    if (move_uploaded_file($fileToUpload["tmp_name"], $target_file)) return true;
    return false;
}
