<?php
require 'db.php';
$msg='';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $type = $_POST['type'] ?? '';
    try {
        if ($type==='estudiante') {
            $nombre=$_POST['nombre_est']??''; $apellido=$_POST['apellido_est']??''; $activo=isset($_POST['activo_est'])?1:0;
            $stmt=$pdo->prepare('INSERT INTO estudiantes (nombre, apellido, activo, fecha_inscripcion) VALUES (?, ?, ?, CURDATE())');
            $stmt->execute([$nombre,$apellido,$activo]); $msg='Estudiante insertado.';
        } elseif ($type==='maestro') {
            $nombre=$_POST['nombre_mae']??''; $apellido=$_POST['apellido_mae']??''; $departamento=$_POST['departamento']??'';
            $stmt=$pdo->prepare('INSERT INTO maestros (nombre, apellido, departamento) VALUES (?, ?, ?)');
            $stmt->execute([$nombre,$apellido,$departamento]); $msg='Maestro insertado.';
        } elseif ($type==='materia') {
            $nombre=$_POST['nombre_mat']??''; $id_maestro=intval($_POST['id_maestro']??0);
            $stmt=$pdo->prepare('INSERT INTO materias (nombre, id_maestro) VALUES (?, ?)');
            $stmt->execute([$nombre,$id_maestro]); $msg='Materia insertada.';
        } elseif ($type==='horario') {
            $id_materia=intval($_POST['id_materia_h']??0); $dia=$_POST['dia']??''; $hi=$_POST['hora_inicio']??'08:00:00'; $hf=$_POST['hora_fin']??'09:30:00'; $salon=$_POST['salon']??'';
            $stmt=$pdo->prepare('INSERT INTO horarios (id_materia, dia_semana, hora_inicio, hora_fin, salon) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$id_materia, $dia, $hi, $hf, $salon]); $msg='Horario insertado.';
        } elseif ($type==='matricula') {
            $id_est=intval($_POST['id_estudiante_m']??0); $id_mat=intval($_POST['id_materia_m']??0);
            $stmt=$pdo->prepare('INSERT INTO matriculas (id_estudiante, id_materia, activo) VALUES (?, ?, 1)');
            $stmt->execute([$id_est,$id_mat]); $msg='Matrícula insertada.';
        } elseif ($type==='nota') {
            $id_matri=intval($_POST['id_matricula_n']??0); $nota=floatval($_POST['nota_val']??0);
            $stmt=$pdo->prepare('INSERT INTO notas (id_matricula, nota, fecha_registro) VALUES (?, ?, CURDATE())');
            $stmt->execute([$id_matri,$nota]); $msg='Nota insertada.';
        }
    } catch (Exception $e) { $msg='Error: '.$e->getMessage(); }
}

// fetch lists
$estudiantes = $pdo->query('SELECT id, nombre, apellido FROM estudiantes')->fetchAll();
$maestros = $pdo->query('SELECT id, nombre, apellido FROM maestros')->fetchAll();
$materias = $pdo->query('SELECT id, nombre FROM materias')->fetchAll();
$matriculas = $pdo->query('SELECT id, id_estudiante, id_materia FROM matriculas')->fetchAll();

