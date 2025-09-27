<?php

require_once 'BaseModel.php';

class UserModel extends BaseModel
{

    public function findUserById($id)
    {
        $id = (int)$id; // ✅ ép kiểu an toàn
        $sql = "SELECT * FROM users WHERE id = $id";
        return $this->select($sql);
    }

    public function findUser($keyword)
    {
        $keyword = mysqli_real_escape_string(self::$_connection, $keyword);
        $sql = "SELECT * FROM users 
                    WHERE user_name LIKE '%$keyword%' 
                    OR user_email LIKE '%$keyword%'";
        return $this->select($sql);
    }

    /**
     * Authentication user
     */
    public function auth($userName, $password)
    {
        $stmt = self::$_connection->prepare("SELECT * FROM users WHERE name = ?");
        $stmt->bind_param("s", $userName);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        if ($result && password_verify($password, $result[0]['password'])) {
            return $result;
        }
        return null;
    }

    /**
     * Delete user by id
     */
    public function deleteUserById($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM users WHERE id = $id";
        return $this->delete($sql);
    }

    /**
     * Update user
     */
    public function updateUser($input)
    {
        $name = trim($input['name']);
        $password = password_hash($input['password'], PASSWORD_DEFAULT);
        $id = (int)$input['id'];

        $stmt = self::$_connection->prepare("UPDATE users SET name = ?, password = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $password, $id);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    /**
     * Insert user
     */
    public function insertUser($input)
    {
        $name = trim($input['name']);
        $password = password_hash($input['password'], PASSWORD_DEFAULT);

        $stmt = self::$_connection->prepare("INSERT INTO users (name, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $password);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    /**
     * Search users
     */
    public function getUsers($params = [])
    {
        if (!empty($params['keyword'])) {
            $keyword = '%' . $params['keyword'] . '%';
            $stmt = self::$_connection->prepare("SELECT * FROM users WHERE name LIKE ?");
            $stmt->bind_param("s", $keyword);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        } else {
            return $this->select("SELECT * FROM users");
        }
    }
}
