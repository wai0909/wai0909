<?php

// (i) 數據庫連接資料
$db_host = "localhost";
$db_user = "your_username";
$db_pass = "your_password";
$db_name = "your_database";

/* * (i) 連接數據庫
 */
$link = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// 檢查連接是否成功
if (!$link) {
    die("無法連接至伺服器: " . mysqli_connect_error());
}

// 設置字符集為 utf8mb4
mysqli_set_charset($link, "utf8mb4");

// 1. 從表單獲取要搜尋的名稱
$name_raw = $_POST["name"];

// 2. 🔴 進行最基本的 "轉義" 處理 🔴
// 必須在 mysqli_connect 之後調用
$name_safe = mysqli_real_escape_string($link, $name_raw);

// 3. 準備 SQL 查詢 (這就是 "字符串拼接")
// 修正後：我們使用 LIKE 進行模糊搜尋，並用 '"' 將 $name_safe 變數包起來
$query = "SELECT * FROM LISTING WHERE name LIKE '%" . $name_safe . "%'";

/*  (ii) 執行查詢
 */
$result = mysqli_query($link, $query);

// 4. 處理並顯示結果
// 必須先檢查 $result 是否為 false (即查詢是否出錯)
if ($result) {
    echo "<h2>搜尋結果: \"" . htmlspecialchars($name_raw) . "\"</h2>";
    echo "<ul>";

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            // 修正了你 echo 中重複的 {$row["name"]}
            echo "<li>" . htmlspecialchars($row["name"]) . " - " . htmlspecialchars($row["floor"]) . "樓</li>";
        }
    } else {
        echo "<li>未找到相關餐館。</li>";
    }

    echo "</ul>";


    mysqli_free_result($result);

} else {
    // 如果 $result 是 false，說明 SQL 語句有錯誤
    echo "查詢失敗: " . mysqli_error($link);
}

// 5. 關閉數據庫連接
mysqli_close($link);

?>

<br>
<a href="index.html">返回搜尋</a>