// report
$sql = "SELECT est.id AS id_estudiante, CONCAT(est.nombre,' ',est.apellido) AS estudiante, m.nombre AS materia, CONCAT(ma.nombre,' ',ma.apellido) AS maestro, h.dia_semana, h.hora_inicio, h.hora_fin, n.nota
FROM estudiantes est
LEFT JOIN matriculas mt ON est.id = mt.id_estudiante
LEFT JOIN materias m ON mt.id_materia = m.id
LEFT JOIN maestros ma ON m.id_maestro = ma.id
LEFT JOIN horarios h ON m.id = h.id_materia
LEFT JOIN notas n ON mt.id = n.id_matricula
ORDER BY est.id";
$report = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Sistema Colegio - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container-fluid"><a class="navbar-brand" href="#">Sistema Colegio</a></div>
</nav>
<div class="container">
  <?php if($msg): ?><div class="alert alert-info"><?= htmlspecialchars($msg) ?></div><?php endif; ?>

  <ul class="nav nav-tabs" id="tabs" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#form" type="button">Formularios</button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#report" type="button">Reporte Completo</button></li>
  </ul>

  <div class="tab-content mt-3">
    <div class="tab-pane fade show active" id="form">
      <div class="row">
        <div class="col-md-6">
          <!-- Estudiante -->
          <div class="card mb-3"><div class="card-header">Registrar Estudiante</div>
            <div class="card-body">
              <form method="post"><input type="hidden" name="type" value="estudiante">
                <div class="mb-3"><label class="form-label">Nombre</label><input class="form-control" name="nombre_est" required></div>
                <div class="mb-3"><label class="form-label">Apellido</label><input class="form-control" name="apellido_est" required></div>
                <div class="mb-3"><label class="form-label">Activo</label><select class="form-select" name="activo_est"><option value="1">Sí</option><option value="0">No</option></select></div>
                <button class="btn btn-success" type="submit">Insertar Estudiante</button>
              </form>
            </div></div>

          <!-- Maestro -->
          <div class="card mb-3"><div class="card-header">Registrar Maestro</div>
            <div class="card-body">
              <form method="post"><input type="hidden" name="type" value="maestro">
                <div class="mb-3"><label class="form-label">Nombre</label><input class="form-control" name="nombre_mae" required></div>
                <div class="mb-3"><label class="form-label">Apellido</label><input class="form-control" name="apellido_mae" required></div>
                <div class="mb-3"><label class="form-label">Departamento</label><input class="form-control" name="departamento"></div>
                <button class="btn btn-success" type="submit">Insertar Maestro</button>
              </form>
            </div></div>

          <!-- Materia -->
          <div class="card mb-3"><div class="card-header">Registrar Materia</div>
            <div class="card-body">
              <form method="post"><input type="hidden" name="type" value="materia">
                <div class="mb-3"><label class="form-label">Nombre</label><input class="form-control" name="nombre_mat" required></div>
                <div class="mb-3"><label class="form-label">Maestro</label><select class="form-select" name="id_maestro" required><option value="">-- Seleccione --</option><?php foreach($maestros as $m): ?><option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nombre'].' '.$m['apellido']) ?></option><?php endforeach; ?></select></div>
                <button class="btn btn-success" type="submit">Insertar Materia</button>
              </form>
            </div></div>

        </div>

        <div class="col-md-6">
          <!-- Horario -->
          <div class="card mb-3"><div class="card-header">Registrar Horario</div>
            <div class="card-body">
              <form method="post"><input type="hidden" name="type" value="horario">
                <div class="mb-3"><label class="form-label">Materia</label><select class="form-select" name="id_materia_h" required><option value="">-- Seleccione --</option><?php foreach($materias as $mat): ?><option value="<?= $mat['id'] ?>"><?= htmlspecialchars($mat['nombre']) ?></option><?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label">Día</label><input class="form-control" name="dia" required></div>
                <div class="mb-3"><label class="form-label">Hora inicio (HH:MM:SS)</label><input class="form-control" name="hora_inicio" value="08:00:00" required></div>
                <div class="mb-3"><label class="form-label">Hora fin (HH:MM:SS)</label><input class="form-control" name="hora_fin" value="09:30:00" required></div>
                <div class="mb-3"><label class="form-label">Salón</label><input class="form-control" name="salon"></div>
                <button class="btn btn-success" type="submit">Insertar Horario</button>
              </form>
            </div></div>

          <!-- Matrícula -->
          <div class="card mb-3"><div class="card-header">Registrar Matrícula</div>
            <div class="card-body">
              <form method="post"><input type="hidden" name="type" value="matricula">
                <div class="mb-3"><label class="form-label">Estudiante</label><select class="form-select" name="id_estudiante_m" required><option value="">-- Seleccione --</option><?php foreach($estudiantes as $est): ?><option value="<?= $est['id'] ?>"><?= htmlspecialchars($est['nombre'].' '.$est['apellido']) ?></option><?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label">Materia</label><select class="form-select" name="id_materia_m" required><option value="">-- Seleccione --</option><?php foreach($materias as $mat): ?><option value="<?= $mat['id'] ?>"><?= htmlspecialchars($mat['nombre']) ?></option><?php endforeach; ?></select></div>
                <button class="btn btn-success" type="submit">Insertar Matrícula</button>
              </form>
            </div></div>

          <!-- Nota -->
          <div class="card mb-3"><div class="card-header">Registrar Nota</div>
            <div class="card-body">
              <form method="post"><input type="hidden" name="type" value="nota">
                <div class="mb-3"><label class="form-label">Matrícula</label><select class="form-select" name="id_matricula_n" required><option value="">-- Seleccione --</option><?php foreach($matriculas as $mt): ?><option value="<?= $mt['id'] ?>"><?= 'ID '.$mt['id'].' - Est '.$mt['id_estudiante'].' / Mat '.$mt['id_materia'] ?></option><?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label">Nota</label><input class="form-control" name="nota_val" required></div>
                <button class="btn btn-success" type="submit">Insertar Nota</button>
              </form>
            </div></div>

        </div>
      </div>
    </div>

    <div class="tab-pane fade" id="report">
      <div class="card">
        <div class="card-header">Reporte Completo</div>
        <div class="card-body">
          <?php if(count($report)===0): ?><p>No hay registros.</p><?php else: ?>
            <table class="table table-striped"><thead><tr><th>Estudiante</th><th>Materia</th><th>Maestro</th><th>Día</th><th>Inicio</th><th>Fin</th><th>Nota</th></tr></thead><tbody>
              <?php foreach($report as $r): ?>
                <tr>
                  <td><?= htmlspecialchars($r['estudiante'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['materia'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['maestro'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['dia_semana'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['hora_inicio'] ?? '') ?></td>
                  <td><?= htmlspecialchars($r['hora_fin'] ?? '') ?></td>
                  <td><?= $r['nota'] ?? 'N/A' ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody></table>
          <?php endif; ?>
        </div>
      </div>
    </div>

  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
