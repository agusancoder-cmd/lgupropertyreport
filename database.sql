
CREATE DATABASE IF NOT EXISTS rpcppe_db;
USE rpcppe_db;

CREATE TABLE IF NOT EXISTS property_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article VARCHAR(255),
    description VARCHAR(255),
    property_no VARCHAR(100),
    par_no VARCHAR(100),
    unit_measure VARCHAR(100),
    unit_value DECIMAL(10,2),
    quantity_card INT,
    quantity_physical INT,
    shortage_overage_qty INT,
    shortage_overage_value DECIMAL(10,2),
    accountable_person VARCHAR(255),
    remarks VARCHAR(255),
    location_property VARCHAR(255),
    year VARCHAR(4)
);
