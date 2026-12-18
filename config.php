
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Database
{
    private $db = "";
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "pt_kompetisi";
    private $port = "3306";

    // =====================================
    // KONSTRUKTOR / KONEKSI DATABASE
    // =====================================
    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            die("Koneksi Database Gagal: " . $e->getMessage());
        }
    }

    // =====================================
    // MENGAMBIL KONEKSI DATABASE
    // =====================================
    public function getConnection()
    {
        return $this->db;
    }

    // =====================================
    // MENAMPILKAN SEMUA DATA
    // =====================================
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();

        return $query->fetchAll();
    }

    // =====================================
    // MENGAMBIL DATA BERDASARKAN KONDISI
    // =====================================
    public function getWhere($tabel, $where)
    {
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[] = $key . "='" . $value . "'";
        }

        $setCondition = implode(" AND ", $setCondition);

        $s = "SELECT * FROM $tabel WHERE $setCondition";

        $query = $this->db->prepare($s);
        $query->execute();

        return $query->fetchAll();
    }

    // =====================================
    // MENGAMBIL SATU DATA
    // =====================================
    public function get($tabel, $where)
    {
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[] = $key . "='" . $value . "'";
        }

        $setCondition = implode(" AND ", $setCondition);

        $s = "SELECT * FROM $tabel WHERE $setCondition LIMIT 1";

        $query = $this->db->prepare($s);
        $query->execute();

        return $query->fetch();
    }

    // =====================================
    // MENGHITUNG DATA
    // =====================================
    public function countWhere($tabel, $where)
    {
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[] = $key . "='" . $value . "'";
        }

        $setCondition = implode(" AND ", $setCondition);

        $query = $this->db->prepare(
            "SELECT * FROM $tabel WHERE $setCondition"
        );

        $query->execute();

        return $query->rowCount();
    }

    // =====================================
    // MENGHAPUS DATA
    // =====================================
    public function del($tabel, $where)
    {
        $setCondition = [];

        foreach ($where as $key => $value) {
            $setCondition[] = $key . "='" . $value . "'";
        }

        $setCondition = implode(" AND ", $setCondition);

        $query = $this->db->prepare(
            "DELETE FROM $tabel WHERE $setCondition"
        );

        $query->execute();

        return $query->rowCount();
    }

    // =====================================
    // MENAMBAHKAN DATA
    // =====================================
    public function insert($table, $data = [])
    {
        try {
            $columnsArray = array_keys($data);
            $columnsString = implode(',', $columnsArray);

            $valuesArray = array_values($data);
            $valuesCount = count($valuesArray);

            $valuesPlaceholder = '';

            for ($i = 0; $i < $valuesCount; $i++) {
                $valuesPlaceholder .= '?,';
            }

            $valuesPlaceholder = rtrim($valuesPlaceholder, ',');

            $query = "INSERT INTO $table ($columnsString)
                      VALUES ($valuesPlaceholder)";

            $statement = $this->db->prepare($query);
            $statement->execute($valuesArray);

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    // =====================================
    // MEMPERBARUI DATA
    // =====================================
    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $setExp = [];
            $setCondition = [];

            foreach ($setvals as $key => $value) {
                $setExp[] = $key . "='" . $value . "'";
            }

            $setExp = implode(", ", $setExp);

            foreach ($condition as $key => $value) {
                $setCondition[] = $key . "='" . $value . "'";
            }

            $setCondition = implode(" AND ", $setCondition);

            $stmt = $this->db->prepare(
                "UPDATE $tabel SET $setExp WHERE $setCondition"
            );

            $stmt->execute();

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    // =====================================
    // MENJALANKAN QUERY SQL
    // =====================================
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}

?>
