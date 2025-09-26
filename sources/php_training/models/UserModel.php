<?php

require_once 'BaseModel.php';

class UserModel extends BaseModel
{

    public function findUserById($id)
    {
        $sql = 'SELECT * FROM users WHERE id = ?';
        $user = $this->select_prepared($sql, 'i', [$id]);

        return $user;
    }

    public function findUser($keyword)
    {
        $sql = 'SELECT * FROM users WHERE user_name LIKE ? OR user_email LIKE ?';
        $like = "%$keyword%";
        $user = $this->select_prepared($sql, 'ss', [$like, $like]);

        return $user;
    }

    /**
     * Authentication user
     * @param $userName
     * @param $password
     * @return array
     */
    public function auth($userName, $password)
    {
        // Use stronger hashing in future (password_hash). For compatibility use md5 if DB stores md5.
        $md5Password = md5($password);
        $sql = 'SELECT * FROM users WHERE name = ? AND password = ?';
        $user = $this->select_prepared($sql, 'ss', [$userName, $md5Password]);
        return $user;
    }

    /**
     * Delete user by id
     * @param $id
     * @return mixed
     */
    public function deleteUserById($id)
    {
        $sql = 'DELETE FROM users WHERE id = ?';
        return $this->execute_prepared($sql, 'i', [$id]);
    }

    /**
     * Update user
     * @param $input
     * @return mixed
     */
    public function updateUser($input)
    {
        $sql = 'UPDATE users SET name = ?, password = ? WHERE id = ?';
        $hashed = md5($input['password']);
        $id = (int)$input['id'];
        $this->execute_prepared($sql, 'ssi', [$input['name'], $hashed, $id]);
        return true;
    }

    /**
     * Insert user
     * @param $input
     * @return mixed
     */
    public function insertUser($input)
    {
        $sql = 'INSERT INTO users (`name`, `password`) VALUES (?, ?)';
        $hashed = md5($input['password']);
        return $this->execute_prepared($sql, 'ss', [$input['name'], $hashed]);
    }

    /**
     * Search users
     * @param array $params
     * @return array
     */
    public function getUsers($params = [])
    {
        //Keyword
        if (!empty($params['keyword'])) {
            $sql = 'SELECT * FROM users WHERE name LIKE ?';
            $like = "%" . $params['keyword'] . "%";
            $users = $this->select_prepared($sql, 's', [$like]);
        } else {
            $sql = 'SELECT * FROM users';
            $users = $this->select($sql);
        }

        return $users;
    }
}
