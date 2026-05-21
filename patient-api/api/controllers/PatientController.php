<?php

require_once __DIR__ . '/../helpers/Response.php';

class PatientController
{
    private $patientModel;

    public function __construct($model)
    {
        $this->patientModel = $model;
    }

    // GET all patients
    public function index()
    {
        $patients = $this->patientModel->getAllPatients();

        if (empty($patients)) {

            Response::send(
                200,
                true,
                "No patients found.",
                []
            );

            return;
        }

        Response::send(
            200,
            true,
            "Patients fetched successfully.",
            $patients
        );
    }

    // GET patient by ID
    public function show($id)
    {
        $patient = $this->patientModel->getPatientById($id);

        if (!$patient) {

            Response::send(
                404,
                false,
                "Patient not found."
            );

            return;
        }

        Response::send(
            200,
            true,
            "Patient fetched successfully.",
            $patient
        );
    }

    // CREATE patient
    public function store()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        // Validation
        if (
            empty($data['name']) ||
            empty($data['age']) ||
            empty($data['gender']) ||
            empty($data['phone'])
        ) {

            Response::send(
                400,
                false,
                "All fields are required."
            );

            return;
        }

        $success = $this->patientModel->createPatient($data);

        if ($success) {

            Response::send(
                201,
                true,
                "Patient created successfully."
            );

        } else {

            Response::send(
                500,
                false,
                "Failed to create patient."
            );
        }
    }

    // UPDATE patient
    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $existingPatient = $this->patientModel->getPatientById($id);

        if (!$existingPatient) {

            Response::send(
                404,
                false,
                "Patient not found."
            );

            return;
        }

        $success = $this->patientModel->updatePatient($id, $data);

        if ($success) {

            Response::send(
                200,
                true,
                "Patient updated successfully."
            );

        } else {

            Response::send(
                500,
                false,
                "Failed to update patient."
            );
        }
    }

    // DELETE patient
    public function destroy($id)
    {
        $existingPatient = $this->patientModel->getPatientById($id);

        if (!$existingPatient) {

            Response::send(
                404,
                false,
                "Patient not found."
            );

            return;
        }

        $success = $this->patientModel->deletePatient($id);

        if ($success) {

            Response::send(
                200,
                true,
                "Patient deleted successfully."
            );

        } else {

            Response::send(
                500,
                false,
                "Failed to delete patient."
            );
        }
    }
}