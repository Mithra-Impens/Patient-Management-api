\# Patient Management REST API

A simple REST API built using Core PHP and MySQL to manage patient records.

\## Technologies Used

\- Core PHP

\- MySQL

\- Apache (WAMP/XAMPP)

\- JSON

\- Postman

\# Project Structure

patient-api/

│

├── api/

│   ├── index.php

│   ├── config/database.php

│   ├── controllers/patientcontroller.php

│   ├── models/patient.php

│   ├── middlewares/Jsonmiddleware.php

│   └── helpers/Response.php

│

├── .htaccess

└── README.md


\# Database Setup


\## Create Database


sql

CREATE DATABASE hospital\_db;

Create table 

CREATE TABLE patients (

&nbsp;   id INT AUTO\_INCREMENT PRIMARY KEY,

&nbsp;   name VARCHAR(100),

&nbsp;   age INT,

&nbsp;   gender VARCHAR(10),

&nbsp;   phone VARCHAR(15),

&nbsp;   created\_at TIMESTAMP DEFAULT CURRENT\_TIMESTAMP

);


Run the project


Copy project folder to:

C:\\wamp64\\www\\ (WAMP)

Start Apache and MySQL.

Enable Apache rewrite module.

Open phpMyAdmin and import database/table.


Run project using:

http://localhost/patient-api/api/patients


API Endpoints


| Method | Endpoint           | Description       |

| ------ | ------------------ | ----------------- |

| GET    | /api/patients      | Get all patients  |

| GET    | /api/patients/{id} | Get patient by ID |

| POST   | /api/patients      | Create patient    |

| PUT    | /api/patients/{id} | Update patient    |

| DELETE | /api/patients/{id} | Delete patient    |



**Sample POST Request**


**{**

  **"name": "Arun Kumar",**

  **"age": 35,**

  **"gender": "Male",**

  **"phone": "9876543210"**

**}**


Sample Response

{

&nbsp; "status": true,

&nbsp; "message": "Patient created successfully.",

&nbsp; "data": \[]

}


Features

REST API

CRUD Operations

JSON Responses

Routing using index.php

Middleware Support

Prepared Statements

SQL Injection Protection

Author
Mithra Impens

