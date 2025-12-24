
CREATE DATABASE dynamic_forms;
USE dynamic_forms;

CREATE TABLE forms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  form_name VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE form_fields (
  id INT AUTO_INCREMENT PRIMARY KEY,
  form_id INT,
  label VARCHAR(255),
  type VARCHAR(50),
  required TINYINT(1),
  placeholder VARCHAR(255),
  sort_order INT
);

CREATE TABLE field_options (
  id INT AUTO_INCREMENT PRIMARY KEY,
  field_id INT,
  option_text VARCHAR(255)
);

CREATE TABLE form_responses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  form_id INT,
  user_id INT,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE form_response_values (
  id INT AUTO_INCREMENT PRIMARY KEY,
  response_id INT,
  field_id INT,
  value TEXT
);
