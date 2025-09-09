<?php
class User
{
    private $id, $login, $email, $is_admin;

    public function __construct($id, $login, $email, $is_admin)
    {
        $this->id =$id;
        $this->login =$login;
        $this->email =$email;
        $this->is_admin =$is_admin;
    }
    // Incapsullation - getter - то что было в PRIVATE (тоесть мы не могли их передавать вне) создаем функции для того чтобы можно было передавать значение атрибута
    public function getId()
    {
        return $this->id;
    }
    public function getLogin()
    {
        return $this->login;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getStatus()
    {
        return $this->is_admin;
    }
}
?>