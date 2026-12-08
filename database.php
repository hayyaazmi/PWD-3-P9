<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_perpustakaan');

class Database
{
    protected $mysqli;
    protected $query;
    protected $params = array();
    protected $whereParams = array();

    function __construct(){
        $this->mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS);

        if ($this->mysqli->connect_errno) {
            die("Koneksi Gagal: " . $this->mysqli->connect_error);
        }

        $this->mysqli->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
        $this->mysqli->select_db(DB_NAME);
        $this->mysqli->query("CREATE TABLE IF NOT EXISTS buku (
            id INT AUTO_INCREMENT PRIMARY KEY,
            judul VARCHAR(100) NOT NULL,
            penulis VARCHAR(60) NOT NULL,
            edisi VARCHAR(30) NOT NULL,
            stok INT NOT NULL
        )");

        $cek = $this->mysqli->query("SELECT COUNT(*) AS total FROM buku")->fetch_assoc();
        if ($cek['total'] == 0) {
            $this->mysqli->query("INSERT INTO buku (judul, penulis, edisi, stok) VALUES
                ('Crime and Punishment', 'Fyodor Dostoevsky', 'Edisi 1', 5),
                ('Jane Eyre', 'Charlotte Bronte', 'Edisi 2', 3),
                ('Sense and Sensibility', 'Jane Austen', 'Edisi 4', 8)");
        }
    }

    function table($table){
        $this->query = "SELECT * FROM $table";

        $this->params = array();
        $this->whereParams = array();

        return $this;
    }

    public function where($arr = array()){
        $sql = ' WHERE ';

        foreach ($arr as $key => $value) {
            $sql .= $key . ' = ? AND ';
            $this->whereParams[] = $value;
        }

        $sql = substr($sql, 0, -5);

        $this->query .= $sql;
        $this->params = $this->whereParams;

        return $this;
    }

    protected function jalankan(){
        $q = $this->mysqli->prepare($this->query) or die($this->mysqli->error);

        if (count($this->params) > 0) {
            $q->bind_param(str_repeat('s', count($this->params)), ...$this->params);
        }

        $q->execute();
        return $q;
    }

    function get(){
        $q = $this->jalankan();

        return $q->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function insert($arr = array()){
        $this->query = str_replace('SELECT * FROM', 'INSERT INTO', $this->query);

        $columns = implode(", ", array_keys($arr));
        $marks = implode(", ", array_fill(0, count($arr), '?'));

        $this->params = array_values($arr);

        $this->query .= " (" . $columns . ") VALUES (" . $marks . ")";

        $q = $this->jalankan();
        return true;
    }

    function update($arr = array()){
        $this->query = str_replace('SELECT * FROM', 'UPDATE', $this->query);

        $part = explode(' WHERE ', $this->query);

        $val = '';
        foreach ($arr as $key => $value) {
            $val .= $key . " = ?, ";
        }

        $this->params = array_merge(array_values($arr), $this->whereParams);

        $this->query = $part[0] . " SET " . substr($val, 0, -2) . " WHERE " . $part[1];

        $q = $this->jalankan();
        return true;
    }

    function delete(){
        $this->query = str_replace('SELECT *', 'DELETE', $this->query);

        $q = $this->jalankan();
        return true;
    }
}

class Buku
{
    protected $db;

    function __construct(){
        $this->db = new Database();
    }

    function getAllBuku(){
        return $this->db->table('buku')->get();
    }

    function getBukuById($id){
        return $this->db->table('buku')->where(['id' => $id])->get();
    }

    function addBuku($data){
        return $this->db->table('buku')->insert($data);
    }

    function updateBuku($id, $data){
        return $this->db->table('buku')->where(['id' => $id])->update($data);
    }

    function deleteBuku($id){
        return $this->db->table('buku')->where(['id' => $id])->delete();
    }
}