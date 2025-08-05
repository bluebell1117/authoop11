<?php

class User extends DB
{
    public function getAll()
    {
        return $this->connect()->query("SELECT * FROM users");
    }

    public function getUserById($id)
    {
        $id = intval($id);
        return $this->connect()->query("SELECT * FROM users WHERE id = $id")->fetch_assoc();
    }

    public function create($data)
{
    $conn = $this->connect();
    $nickname = mysqli_real_escape_string($conn, $data["nickname"]);
    $username = mysqli_real_escape_string($conn, $data["username"]);
    $password = password_hash($data["password"], PASSWORD_BCRYPT);
    $query = "INSERT INTO users (nickname, username, password) VALUES ('$nickname', '$username', '$password')";
    return $conn->query($query);
}


    public function update($id, $data)
    {
        $conn = $this->connect();
        $name = mysqli_real_escape_string($conn, $data["name"]);
        $username = mysqli_real_escape_string($conn, $data["username"]);
        $password = password_hash($data["password"], PASSWORD_BCRYPT);
        $id = intval($id);
        $query = "UPDATE users SET name='$name', username='$username', password='$password' WHERE id=$id";
        return $conn->query($query);
    }

    public function delete($id)
    {
        $id = intval($id);
        return $this->connect()->query("DELETE FROM users WHERE id=$id");
    }
}
?>
