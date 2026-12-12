
select * from novedades_personal;

 describe novedades_personal;

INSERT INTO `novedades_personal`
(`idOperario`, `IdNovedad`, `fecha_novedad`, `HorasPorDia`, `Notas`)
VALUES
(1073168622, 1, '2026-09-01', 8.00, 'Incapacidad médica certificada.'),
(1073168622, 1, '2026-09-02', 8.00, 'Incapacidad médica certificada.'),
(1073168622, 1, '2026-09-03', 8.00, 'Incapacidad médica certificada.'),
(11510489, 2, '2026-09-04', 8.00, 'Inducción de ingreso.'),
(11440206, 3, '2026-09-05', 8.00, 'Jornada devuelta.'),
(1192794181, 4, '2026-09-08', 4.00, 'Actividad COPASST.'),
(3225960, 5, '2026-09-09', 8.00, 'Licencia no remunerada.'),
(3225960, 5, '2026-09-10', 8.00, 'Licencia no remunerada.'),
(85155494, 6, '2026-09-11', 8.00, 'Licencia remunerada autorizada.'),
(1073230583, 7, '2026-09-12', 2.00, 'Permiso personal autorizado.'),
(80655483, 8, '2026-09-15', 2.00, 'Exámenes médicos ocupacionales periódicos.'),
(1073558426, 9, '2026-09-16', 2.00, 'Cita médica.'),
(1073511150, 10, '2026-09-17', 8.00, 'Parada de operaciones por situación especial.'),
(79203160, 11, '2026-09-18', 8.00, 'Vacaciones autorizadas.'),
(79203160, 11, '2026-09-21', 8.00, 'Vacaciones autorizadas.'),
(79203160, 11, '2026-09-22', 8.00, 'Vacaciones autorizadas.'),
(79203160, 11, '2026-09-23', 8.00, 'Vacaciones autorizadas.'),
(79203160, 11, '2026-09-24', 8.00, 'Vacaciones autorizadas.'),
(79203160, 11, '2026-09-25', 8.00, 'Vacaciones autorizadas.'),
(1045718017, 12, '2026-09-22', 4.00, 'Participación en charla de capacitación.'),
(1143438317, 13, '2026-09-23', 2.00, 'Permiso por celebración de cumpleaños.'),
(11440206, 14, '2026-09-24', 8.00, 'Capacitación técnica.'),
(1034656959, 15, '2026-09-25', 2.00, 'Permiso por actividad escolar.'),
(80657920, 16, '2026-09-29', 8.00, 'Curso de espacios confinados y trabajo en alturas.'),
(80657920, 16, '2026-09-30', 8.00, 'Curso de espacios confinados y trabajo en alturas.');


select * from novedades_personal where fecha_novedad  = '2026-10-02';