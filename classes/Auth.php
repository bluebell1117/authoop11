<?php

class Auth extends User {
    public $nickname;
    public $username;
    public $password;

    public function register($nickname, $username, $password): void
    {
        $data = [
            "name" => $nickname,
            "username" => $username,
            "password" => $password
        ];
        $this->create($data);
    }
}
?>
