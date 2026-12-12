<?php

require_once __DIR__ . '/../../../Config/ResponseHelper.php';
require_once __DIR__ . '/../../../Config/BaseController.php';
require_once __DIR__ . '/../../../Models/API/ModelControlHoras.php';

header('Content-Type: application/json; charset=utf-8');

class ControlHorasController extends BaseController
{
    private const DIAS_SEMANA = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo'
    ];

    private ModelControlHoras $modelo;

    public function __construct()
    {
        parent::__construct(['Desarrollo', 'Administrador', 'Gerencia', 'Proyectos', 'Supervisor', 'TalentoHumano', 'Usuario', 'Reportes', 'SSTA',"Calidad","Jefe de Producción"]);
        $this->modelo = new ModelControlHoras();
    }

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            responder(405, 'Este endpoint solamente permite GET.');
        }

        $fechaInicio = $this->fechaOpcional('fecha_inicio');
        $fechaFin = $this->fechaOpcional('fecha_fin');

        if (($fechaInicio === null) !== ($fechaFin === null)) {
            responder(400, 'fecha_inicio y fecha_fin deben enviarse juntas.');
        }

        if ($fechaInicio === null) {
            $fechaInicio = date('Y-m-d');
            $fechaFin = $fechaInicio;
        }

        if ($fechaInicio > $fechaFin) {
            responder(400, 'fecha_inicio no puede ser mayor que fecha_fin.');
        }
        if ($fechaInicio > date('Y-m-d')) {
            responder(400, 'fecha_inicio no puede ser una fecha futura.');
        }

        $idOperario = null;
        if (isset($_GET['idOperario']) && $_GET['idOperario'] !== '') {
            $valorId = $_GET['idOperario'];
            if (!is_string($valorId) && !is_int($valorId)) {
                responder(400, 'idOperario debe ser un entero positivo.');
            }
            $idOperario = filter_var(
                $valorId,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );
            if ($idOperario === false) {
                responder(400, 'idOperario debe ser un entero positivo.');
            }
        }

        try {
            $hoy = date('Y-m-d');
            $fechaCorte = min($fechaFin, $hoy);
            $empleados = $this->modelo->mdlObtenerEmpleadosActivos($idOperario);
            $horarios = $this->modelo->mdlObtenerHorarios();

            if (empty($horarios)) {
                throw new RuntimeException('No hay horarios laborales configurados.');
            }

            $horarioPorDia = [];
            foreach ($horarios as $horario) {
                $horarioPorDia[(int) $horario['DiaSemana']] = $horario;
            }

            $festivos = $fechaInicio <= $fechaCorte
                ? $this->modelo->mdlObtenerFestivos($fechaInicio, $fechaCorte)
                : [];
            $festivoPorFecha = [];
            foreach ($festivos as $festivo) {
                $festivoPorFecha[$festivo['Fecha']] = [
                    'idFestivo' => (int) $festivo['idFestivo'],
                    'Nombre' => $festivo['Nombre'],
                    'Descripcion' => $festivo['Descripcion']
                ];
            }

            $horasRegistros = $fechaInicio <= $fechaCorte
                ? $this->modelo->mdlObtenerRegistrosHoras($fechaInicio, $fechaCorte, $idOperario)
                : [];
            $novedades = $fechaInicio <= $fechaCorte
                ? $this->modelo->mdlObtenerNovedadesPeriodo($fechaInicio, $fechaCorte, $idOperario)
                : [];

            $horasPorEmpleadoDia = [];
            foreach ($horasRegistros as $registro) {
                $idEmpleado = (string) $registro['idOperario'];
                $fechaRegistro = substr((string) $registro['Fecha'], 0, 10);
                if (!isset($horasPorEmpleadoDia[$idEmpleado][$fechaRegistro])) {
                    $horasPorEmpleadoDia[$idEmpleado][$fechaRegistro] = [
                        'horas' => 0.0,
                        'registros' => []
                    ];
                }
                $horasPorEmpleadoDia[$idEmpleado][$fechaRegistro]['horas'] += (float) $registro['Horas'];
                $horasPorEmpleadoDia[$idEmpleado][$fechaRegistro]['registros'][] = [
                    'idHorasHombre' => (int) $registro['idHorasHombre'],
                    'idSupervisor' => (int) $registro['idSupervisor'],
                    'Supervisor' => $registro['Supervisor'],
                    'idProyecto' => $registro['idProyecto'],
                    'Proyecto' => $registro['Proyecto'],
                    'idLabor' => (int) $registro['idLabor'],
                    'Labor' => $registro['Labor'],
                    'tarea' => $registro['tarea'],
                    'Horas' => (float) $registro['Horas'],
                    'Notas' => $registro['Notas'],
                    'fecha_registro' => $registro['fecha_registro']
                ];
            }

            $novedadesPorEmpleadoDia = [];
            foreach ($novedades as $novedad) {
                $fechaTexto = $novedad['fecha_novedad'];
                $dia = (int) (new DateTimeImmutable($fechaTexto))->format('N');
                if (isset($horarioPorDia[$dia]) && !isset($festivoPorFecha[$fechaTexto])) {
                    $novedadesPorEmpleadoDia[$novedad['idOperario']][$fechaTexto][] = [
                        'idRegistroNovedad' => (int) $novedad['idRegistroNovedad'],
                        'IdNovedad' => (int) $novedad['IdNovedad'],
                        'Tipo' => $novedad['Tipo'],
                        'Descripcion' => $novedad['Descripcion'],
                        'rango' => $novedad['rango'],
                        'Fecha' => $fechaTexto,
                        'Horas' => $novedad['Horas'] === null
                            ? null
                            : (float) $novedad['Horas'],
                        'HorasPorDia' => $novedad['HorasPorDia'] === null
                            ? null
                            : (float) $novedad['HorasPorDia'],
                        'Notas' => $novedad['Notas']
                    ];
                }
            }

            $resumenEmpleados = [];
            $detalleDiario = [];
            $resumenGeneral = [
                'Operarios' => count($empleados),
                'DiasLaborales' => 0,
                'DiasFestivos' => 0,
                'DiasPendientes' => 0,
                'DiasConExceso' => 0,
                'HorasProgramadas' => 0.0,
                'HorasNovedad' => 0.0,
                'HorasEsperadas' => 0.0,
                'HorasRegistradas' => 0.0,
                'HorasFaltantes' => 0.0,
                'HorasExcedentes' => 0.0,
                'Registros' => 0
            ];

            foreach ($empleados as $empleado) {
                $cedula = (string) $empleado['Cedula'];
                $resumen = [
                    'idOperario' => (int) $empleado['Cedula'],
                    'Operario' => $empleado['Nombres'],
                    'DiasLaborales' => 0,
                    'DiasFestivos' => 0,
                    'DiasPendientes' => 0,
                    'DiasConExceso' => 0,
                    'HorasProgramadas' => 0.0,
                    'HorasNovedad' => 0.0,
                    'HorasEsperadas' => 0.0,
                    'HorasRegistradas' => 0.0,
                    'HorasFaltantes' => 0.0,
                    'HorasExcedentes' => 0.0,
                    'Registros' => 0
                ];

                if ($fechaInicio <= $fechaCorte) {
                    $fecha = new DateTimeImmutable($fechaInicio);
                    $ultimoDia = new DateTimeImmutable($fechaCorte);

                    while ($fecha <= $ultimoDia) {
                        $dia = (int) $fecha->format('N');
                        if (isset($horarioPorDia[$dia])) {
                            $fechaTexto = $fecha->format('Y-m-d');
                            $horario = $horarioPorDia[$dia];
                            $festivo = $festivoPorFecha[$fechaTexto] ?? null;
                            $minutosTurno = $this->minutosDesdeHora($horario['Salida'])
                                - $this->minutosDesdeHora($horario['Entrada'])
                                - (int) $horario['AlmuerzoMinutos'];
                            $horasProgramadas = $festivo === null
                                ? max(0, $minutosTurno / 60)
                                : 0.0;
                            $horasNovedad = 0.0;
                            $novedadesDia = $novedadesPorEmpleadoDia[$cedula][$fechaTexto] ?? [];
                            $novedadDiaCompleto = false;

                            foreach ($novedadesDia as $novedad) {
                                if ($novedad['HorasPorDia'] === null) {
                                    $novedadDiaCompleto = true;
                                } else {
                                    $horasNovedad += $novedad['HorasPorDia'];
                                }
                            }

                            $horasNovedad = $festivo !== null
                                ? 0.0
                                : ($novedadDiaCompleto
                                ? $horasProgramadas
                                : min($horasProgramadas, $horasNovedad));
                            $horasNovedad = round($horasNovedad, 2);
                            $horasEsperadas = max(0, $horasProgramadas - $horasNovedad);
                            $horasEsperadas = round($horasEsperadas, 2);
                            $registro = $horasPorEmpleadoDia[$cedula][$fechaTexto] ?? [
                                'horas' => 0.0,
                                'registros' => []
                            ];
                            $horasRegistradas = round($registro['horas'], 2);
                            $horasFaltantes = $festivo !== null
                                ? 0.0
                                : round(max(0, $horasEsperadas - $horasRegistradas), 2);
                            $horasExcedentes = $festivo !== null
                                ? 0.0
                                : round(max(0, $horasRegistradas - $horasEsperadas), 2);
                            if ($festivo !== null) {
                                $estado = $horasRegistradas > 0 ? 'Festivo trabajado' : 'Festivo';
                            } elseif ($horasEsperadas === 0) {
                                $estado = $horasRegistradas > 0 ? 'Exceso' : 'Novedad';
                            } else {
                                $estado = $horasFaltantes > 0
                                    ? 'Pendiente'
                                    : ($horasExcedentes > 0 ? 'Exceso' : 'Cumplido');
                            }

                            $detalleDiario[] = [
                                'Fecha' => $fechaTexto,
                                'DiaSemana' => self::DIAS_SEMANA[$dia] ?? (string) $dia,
                                'EsFestivo' => $festivo !== null,
                                'Festivo' => $festivo,
                                'idOperario' => (int) $empleado['Cedula'],
                                'Operario' => $empleado['Nombres'],
                                'Entrada' => $horario['Entrada'],
                                'Salida' => $horario['Salida'],
                                'AlmuerzoMinutos' => (int) $horario['AlmuerzoMinutos'],
                                'HorasProgramadas' => round($horasProgramadas, 2),
                                'HorasNovedad' => round($horasNovedad, 2),
                                'HorasEsperadas' => round($horasEsperadas, 2),
                                'HorasRegistradas' => $horasRegistradas,
                                'HorasFaltantes' => round($horasFaltantes, 2),
                                'HorasExcedentes' => round($horasExcedentes, 2),
                                'Registros' => count($registro['registros']),
                                'RegistrosHoras' => $registro['registros'],
                                'Estado' => $estado,
                                'Novedades' => $novedadesDia
                            ];

                            if ($festivo !== null) {
                                $resumen['DiasFestivos']++;
                            } else {
                                $resumen['DiasLaborales']++;
                            }
                            $resumen['DiasPendientes'] += $horasFaltantes > 0 ? 1 : 0;
                            $resumen['DiasConExceso'] += $horasExcedentes > 0 ? 1 : 0;
                            $resumen['HorasProgramadas'] += $horasProgramadas;
                            $resumen['HorasNovedad'] += $horasNovedad;
                            $resumen['HorasEsperadas'] += $horasEsperadas;
                            $resumen['HorasRegistradas'] += $horasRegistradas;
                            $resumen['HorasFaltantes'] += $horasFaltantes;
                            $resumen['HorasExcedentes'] += $horasExcedentes;
                            $resumen['Registros'] += count($registro['registros']);
                        }
                        $fecha = $fecha->modify('+1 day');
                    }
                }

                foreach ([
                    'HorasProgramadas',
                    'HorasNovedad',
                    'HorasEsperadas',
                    'HorasRegistradas',
                    'HorasFaltantes',
                    'HorasExcedentes'
                ] as $campo) {
                    $resumen[$campo] = round($resumen[$campo], 2);
                    $resumenGeneral[$campo] += $resumen[$campo];
                }
                $resumenGeneral['DiasLaborales'] += $resumen['DiasLaborales'];
                $resumenGeneral['DiasFestivos'] += $resumen['DiasFestivos'];
                $resumenGeneral['DiasPendientes'] += $resumen['DiasPendientes'];
                $resumenGeneral['DiasConExceso'] += $resumen['DiasConExceso'];
                $resumenGeneral['Registros'] += $resumen['Registros'];
                $resumenEmpleados[] = $resumen;
            }

            foreach ([
                'HorasProgramadas',
                'HorasNovedad',
                'HorasEsperadas',
                'HorasRegistradas',
                'HorasFaltantes',
                'HorasExcedentes'
            ] as $campo) {
                $resumenGeneral[$campo] = round($resumenGeneral[$campo], 2);
            }

            responder(200, 'Control de horas consultado correctamente.', [
                'periodo' => [
                    'fecha_inicio' => $fechaInicio,
                    'fecha_fin' => $fechaCorte,
                    'fecha_fin_solicitada' => $fechaFin
                ],
                'resumen' => $resumenGeneral,
                'empleados' => $resumenEmpleados,
                'detalle_diario' => $detalleDiario
            ]);
        } catch (Throwable $e) {
            responder(500, 'Error al consultar el control de horas: ' . $e->getMessage());
        }
    }

    private function fechaOpcional(string $campo): ?string
    {
        if (!isset($_GET[$campo]) || $_GET[$campo] === '') {
            return null;
        }

        $valor = $_GET[$campo];
        if (!is_string($valor) || !$this->esFechaValida($valor)) {
            responder(400, "$campo debe tener formato YYYY-MM-DD y ser una fecha válida.");
        }

        return $valor;
    }

    private function esFechaValida(string $fecha): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $fecha)) {
            return false;
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        $errores = DateTimeImmutable::getLastErrors();

        return $date !== false
            && $date->format('Y-m-d') === $fecha
            && ($errores === false || ($errores['warning_count'] === 0 && $errores['error_count'] === 0));
    }

    private function minutosDesdeHora(string $hora): int
    {
        [$horas, $minutos] = array_map('intval', explode(':', $hora));
        return ($horas * 60) + $minutos;
    }
}

$controller = new ControlHorasController();
$controller->handleRequest();
