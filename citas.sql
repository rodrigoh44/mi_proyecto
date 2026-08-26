CREATE TABLE citas (

    id INT AUTO_INCREMENT PRIMARY KEY,

    barbero VARCHAR(100) NOT NULL,

    servicio VARCHAR(100) NOT NULL,

    precio DECIMAL(10,2) NOT NULL,

    nombre VARCHAR(100) NOT NULL,

    apellido VARCHAR(100) NOT NULL,

    telefono VARCHAR(20) NOT NULL,

    fecha DATE NOT NULL,

    hora TIME NOT NULL,

    estado ENUM('Pendiente','Confirmada','Cancelada') DEFAULT 'Pendiente',

    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);