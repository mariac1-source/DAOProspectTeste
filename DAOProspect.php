<?php
require_once __DIR__ . '/configdb.php';
require_once __DIR__ . '/Prospect.php';

class DAOProspect {

    private function conectarBanco() {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            throw new Exception("Erro na conexão: " . $conn->connect_error);
        }
        return $conn;
    }

    public function incluirProspect($nome, $email, $celular, $facebook, $whatsapp) {
        $conn = $this->conectarBanco();
        $stmt = $conn->prepare("INSERT INTO prospect (nome, email, celular, facebook, whatsapp) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nome, $email, $celular, $facebook, $whatsapp);

        if (!$stmt->execute()) {
            throw new Exception("Erro ao incluir: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return true;
    }

    public function buscarProspects($email = null) {
        $conn = $this->conectarBanco();
        $prospects = [];

        if ($email) {
            $stmt = $conn->prepare("SELECT * FROM prospect WHERE email = ?");
            $stmt->bind_param("s", $email);
        } else {
            $stmt = $conn->prepare("SELECT * FROM prospect");
        }

        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $prospects[] = new Prospect(
                $row['nome'],
                $row['email'],
                $row['celular'],
                $row['facebook'],
                $row['whatsapp'],
                $row['cod_prospect']
            );
        }

        $stmt->close();
        $conn->close();
        return $prospects;
    }
}
