-- Leer filas
-- SELECT * FROM 'tabla' // Estructura para leer todos los campos de una tabla X
-- SELECT * FROM `categoria` 
-- SELECT campo1, campo2 as miCampo2 FROM 'tabla' as t // Seleccionar solamente el campo1 y campo2 (renombrado a miCampo2)
-- Selección de una tabla con Where (condición)
-- SELECT campo1, campo2 as miCampo2 FROM 'tabla' as t WHERE t.id = 'valorX' // Seleccionar solamente el campo1 y campo2 (renombrado a miCampo2) con una condición

-- Condicionales
-- SELECT * FROM `categoria` WHERE id = 1 // Selecciona la fila con el id = 1
-- SELECT * FROM `categoria` WHERE nombre = 'Gaseosas' // Si usamos el igual, tiene que ser 100% coincidente
-- SELECT * FROM `categoria` WHERE nombre LIKE 'Gaseosas' // Si usamos el igual, tiene que ser 100% coincidente
-- SELECT * FROM `categoria` WHERE nombre LIKE 'Gaseosas' // Si usamos el igual, tiene que ser 100% coincidente
-- SELECT * FROM `categoria` WHERE nombre LIKE '%energizante%'; // Busca un/unas fila(s) donde contenga el string 'energizante' (% reemplaza 1 o más caracteres)
-- SELECT * FROM `categoria` WHERE nombre LIKE '%energizante_'; // Busca un/unas fila(s) donde contenga el string 'energizante' (_ reemplaza 1 caracter)


-- Insertar filas
-- INSERT INTO 'tabla' (campo1, campo2... campoN) VALUES (valor1, valor2) // Estructura de una Inserción

-- Ejemplo de varios inserts en un fila
-- INSERT INTO `categoria` (`id`, `nombre`) VALUES ('1', 'Gaseosas'), ('2', 'Agus');

-- Ejemplo de un INSERT por fila
-- INSERT INTO `categoria` (`id`, `nombre`) VALUES ('1', 'Gaseosas');
-- INSERT INTO `categoria` (`id`, `nombre`) VALUES ('2', 'Agus');


-- Actualizar todas filas
-- UPDATE 'tabla' SET 'campo1' = 'valor1', 'campo2' = 'valor2' // Modificar todos las filas con estos 2 valores
-- Actualizar una o alguna fila (condición)
-- UPDATE 'tabla' SET 'campo1' = 'valor1', 'campo2' = 'valor2' WHERE id = 'valorX' // Modificar todos las filas donde coincidan con esa condición
-- Ejemplo de un UPDATE
-- UPDATE `categoria` SET `nombre` = 'Agus' WHERE `categoria`.`id` = 2; 


-- Eliminar todas
-- DELETE FROM 'tabla' // Elimina todos los Registros
-- Eliminar alguna fila
-- DELETE FROM 'tabla' WHERE campo1 = 'valorX' // Elimino todas las filas donde cumplan la condición



/* INSERT INTO `productos` (`id`, `nombre`, `litros`, `precio`, `precio_descuento`, `marca`, `imagen`, `sabor`, `SKU`) VALUES ('1', 'Coca-Cola Sabor Original', '2.25', '36360', '25452', 'Coca Cola', 'https://coca-colaentucasa.com/media/catalog/product/c/o/coccol-orig-nor-pet-2.25l-8pz_1.jpg?optimize=low&fit=bounds&height=550&width=550&canvas=550:550', 'Cola Original', 'COCCOL-ORIG-NOR-PET-2.25L-8pz'); */


-- Producto cartesiano (consulta con 2 tablas)
-- SELECT t1.campo1, t1.campo2, t2.campo1, t2.campo2 WHERE tabla1 AS t1, tabla2 AS t2 

-- Como consultar productos por nombre de categoria que sean Gaseosas? (Mostrar nombre, precio y nombre de categoria)
-- SELECT * FROM categoria AS c WHERE nombre LIKE 'Gaseosas'
-- SELECT * FROM productos AS p
-- Opción #1 
-- SELECT p.nombre, p.precio, p.precio_descuento, c.nombre FROM productos AS p, categoria AS c (producto cartesiano multipla todas las filas de productos y todas las filas de categorias)
-- SELECT p.nombre, p.precio, p.precio_descuento, c.nombre FROM productos AS p, categoria AS c WHERE p.categoriaId = c.id; (filtrar solamente los productos que coincidan con el id de categoria)
-- SELECT p.nombre, p.precio, p.precio_descuento, c.nombre FROM productos AS p, categoria AS c WHERE (p.categoriaId = c.id) AND (c.nombre LIKE 'Gaseosas')
-- SELECT p.nombre, p.precio, p.precio_descuento, c.nombre FROM productos AS p, categoria AS c WHERE (p.categoriaId = c.id) AND (c.nombre LIKE 'Gaseosas') AND (p.precio > 33000)


-- Eliminar una tabla completa
-- DROP TABLE 'nombreTabla'
-- DROP TABLE `productos`

-- Eliminar una base de datos completa
-- DROP DATABAS 'nombreBD'
-- DROP DATABASE `educacionit`