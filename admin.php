<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';

if (isset($_POST['salir'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (isset($_POST['password'])) {
    if (hash_equals(ADMIN_PASSWORD, (string) $_POST['password'])) {
        $_SESSION['admin'] = true;
    } else {
        $error = 'Contraseña incorrecta.';
    }
}

if (empty($_SESSION['admin'])): ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Agenda | Barbería Elite</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;background:#111;color:#fff;font-family:Arial}.box{width:min(390px,88%);padding:32px;background:#181818;border:1px solid #c59d5f55;border-radius:20px;box-shadow:0 20px 50px #0008}h1{color:#c59d5f;text-align:center}input,button{box-sizing:border-box;width:100%;padding:14px;border-radius:10px;font-size:16px}input{background:#282828;border:1px solid #444;color:#fff;margin:12px 0}button{border:0;background:#c59d5f;color:#111;font-weight:bold;cursor:pointer}.error{color:#ff9b9b}</style></head><body><form class="box" method="post"><h1>Agenda privada</h1><p>Ingresa la contraseña configurada en <code>config.php</code>.</p><?php if (!empty($error)) echo '<p class="error">' . htmlspecialchars($error) . '</p>'; ?><input type="password" name="password" placeholder="Contraseña" required autofocus><button>Entrar</button></form></body></html>
<?php exit; endif;

if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
if (isset($_POST['estado'], $_POST['id']) && hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    $estado = $_POST['estado'];
    if (in_array($estado, ['Pendiente', 'Confirmada', 'Cancelada'], true)) {
        db()->prepare('UPDATE citas SET estado = :estado WHERE id = :id')->execute(['estado' => $estado, 'id' => (int) $_POST['id']]);
    }
}
// Próximas citas
$stmt = db()->prepare("
    SELECT *
    FROM citas
    WHERE fecha >= CURDATE()
    ORDER BY fecha ASC, hora ASC
");
$stmt->execute();
$proximas = $stmt->fetchAll();

// Historial
$stmt = db()->prepare("
    SELECT *
    FROM citas
    WHERE fecha < CURDATE()
    ORDER BY fecha DESC, hora DESC
");
$stmt->execute();
$historial = $stmt->fetchAll();
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Agenda | Barbería Elite</title>
<style>body{margin:0;background:#111;color:#eee;font-family:Arial;padding:25px}header{max-width:1150px;margin:auto;display:flex;align-items:center;justify-content:space-between;gap:15px}h1{color:#c59d5f}
h2{

    color:#c59d5f;

    margin-top:45px;

    margin-bottom:15px;

}

table{

    margin-bottom:45px;

}

/*=========================================
HISTORIAL ACORDEÓN
=========================================*/

.historial-card{

    background:#1c1c1c;

    border-radius:18px;

    overflow:hidden;

    margin-top:40px;

    border:1px solid #2c2c2c;

}

.historial-header{

    display:flex;

    justify-content:space-between;

    align-items:center;

    padding:20px 25px;

    cursor:pointer;

    transition:.3s;

}

.historial-header:hover{

    background:#232323;

}

.historial-header h2{

    margin:0;

    color:#c59d5f;

    font-size:22px;

}

.flecha{

    font-size:28px;

    color:#c59d5f;

    transition:.35s;

}

.historial-body{

    max-height:0;

    overflow:hidden;

    transition:max-height .45s ease;

}

.historial-card.active .historial-body{

    max-height:2000px;

}

.historial-card.active .flecha{

    transform:rotate(45deg);

}
button,select{padding:9px;border-radius:8px;border:0}button{background:#c59d5f;color:#111;font-weight:bold;cursor:pointer}table{width:min(1150px,100%);margin:25px auto;border-collapse:collapse;background:#1c1c1c;overflow:hidden;border-radius:12px}th,td{padding:12px;text-align:left;border-bottom:1px solid #333}th{color:#e3bd7a}@media(max-width:750px){body{padding:12px}table{font-size:13px}th,td{padding:8px} .optional{display:none}}</style></head><body><header><div><h1>Agenda de citas</h1>
<p><?= count($proximas) ?> cita(s) próximas</p>
</div><form method="post">
    <button name="salir">Cerrar sesión</button>
</form></header>
<h2 style="color:#c59d5f;margin-top:35px;">
📅 Próximas citas
</h2>

<table>

<thead>

<tr>

<th>Fecha</th>
<th>Hora</th>
<th>Cliente</th>
<th class="optional">Teléfono</th>
<th>Servicio</th>
<th>Barbero</th>
<th>Estado</th>

</tr>

</thead>

<tbody>

<?php foreach($proximas as $cita): ?>

<tr>

<td><?= htmlspecialchars($cita['fecha']) ?></td>

<td><?= htmlspecialchars(substr($cita['hora'],0,5)) ?></td>

<td><?= htmlspecialchars($cita['nombre'].' '.$cita['apellido']) ?></td>

<td class="optional"><?= htmlspecialchars($cita['telefono']) ?></td>

<td><?= htmlspecialchars($cita['servicio']) ?></td>

<td><?= htmlspecialchars($cita['barbero']) ?></td>

<td>

<form method="post">

<input
type="hidden"
name="csrf"
value="<?= $_SESSION['csrf'] ?>">

<input
type="hidden"
name="id"
value="<?= (int)$cita['id'] ?>">

<select
name="estado"
onchange="this.form.submit()">

<option value="Pendiente" <?= $cita['estado']=="Pendiente"?"selected":"" ?>>

Pendiente

</option>

<option value="Confirmada" <?= $cita['estado']=="Confirmada"?"selected":"" ?>>

Confirmada

</option>

<option value="Cancelada" <?= $cita['estado']=="Cancelada"?"selected":"" ?>>

Cancelada

</option>

</select>

</form>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>


<div class="historial-card">

    <div class="historial-header">

        <h2>📚 Historial de citas</h2>

        <span class="flecha">+</span>

    </div>

    <div class="historial-body">

        <table>

            <thead>

<tr>

<th>Fecha</th>
<th>Hora</th>
<th>Cliente</th>
<th class="optional">Teléfono</th>
<th>Servicio</th>
<th>Barbero</th>
<th>Estado</th>

</tr>

</thead>

<tbody>

<?php foreach($historial as $cita): ?>

<tr>

<td><?= htmlspecialchars($cita['fecha']) ?></td>

<td><?= htmlspecialchars(substr($cita['hora'],0,5)) ?></td>

<td><?= htmlspecialchars($cita['nombre'].' '.$cita['apellido']) ?></td>

<td class="optional"><?= htmlspecialchars($cita['telefono']) ?></td>

<td><?= htmlspecialchars($cita['servicio']) ?></td>

<td><?= htmlspecialchars($cita['barbero']) ?></td>

<td><?= htmlspecialchars($cita['estado']) ?></td>

</tr>

<?php endforeach; ?>
<script>

const historial = document.querySelector(".historial-card");

const encabezado = document.querySelector(".historial-header");

encabezado.addEventListener("click",()=>{

    historial.classList.toggle("active");

});

</script>
</tbody>

    </table>
    </div>
</div>

