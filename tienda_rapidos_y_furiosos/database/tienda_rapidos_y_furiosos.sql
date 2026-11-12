CREATE DATABASE IF NOT EXISTS tienda_rapidos_y_furiosos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_rapidos_y_furiosos;

CREATE TABLE IF NOT EXISTS autos (id INT PRIMARY KEY, marca VARCHAR(60), modelo VARCHAR(60), anio INT, combustible VARCHAR(30), precio DECIMAL(12,2), stock INT);
CREATE TABLE IF NOT EXISTS motocicletas (id INT PRIMARY KEY, marca VARCHAR(60), modelo VARCHAR(60), anio INT, combustible VARCHAR(30), precio DECIMAL(12,2), stock INT);
CREATE TABLE IF NOT EXISTS camionetas (id INT PRIMARY KEY, marca VARCHAR(60), modelo VARCHAR(60), anio INT, combustible VARCHAR(30), precio DECIMAL(12,2), stock INT);
CREATE TABLE IF NOT EXISTS camiones (id INT PRIMARY KEY, marca VARCHAR(60), modelo VARCHAR(60), anio INT, combustible VARCHAR(30), precio DECIMAL(12,2), stock INT);
CREATE TABLE IF NOT EXISTS autobuses (id INT PRIMARY KEY, marca VARCHAR(60), modelo VARCHAR(60), anio INT, combustible VARCHAR(30), precio DECIMAL(12,2), stock INT);

INSERT INTO autos VALUES
(1,'Toyota','Corolla',2024,'Gasolina',78000,3),(2,'Honda','Civic',2023,'Gasolina',85000,2),(3,'Tesla','Model 3',2025,'Eléctrico',165000,1)
ON DUPLICATE KEY UPDATE marca=VALUES(marca),modelo=VALUES(modelo),anio=VALUES(anio),combustible=VALUES(combustible),precio=VALUES(precio),stock=VALUES(stock);
INSERT INTO motocicletas VALUES
(1,'Honda','CB190R',2024,'Gasolina',12500,5),(2,'Yamaha','MT-03',2025,'Gasolina',27000,2),(3,'Zero','S',2024,'Eléctrico',62000,1)
ON DUPLICATE KEY UPDATE marca=VALUES(marca),modelo=VALUES(modelo),anio=VALUES(anio),combustible=VALUES(combustible),precio=VALUES(precio),stock=VALUES(stock);
INSERT INTO camionetas VALUES
(1,'Toyota','Hilux',2024,'Diésel',155000,2),(2,'Ford','Ranger',2025,'Diésel',169000,3),(3,'Nissan','Frontier',2023,'Diésel',132000,1)
ON DUPLICATE KEY UPDATE marca=VALUES(marca),modelo=VALUES(modelo),anio=VALUES(anio),combustible=VALUES(combustible),precio=VALUES(precio),stock=VALUES(stock);
INSERT INTO camiones VALUES
(1,'Volvo','FH16',2023,'Diésel',650000,1),(2,'Scania','R450',2024,'Diésel',590000,2)
ON DUPLICATE KEY UPDATE marca=VALUES(marca),modelo=VALUES(modelo),anio=VALUES(anio),combustible=VALUES(combustible),precio=VALUES(precio),stock=VALUES(stock);
INSERT INTO autobuses VALUES
(1,'Mercedes-Benz','OF 1721',2024,'Diésel',380000,2),(2,'Volvo','B8R',2023,'Diésel',420000,1)
ON DUPLICATE KEY UPDATE marca=VALUES(marca),modelo=VALUES(modelo),anio=VALUES(anio),combustible=VALUES(combustible),precio=VALUES(precio),stock=VALUES(stock);

CREATE OR REPLACE VIEW vista_vehiculos_unificados AS
SELECT 'Auto' AS tipo,id,marca,modelo,anio,combustible,precio,stock FROM autos
UNION ALL SELECT 'Motocicleta',id,marca,modelo,anio,combustible,precio,stock FROM motocicletas
UNION ALL SELECT 'Camioneta',id,marca,modelo,anio,combustible,precio,stock FROM camionetas
UNION ALL SELECT 'Camión',id,marca,modelo,anio,combustible,precio,stock FROM camiones
UNION ALL SELECT 'Autobús',id,marca,modelo,anio,combustible,precio,stock FROM autobuses;
