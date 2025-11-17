<?php
require 'config.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Busca a tarefa
    $stmt = $pdo->prepare("SELECT status FROM tasks WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($task) {
        $novoStatus = $task['status'] === 'pendente' ? 'concluida' : 'pendente';

        $update = $pdo->prepare("UPDATE tasks SET status = :status WHERE id = :id");
        $update->execute([
            'status' => $novoStatus,
            'id' => $id
        ]);
    }
}

header("Location: index.php");
exit;
?>