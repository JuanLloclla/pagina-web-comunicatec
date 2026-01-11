
create database paginawebcelulares;

use PaginaWebCelulares;

CREATE TABLE producto (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    tipo varchar(100) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT(11) NOT NULL,
    cantVendidos INT(11) NOT NULL,
    img VARCHAR(100) NOT NULL,
    urlPHP varchar(100) NOT NULL
);

CREATE TABLE preguntasFrecuentes(
	id INT AUTO_INCREMENT PRIMARY KEY,
    pregunta varchar(100) NOT NULL,
    respuesta varchar (1000) NOT NULL
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(255) NOT NULL,
    apellidos VARCHAR(255) NOT NULL,
    correo VARCHAR(255) NOT NULL,
    contrasena VARCHAR(255) NOT NULL
);

CREATE TABLE historialUsuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    nombreProd VARCHAR(100) NOT NULL,
    tipoProd varchar(100) NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    precio_total DECIMAL(10, 2),
    fecha DATETIME,
    img VARCHAR(100) NOT NULL
);


insert into producto(nombre, tipo, precio, stock, cantVendidos, img, urlPHP) values 
('iPhone 15', 'ios', 5000.20, 5, 20, 'iphone15.png', 'iphone15.php'),
('iPhone 15 Pro', 'ios', 5500, 23, 30, 'iphone15pro.png', 'iphone15Pro.php'),
('iPhone 15 Pro Max', 'ios', 6200, 19, 15, 'iphone15promax.png', 'iphone15ProMax.php'),
('iPhone 14 Pro Max', 'ios', 5200, 17, 27, 'iphone14promax.png', 'iphone14ProMax.php'),
('iPhone 13', 'ios', 3100, 30, 12, 'iphone13.png', 'iphone13.php'),
('iPhone 13 Pro Max', 'ios', 3900, 20, 29, 'iphone13promax.png', 'iphone13ProMax.php'),
('iPhone 11', 'ios', 2300, 16, 32, 'iphone11.png', 'iphone11.php'),
('iPhone 14', 'ios', 3700, 18, 28, 'iphone14.png', 'iphone14.php'),

('Samsung Galaxy S23', 'android', 3600, 5, 27, 'galaxyS23.png', 'SamsumgGS23.php'),
('Samsung Galaxy Z Fold 3', 'android', 5500, 20, 22, 'galaxy-z-fold-3.png', 'SamsungFold3.php'),
('Samsung Galaxy Z Fold 4', 'android', 6200, 25, 24, 'galaxy-z-fold4.png', 'SamsungFold4.php'),
('Redmi Note 12', 'android', 1200, 23, 34, 'RedmiNote12.png', 'RedmiNote12.php'),
('Samsung Galaxy S21', 'android', 2200, 17, 20, 'galaxyS21.png', 'SamsungGS21.php'),
('Samsung Galaxy S20 Ultra', 'android', 2100, 21, 23, 'galaxyS20ultra.png', 'SamsungGS20Ultra.php'),
('Motorola Edge 40', 'android', 1400, 22, 29, 'motorolaEdge40.png', 'MotorolaEdge40.php'),
('Xiaomi 13T', 'android', 2200, 27, 21, 'xiaomi13T.png', 'Xiaomi13T.php');

insert into preguntasFrecuentes(pregunta, respuesta) values
('¿Ofrecen garantía en los productos?','Sí, ofrecemos garantía en todos nuestros productos. En ComunicaTEC, estamos comprometidos con la satisfacción del cliente 
y la calidad de nuestros productos. Nuestra política de garantía está diseñada para brindarte tranquilidad en cada compra. Por ello, nuestros teléfonos vienen 
con la garantía del fabricante, que varía según la marca y el modelo. Esto cubre defectos de fabricación y problemas que puedan surgir con el uso normal'),
('¿Ofrecen envío internacional?','En este momento, lamentablemente no ofrecemos envío internacional. En ComunicaTEC, valoramos a todos nuestros clientes y 
agradecemos tu interés en nuestros productos. Actualmente, nuestros servicios de envío están limitados a todo el Perú.'),
('¿Cómo contacto al servicio al cliente?','En ComunicaTEC, nos esforzamos por ofrecer un servicio al cliente excepcional y estamos aquí para ayudarte en 
cualquier momento. Puedes ponerte en contacto con nuestro equipo de servicio en <a href="Contactanos.php">Contactanos</a>.'),
('¿Cuáles son las marcas de teléfonos que venden?','En nuestra tienda, ofrecemos una amplia selección de teléfonos de alta calidad de dos marcas líderes en 
el mercado: Samsung y iPhone. Estas dos marcas ofrecen una amplia variedad de modelos y opciones para satisfacer las necesidades de nuestros clientes. Si estás 
interesado en adquirir un teléfono, te invitamos a explorar nuestra gama de productos Samsung y iPhone para encontrar el dispositivo que mejor se adapte a 
tus preferencias y requisitos.'),
('¿Qué medidas de seguridad toman para proteger mis datos personales durante la compra?','En ComunicaTEC, nos tomamos muy en serio la seguridad de los datos personales de nuestros clientes. Implementamos diversas medidas y protocolos para garantizar la protección de su información durante todo el proceso de compra. A continuación, destacamos algunas de las medidas que tomamos:
<br><br>
Política de Privacidad: Tenemos una política de privacidad detallada que describe cómo recopilamos, utilizamos y protegemos sus datos personales. Esta política está disponible para que la revise en cualquier momento.
<br><br>
Monitoreo de Actividad: Monitoreamos constantemente la actividad en nuestro sitio web para detectar y prevenir actividades sospechosas o no autorizadas.
<br><br>
Capacitación del Personal: Nuestro personal recibe capacitación sobre prácticas seguras de manejo de datos y está comprometido en mantener la confidencialidad de la información del cliente.'),
('¿Tienen ofertas o descuentos especiales?','');



select id, nombre, tipo, precio, stock, cantVendidos, img, urlPHP from producto where tipo like 'ios' order by cantVendidos desc limit 3;
select id, nombre, tipo, precio, stock, cantVendidos, img, urlPHP from producto where tipo like 'android' order by cantVendidos desc limit 3;
select * from producto where tipo like 'android';
select * from producto where tipo like 'ios';

select id, nombre, tipo, precio, stock, cantVendidos, img, urlPHP from producto where tipo like 'ios' and nombre like 'Iphone 15';
select*from historialusuario;
SELECT id, nombres, apellidos, correo, contrasena FROM usuarios WHERE correo = 'prueba@gmail.com';

select*from producto;
select*from historialusuario;