<?php
require_once 'configs/database.php';

abstract class BaseModel
{
    protected static $_connection;

    public function __construct()
    {
        if (!isset(self::$_connection)) {
            self::$_connection = mysqli_connect(
                DB_HOST,
                DB_USER,
                DB_PASSWORD,
                DB_NAME,
                DB_PORT
            );

            if (mysqli_connect_errno()) {
                die("Connect failed: " . mysqli_connect_error());
            }
        }
    }

    // ✅ Truy vấn an toàn, tránh lỗi "Commands out of sync"
    protected function query($sql)
    {
        // Nếu có kết quả trước đó chưa xử lý, giải phóng
        while (self::$_connection->more_results()) {
            self::$_connection->next_result();
        }

        $result = self::$_connection->query($sql);

        if ($result === false) {
            throw new Exception("Query failed: " . self::$_connection->error);
        }

        return $result;
    }

    // ✅ Truy vấn SELECT, trả về mảng kết quả
    protected function select($sql)
    {
        $result = $this->query($sql);
        $rows = [];

        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        $result->free(); // ✅ Giải phóng kết quả sau khi dùng
        return $rows;
    }

    // ✅ Truy vấn DELETE
    protected function delete($sql)
    {
        return $this->query($sql);
    }

    // ✅ Truy vấn UPDATE
    protected function update($sql)
    {
        return $this->query($sql);
    }

    // ✅ Truy vấn INSERT
    protected function insert($sql)
    {
        return $this->query($sql);
    }
}
