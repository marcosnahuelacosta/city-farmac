INSERT INTO categorias (id_categoria, nombre, categoria_padre_id, activo) 
VALUES
(1, 'Cuidado Personal', NULL, 1),
(2, 'Dermocosmetica y Maquillaje', NULL, 1),
(3, 'Salud y Suplementos', NULL, 1),
(4, 'Categoria Inactiva Test', NULL, 0),
(5, 'Limpieza Facial', 1, 1),
(6, 'Cuidado Capilar', 1, 1),
(7, 'Maquillaje', 2, 1),
(8, 'Proteccion Solar', 2, 1),
(9, 'Suplementos Deportivos', 3, 1),
(10, 'Primeros Auxiios', 3, 1),
(11, 'Subcategoria Oculta A', 4, 1),
(12, 'Subcateogoria Oculta B', 4, 1);


INSERT INTO marcas (id_marcas, nombre, activo)
VALUES
(1, 'Dermaglos', 1),
(2, 'Nivea', 1),
(3, 'Maybelline', 1),
(4, 'ENA', 1),
(5, 'Garnier', 1),
(6, 'Marca Inactiva Test', 1);

INSERT INTO productos (id_productos, nombre, descripcion, modelo, precio, imagen, destacado, activo, categoria_id, marca_id)
VALUES
(1, 'Proteína Whey 1kg', 'Suplemento proteico en polvo de rápida absorción para recuperación muscular.', 'True Made Vainilla', 42500.00, 'https://farmacityar.vtexassets.com/arquivos/ids/243161-1200-auto?v=638211442368130000&width=1200&height=auto&aspect=true', 1, 1, 9, 4),
(2, 'Agua Micelar Todo en 1', 'Limpiador facial suave que desmaquilla, limpia y tonifica sin enjuague.', 'Skin Active 400ml', 12800.00, 'https://farmacityar.vtexassets.com/arquivos/ids/287289-1200-auto?v=639038376102700000&width=1200&height=auto&aspect=true', 1, 1, 5, 5),
(3, 'Paleta de Sombras The Nudes', 'Doce tonos neutros altamente pigmentados para looks de día y de noche.', 'The Nudes 9.6g', 28900.00, 'https://farmacityar.vtexassets.com/arquivos/ids/183526-1200-auto?v=636861739116300000&width=1200&height=auto&aspect=true', 1, 1, 7, 3),
(4, 'Crema Hidratante Facial', 'Hidratación profunda de 24 horas con vitamina E y antioxidantes.', 'Soft Care 100ml', 15700.00, 'https://farmacityar.vtexassets.com/arquivos/ids/253279-1200-auto?v=638465524078670000&width=1200&height=auto&aspect=true', 1, 1, 5, 2),
(5, 'Protector Solar FPS 50', 'Alta protección contra rayos UVA/UVB, resistente al agua y textura ligera.', 'Solar Emulsión 250ml', 22100.00, 'https://farmacityar.vtexassets.com/arquivos/ids/250027-1200-auto?v=638373853079000000&width=1200&height=auto&aspect=true', 1, 1, 8, 1),
(6, 'Shampoo Nutritivo Óleo Extraordinario', 'Nutrición intensa y brillo para cabello seco o dañado.', 'Fructis 350ml', 9900.00, 'https://farmacityar.vtexassets.com/arquivos/ids/247190-1200-auto?v=638356782103400000&width=1200&height=auto&aspect=true', 0, 1, 6, 5),
(7, 'Apósitos Adhesivos Transparentes', 'Protección discreta e impermeable para pequeñas heridas superficiales.', 'Caja x 20 un.', 3500.00, 'https://farmacityar.vtexassets.com/arquivos/ids/212351-1200-auto?v=637604671408000000&width=1200&height=auto&aspect=true', 0, 1, 10, 1),
(8, 'Creatina Monohidratada Micronizada', 'Mejora el rendimiento físico y la fuerza en entrenamientos de alta intensidad.', 'Pura 300g', 36900.00, 'https://farmacityar.vtexassets.com/arquivos/ids/243161-1200-auto?v=638211442368130000&width=1200&height=auto&aspect=true', 1, 1, 9, 4),
(9, 'Máscara de Pestañas Lash Sensational', 'Efecto abanico con cepillo curvo de múltiples cerdas.', 'Sky High Black', 24500.00, 'https://farmacityar.vtexassets.com/arquivos/ids/183526-1200-auto?v=636861739116300000&width=1200&height=auto&aspect=true', 1, 1, 7, 3),
(10, 'Gel de Limpieza Purificante', 'Elimina el exceso de sebo e impurezas sin resecar la piel.', 'Equilibrio 150g', 14200.00, 'https://farmacityar.vtexassets.com/arquivos/ids/287289-1200-auto?v=639038376102700000&width=1200&height=auto&aspect=true', 0, 1, 5, 1),
(11, 'Protector Solar Toque Seco FPS 50', 'Acabado mate sin brillo ideal para pieles mixtas a grasas.', 'Toque Seco 50g', 25800.00, 'https://farmacityar.vtexassets.com/arquivos/ids/250027-1200-auto?v=638373853079000000&width=1200&height=auto&aspect=true', 0, 1, 8, 1),
(12, 'Acondicionador Reparación Total', 'Desenreda al instante y sella puntas abiertas.', 'Fructis 350ml', 10200.00, 'https://farmacityar.vtexassets.com/arquivos/ids/247190-1200-auto?v=638356782103400000&width=1200&height=auto&aspect=true', 0, 1, 6, 5),
(13, 'Crema Corporal Nutritiva', 'Fórmula enriquecida con aceite de almendras para piel extra seca.', 'Milk Nutritiva 400ml', 13900.00, 'https://farmacityar.vtexassets.com/arquivos/ids/253279-1200-auto?v=638465524078670000&width=1200&height=auto&aspect=true', 0, 1, 5, 2),
(14, 'Labial Líquido SuperStay Matte Ink', 'Color intenso de larga duración hasta 16 horas sin transferir.', 'Pioneer 5ml', 19800.00, 'https://farmacityar.vtexassets.com/arquivos/ids/183526-1200-auto?v=636861739116300000&width=1200&height=auto&aspect=true', 0, 1, 7, 3),
(15, 'Pre-Entreno Beta Alanina & Cafeína', 'Energía explosiva y enfoque mental para rutinas exigentes.', 'Energy Fruit Punch', 29400.00, 'https://farmacityar.vtexassets.com/arquivos/ids/243161-1200-auto?v=638211442368130000&width=1200&height=auto&aspect=true', 0, 1, 9, 4),
(16, 'Vendas Elásticas de Compresión', 'Soporte articular ligero y respirable para esguinces leves.', '7cm x 3m', 4800.00, 'https://farmacityar.vtexassets.com/arquivos/ids/212351-1200-auto?v=637604671408000000&width=1200&height=auto&aspect=true', 0, 1, 10, 1),
(17, 'Post Solar Gel Refrescante con Aloe', 'Calma, hidrata y prolonga el bronceado después de la exposición solar.', 'Aloe Vera 200g', 16400.00, 'https://farmacityar.vtexassets.com/arquivos/ids/250027-1200-auto?v=638373853079000000&width=1200&height=auto&aspect=true', 1, 1, 8, 1),
(18, 'Mascarilla Capilar Hidratación Intensa', 'Tratamiento intensivo en 3 minutos con extracto de palta.', 'Hair Food 350ml', 14900.00, 'https://farmacityar.vtexassets.com/arquivos/ids/247190-1200-auto?v=638356782103400000&width=1200&height=auto&aspect=true', 0, 1, 6, 5),
-- Productos de prueba para reglas de visibilidad
(19, 'Producto Inactivo Directo', 'No debe verse en el front porque activo = 0.', 'Test Off', 10000.00, 'https://farmacityar.vtexassets.com/arquivos/ids/253279-1200-auto?v=638465524078670000&width=1200&height=auto&aspect=true', 1, 0, 5, 2),
(20, 'Producto con Marca Inactiva', 'No debe verse en el front porque su marca está inactiva.', 'Test Marca Off', 18000.00, 'https://farmacityar.vtexassets.com/arquivos/ids/253279-1200-auto?v=638465524078670000&width=1200&height=auto&aspect=true', 0, 1, 5, 6),
(21, 'Producto con Categoría Padre Inactiva', 'No debe verse porque pertenece a subcategoría 11 cuyo padre (4) está inactivo.', 'Test Cat Padre Off', 21000.00, 'https://farmacityar.vtexassets.com/arquivos/ids/253279-1200-auto?v=638465524078670000&width=1200&height=auto&aspect=true', 1, 1, 11, 1),
(22, 'Corrector Líquido Fit Me', 'Cobertura natural que unifica el tono y disimula ojeras.', 'Tono 20 Sand', 17500.00, 'https://farmacityar.vtexassets.com/arquivos/ids/183526-1200-auto?v=636861739116300000&width=1200&height=auto&aspect=true', 0, 1, 7, 3);


