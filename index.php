<?php
require 'config.php';

// Busca todas as tarefas
$stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Tarefas (PHP + MySQL)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Gerenciador de Tarefas</h1>
    
    <form action="add.php" method="POST" class="form">
        <input type="text" name="title" placeholder="Digite uma nova tarefa..." required>
        <button type="submit">Adicionar</button>
    </form>
    
    <h2>Tarefas</h2>
    
    <?php if (empty($tasks)): ?>
        
        <p>Nenhuma tarefa cadastrada.</p>
        
        <?php else: ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Tarefa</th>
                        <th>Status</th>
                        <th>Criada em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    
                
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['title']); ?></td>
                        <td><?= $task['status'] === 'concluida' ? 'Concluída' : 'Pendente'; ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($task['created_at'])); ?></td>
                        
                        <td>
                            <a class="Alternate" href="update.php?id=<?= $task['id']; ?>">Alternar status</a>
                            <a class="delete" href="delete.php?id=<?= $task['id']; ?>">Excluir</a>
                        </td>
                    </tr>
                    
                    <?php endforeach; ?>
                </tbody>
            
            </table>
            
            <?php endif; ?>
</body>
</html>
