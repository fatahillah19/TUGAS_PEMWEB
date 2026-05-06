<?php
class Users
{
    private PDO $koneksi;

    public function __construct()
    {
        global $dbh;
        $this->koneksi = $dbh;
    }

    public function cekLogin(array $data)
    {
        $sql = 'SELECT * FROM users WHERE username = ? LIMIT 1';
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$data[0]]);
        $user = $ps->fetch();

        if (!$user) {
            return false;
        }

        $inputPassword = (string) $data[1];
        $storedPassword = (string) ($user['password'] ?? '');

        $valid =
            $storedPassword === md5($inputPassword) ||
            $storedPassword === sha1(md5($inputPassword)) ||
            password_verify($inputPassword, $storedPassword);

        return $valid ? $user : false;
    }

    public function getUsers($id)
    {
        $sql = 'SELECT * FROM users WHERE id = ?';
        $ps = $this->koneksi->prepare($sql);
        $ps->execute([$id]);
        return $ps->fetch();
    }
}
?>