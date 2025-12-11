<?php
// pacientes.php
require_once 'db.php';
require_once 'helpers.php';

// título de la página (layout.php lo usará)
$title = "Pacientes";

$pdo = conectar();

// manejo de errores y mensajes flash simples
$messages = [];
$errors = [];

// acción recibida
$action = $_REQUEST['action'] ?? 'list';

// --------------------
//  CREATE / UPDATE (POST)
// --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // validar CSRF
    if (!isset($_POST['csrf']) || !csrf_validate($_POST['csrf'])) {
        $errors[] = "Token CSRF inválido. Recarga la página e intenta de nuevo.";
    } else {
        // recoger y sanear
        $id = !empty($_POST['id']) ? intval($_POST['id']) : null;
        $nombre = trim($_POST['nombre'] ?? '');
        $cedula = trim($_POST['cedula'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $fecha_nacimiento = !empty($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : null;

        // validaciones básicas
        if ($nombre === '') $errors[] = "El nombre es obligatorio.";
        if ($cedula === '') $errors[] = "La cédula es obligatoria.";

        if (empty($errors)) {
            try {
                if ($id) {
                    // update
                    $stmt = $pdo->prepare("UPDATE pacientes SET nombre = ?, cedula = ?, telefono = ?, direccion = ?, fecha_nacimiento = ? WHERE id = ?");
                    $stmt->execute([$nombre, $cedula, $telefono, $direccion, $fecha_nacimiento, $id]);
                    $messages[] = "Paciente actualizado correctamente.";
                } else {
                    // insert
                    $stmt = $pdo->prepare("INSERT INTO pacientes (nombre, cedula, telefono, direccion, fecha_nacimiento) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$nombre, $cedula, $telefono, $direccion, $fecha_nacimiento]);
                    $messages[] = "Paciente registrado correctamente.";
                }
                // redirect para evitar reenvío de formulario
                header("Location: pacientes.php");
                exit;
            } catch (PDOException $e) {
                // detectar duplicado en cedula (error SQLSTATE 23000)
                if ($e->getCode() == 23000) {
                    $errors[] = "La cédula ya existe en el sistema.";
                } else {
                    $errors[] = "Error al guardar: " . $e->getMessage();
                }
            }
        }
    }
}

// --------------------
//  DELETE (GET con confirmación)
// --------------------
if ($action === 'delete' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    // preferible usar POST para deletes, pero podemos validar referencia mediante token opcional
    try {
        $stmt = $pdo->prepare("DELETE FROM pacientes WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: pacientes.php");
        exit;
    } catch (PDOException $e) {
        $errors[] = "Error al eliminar: " . $e->getMessage();
    }
}

// --------------------
//  PREPARAR DATA PARA VISTAS
// --------------------
if ($action === 'edit' && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM pacientes WHERE id = ?");
    $stmt->execute([$id]);
    $paciente_edit = $stmt->fetch();
    if (!$paciente_edit) {
        $errors[] = "Paciente no encontrado.";
        $action = 'list';
    }
}

// listado (paginación simple opcional)
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

// búsqueda simple
$search = trim($_GET['q'] ?? '');
$params = [];
$where = "";
if ($search !== '') {
    $where = "WHERE nombre LIKE :q OR cedula LIKE :q";
    $params[':q'] = "%$search%";
}

// total
$stmt = $pdo->prepare("SELECT COUNT(*) FROM pacientes $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$pages = max(1, ceil($total / $perPage));

// obtener filas
$sql = "SELECT * FROM pacientes $where ORDER BY id DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
// bind dinámico
foreach ($params as $k=>$v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$pacientes = $stmt->fetchAll();

// --------------------
//  RENDER: generar contenido en buffer
// --------------------
ob_start();
?>

<div class="page-header">
    <h2>Pacientes</h2>
    <div>
        <a class="btn primary" href="pacientes.php?action=new"><i class="fa fa-plus"></i> Nuevo</a>
        <form style="display:inline-block; margin-left:12px;" method="get" action="pacientes.php">
            <input class="input" type="text" name="q" placeholder="Buscar por nombre o cédula" value="<?= e($search) ?>">
            <button class="btn small" type="submit">Buscar</button>
        </form>
    </div>
</div>

<?php if (!empty($messages)): ?>
    <div class="panel">
        <?php foreach ($messages as $m): ?>
            <div style="color:green; margin-bottom:6px;"><?= e($m) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="panel" style="background:#fff0f0;">
        <?php foreach ($errors as $err): ?>
            <div style="color:#b00020; margin-bottom:6px;"><?= e($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($action === 'new' || $action === 'edit'): 
    $p = $paciente_edit ?? ['id'=>'','nombre'=>'','cedula'=>'','telefono'=>'','direccion'=>'','fecha_nacimiento'=>''];
?>
    <section class="panel">
        <h3><?= $action === 'edit' ? 'Editar paciente' : 'Nuevo paciente' ?></h3>

        <form method="post" action="pacientes.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <?php if ($action === 'edit'): ?>
                <input type="hidden" name="id" value="<?= e($p['id']) ?>">
            <?php endif; ?>

            <div style="margin-bottom:8px;">
                <label>Nombre</label><br>
                <input class="input" type="text" name="nombre" value="<?= e($p['nombre']) ?>" required>
            </div>

            <div style="margin-bottom:8px;">
                <label>Cédula</label><br>
                <input class="input" type="text" name="cedula" value="<?= e($p['cedula']) ?>" required>
            </div>

            <div style="margin-bottom:8px;">
                <label>Teléfono</label><br>
                <input class="input" type="text" name="telefono" value="<?= e($p['telefono']) ?>">
            </div>

            <div style="margin-bottom:8px;">
                <label>Dirección</label><br>
                <input class="input" type="text" name="direccion" value="<?= e($p['direccion']) ?>">
            </div>

            <div style="margin-bottom:8px;">
                <label>Fecha nacimiento</label><br>
                <input class="input" type="date" name="fecha_nacimiento" value="<?= e($p['fecha_nacimiento']) ?>">
            </div>

            <button class="btn primary" type="submit"><?= $action === 'edit' ? 'Guardar cambios' : 'Crear paciente' ?></button>
            <a class="btn" href="pacientes.php">Cancelar</a>
        </form>
    </section>

<?php else: ?>

    <section class="panel">
        <div class="card">
            <table class="table">
                <thead>
                    <tr><th>ID</th><th>Nombre</th><th>Cédula</th><th>Teléfono</th><th>Registro</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                <?php if (empty($pacientes)): ?>
                    <tr><td colspan="6">No hay pacientes.</td></tr>
                <?php else: ?>
                    <?php foreach ($pacientes as $row): ?>
                        <tr>
                            <td><?= e($row['id']) ?></td>
                            <td><?= e($row['nombre']) ?></td>
                            <td><?= e($row['cedula']) ?></td>
                            <td><?= e($row['telefono']) ?></td>
                            <td><?= e($row['fecha_registro']) ?></td>
                            <td>
                                <a class="btn small" href="pacientes.php?action=edit&id=<?= e($row['id']) ?>">Editar</a>
                                <a class="btn small danger" href="pacientes.php?action=delete&id=<?= e($row['id']) ?>" onclick="return confirm('Eliminar paciente #<?= e($row['id']) ?>?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- paginación simple -->
        <div style="margin-top:12px;">
            <?php if ($pages > 1): ?>
                <?php for ($p=1;$p<=$pages;$p++): ?>
                    <a class="btn small" href="pacientes.php?page=<?= $p ?><?= $search? '&q='.urlencode($search):'' ?>"><?= $p ?></a>
                <?php endfor; ?>
            <?php endif; ?>
        </div>
    </section>

<?php endif; ?>

<?php
$content = ob_get_clean();
include 'layout.php';
