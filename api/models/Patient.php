<?php

class Patient
{
    private $connection;
    private $table = "patients";

    public function __construct($db)
    {
        $this->connection = $db;
    }

    // Get all patients
    public function getAllPatients()
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id DESC";

        $result = $this->connection->query($query);

        $patients = [];

        while ($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }

        return $patients;
    }

    // Get patient by ID
    public function getPatientById($id)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = ?";

        $stmt = $this->connection->prepare($query);

        $stmt->bind_param("i", $id);

        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    // Create patient
    public function createPatient($data)
    {
        $query = "INSERT INTO {$this->table}
                (name, age, gender, phone)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->connection->prepare($query);

        $stmt->bind_param(
            "siss",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone']
        );

        return $stmt->execute();
    }

    // Update patient
    public function updatePatient($id, $data)
    {
        $query = "UPDATE {$this->table}
                SET name = ?, age = ?, gender = ?, phone = ?
                WHERE id = ?";

        $stmt = $this->connection->prepare($query);

        $stmt->bind_param(
            "sissi",
            $data['name'],
            $data['age'],
            $data['gender'],
            $data['phone'],
            $id
        );

        return $stmt->execute();
    }

    // Delete patient
    public function deletePatient($id)
    {
        $query = "DELETE FROM {$this->table} WHERE id = ?";

        $stmt = $this->connection->prepare($query);

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }
}