INSERT INTO comentarios (producto_id, email, comentario, ranking, ip, aprobado, fecha_creacion) VALUES
(1, 'maria.gomez@gmail.com', 'Excelente disolución y sabor muy rico, no deja grumos.', 5, '190.18.45.12', 1, '2026-10-01 10:15:00'),
(1, 'lucas.fernandez@hotmail.com', 'Muy buena relación precio-calidad, la vuelvo a comprar.', 5, '181.46.112.89', 1, '2026-10-03 14:22:00'),
(1, 'sofia.perez@yahoo.com', 'Llegó rápido pero el envase vino un poco abollado.', 4, '190.210.33.41', 1, '2026-10-05 09:40:00'),
(1, 'spam.bot@mail.ru', 'Comentario pendiente de revisión por moderador.', 1, '45.22.19.100', 0, '2026-10-06 18:05:00'),
(2, 'carla.ruiz@gmail.com', 'Saca todo el maquillaje a prueba de agua sin irritar los ojos.', 5, '186.13.90.21', 1, '2026-10-02 11:30:00'),
(2, 'andres.silva@gmail.com', 'Rinde muchísimo, el frasco grande dura meses.', 4, '190.55.120.77', 1, '2026-10-04 16:10:00'),
(2, 'valentina.m@gmail.com', 'Me encanta que no deje sensación grasosa.', 5, '181.23.67.14', 1, '2026-10-07 20:15:00'),
(2, 'usuario.pendiente@test.com', 'Aún no fue aprobado este comentario.', 3, '190.12.34.56', 0, '2026-10-08 08:00:00'),
(3, 'camila.torres@gmail.com', 'Los tonos satinados pigmentan increíble.', 5, '181.99.10.45', 1, '2026-10-01 19:50:00'),
(3, 'julieta.sosa@gmail.com', 'Muy práctica para llevar en la cartera.', 4, '190.17.88.92', 1, '2026-10-06 12:12:00'),
(3, 'micaela.diaz@gmail.com', 'Esperaba un poco más de duración en los tonos mate.', 3, '186.19.44.30', 0, '2026-10-09 15:45:00'),
(4, 'roberto.mendez@gmail.com', 'La uso todos los días después de afeitarme, súper fresca.', 5, '190.48.71.19', 1, '2026-10-03 08:30:00'),
(4, 'elena.castro@gmail.com', 'Clásica y efectiva, hidrata sin tapar los poros.', 4, '181.110.5.63', 1, '2026-10-05 17:00:00'),
(4, 'diego.ramirez@gmail.com', 'Buena crema por su precio.', 4, '190.220.14.8', 0, '2026-10-10 11:20:00'),
(5, 'laura.benitez@gmail.com', 'Indispensable para el verano, no deja la piel blanca.', 5, '186.18.200.11', 1, '2026-10-02 13:45:00'),
(5, 'martin.acosta@gmail.com', 'Muy buena protección incluso en horas pico.', 5, '190.30.91.54', 1, '2026-10-04 10:05:00'),
(5, 'paula.romero@gmail.com', 'Se absorbe rápido y tiene aroma suave.', 4, '181.44.78.29', 1, '2026-10-08 16:30:00'),
(5, 'anonimo@test.com', 'Pendiente de moderación.', 2, '190.11.22.33', 0, '2026-10-11 09:10:00'),
(6, 'florencia.vega@gmail.com', 'Deja el pelo súper suave y con rico perfume.', 4, '186.22.61.99', 1, '2026-10-03 21:00:00'),
(6, 'natalia.ortiz@gmail.com', 'Buen shampoo de uso diario.', 3, '190.19.83.47', 0, '2026-10-07 14:15:00'),
(7, 'jorge.navarro@gmail.com', 'Pegan muy bien y no se despegan al lavarse las manos.', 4, '181.88.12.70', 1, '2026-10-01 12:00:00'),
(8, 'federico.luna@gmail.com', 'Se nota la diferencia en el gimnasio a las dos semanas.', 5, '190.51.66.84', 1, '2026-10-05 18:40:00'),
(8, 'gonzalo.rios@gmail.com', 'Excelente pureza, sin sabor agregado.', 5, '186.14.77.32', 1, '2026-10-09 09:25:00'),
(8, 'sebastian.paz@gmail.com', 'Todavía probándola, por ahora bien.', 4, '190.24.15.61', 0, '2026-10-12 13:50:00'),
(9, 'agustina.molina@gmail.com', 'Alarga muchísimo las pestañas sin dejar grumos.', 5, '181.31.94.18', 1, '2026-10-04 15:10:00'),
(9, 'rocio.herrera@gmail.com', 'La mejor máscara de farmacia que probé.', 5, '190.60.42.73', 1, '2026-10-08 19:35:00'),
(10, 'brenda.suarez@gmail.com', 'Deja la cara fresca y limpia.', 4, '186.25.89.10', 1, '2026-10-06 10:50:00'),
(11, 'veronica.campos@gmail.com', 'Ideal para piel grasa, cero brillo.', 5, '190.15.73.28', 1, '2026-10-07 11:40:00'),
(14, 'daniela.ibanez@gmail.com', 'No se corre ni comiendo, un diez.', 5, '181.72.39.85', 1, '2026-10-09 22:10:00'),
(15, 'nicolas.ferreyra@gmail.com', 'Te da un empujón bárbaro para entrenar temprano.', 4, '190.41.58.96', 0, '2026-10-11 07:45:00'),
(17, 'gabriela.medina@gmail.com', 'Alivia al toque después de tomar sol.', 5, '186.33.17.64', 1, '2026-10-10 18:20:00'),
(22, 'romina.alvarez@gmail.com', 'Cubre muy bien sin marcar líneas de expresión.', 4, '190.28.64.51', 0, '2026-10-12 16:05:00');