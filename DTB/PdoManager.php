<?php
class PdoManager
{
    private $host = 'localhost';       // serveur de ta base
    private $dbname = 'BdAuthentification'; // nom de ta base
    private $user = 'login5730';            // utilisateur
    private $pass = 'pjRYZcHHVBTxpkh';                // mot de passe

    public function getPdo()
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->pass
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die('Erreur de connexion : ' . $e->getMessage());
        }
    }
}
