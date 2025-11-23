<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 Gerenciador de Tarefas</h1>
            <p>Gerencie suas tarefas com facilidade!</p>                                            
        </div>
        
        <div class="form-container">
            <h2>➕ Adicionar Nova Tarefa</h2>
            <form id="taskForm" method="POST" action="">
                <div class="form-group">
                    <label for="titulo">Título:</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Digite o título da tarefa" required>
                </div>
                
                <div class="form-group">
                    <label for="descricao">Descrição:</label>
                    <textarea id="descricao" name="descricao" rows="3" placeholder="Descreva a tarefa..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="prioridade">Prioridade:</label>
                    <select id="prioridade" name="prioridade">
                        <option value="baixa">🟢 Baixa</option>
                        <option value="media" selected>🟡 Média</option>
                        <option value="alta">🔴 Alta</option>
                    </select>
                </div>
                
                <button type="submit" name="adicionar">✅ Adicionar Tarefa</button>
            </form>
        </div>
        
        <div class="tasks-container">
            <h2>📋 Minhas Tarefas 
                <?php
                session_start();
                if (isset($_SESSION['tarefas']) && count($_SESSION['tarefas']) > 0) {
                    echo '<span class="task-count">(' . count($_SESSION['tarefas']) . ')</span>';
                }
                ?>
            </h2>
            
            <?php
            // Inicializar array de tarefas na sessão
            if (!isset($_SESSION['tarefas'])) {
                $_SESSION['tarefas'] = [];
            }
            
            // Adicionar nova tarefa
            if (isset($_POST['adicionar']) && !empty($_POST['titulo'])) {
                $novaTarefa = [
                    'id' => uniqid(),
                    'titulo' => htmlspecialchars($_POST['titulo']),
                    'descricao' => htmlspecialchars($_POST['descricao']),
                    'prioridade' => $_POST['prioridade'],
                    'concluida' => false,
                    'data_criacao' => date('d/m/Y H:i')
                ];
                
                array_unshift($_SESSION['tarefas'], $novaTarefa);
                
                // Redirecionar para evitar reenvio do formulário

                echo '<script>window.location.href = "index.php";</script>';
                exit;
            }
            
            // Marcar tarefa como concluída

            if (isset($_GET['concluir'])) {
                $id = $_GET['concluir'];
                foreach ($_SESSION['tarefas'] as &$tarefa) {
                    if ($tarefa['id'] == $id) {
                        $tarefa['concluida'] = true;
                        break;
                    }
                }
                
                echo '<script>window.location.href = "index.php";</script>';
                exit;
            }
            
            // Excluir tarefa
            if (isset($_GET['excluir'])) {
                $id = $_GET['excluir'];
                foreach ($_SESSION['tarefas'] as $key => $tarefa) {
                    if ($tarefa['id'] == $id) {
                        unset($_SESSION['tarefas'][$key]);
                        break;
                    }
                }
                
                echo '<script>window.location.href = "index.php";</script>';
                exit;
            }
            
            // Limpar todas as tarefas
            if (isset($_GET['limpar_tudo'])) {
                $_SESSION['tarefas'] = [];
                echo '<script>window.location.href = "index.php";</script>';
                exit;
            }
            
            // Exibir tarefas
            if (empty($_SESSION['tarefas'])) {
                echo '<div class="no-tasks">';
                echo ' Sem tarefa';
                echo '<p>Adicione sua primeira tarefa usando o formulário acima!</p>';
                echo '</div>';
            } else {
                echo '<div class="tasks-actions">';
                echo '<a href="?limpar_tudo" class="btn btn-limpar" onclick="return confirm(\'Tem certeza que deseja excluir TODAS as tarefas?\')">🗑️ Limpar Todas</a>';
                echo '</div>';
                
                echo '<div class="tasks-list">';
                
                // Contadores para estatísticas
                $total = count($_SESSION['tarefas']);
                $concluidas = 0;
                $pendentes = 0;
                
                foreach ($_SESSION['tarefas'] as $tarefa) {
                    if ($tarefa['concluida']) {
                        $concluidas++;
                    } else {
                        $pendentes++;
                    }
                    
                    $classeTarefa = $tarefa['concluida'] ? 'concluida' : '';
                    $classePrioridade = 'prioridade-' . $tarefa['prioridade'];
                    $iconePrioridade = $tarefa['prioridade'] == 'alta' ? '🔴' : ($tarefa['prioridade'] == 'media' ? '🟡' : '🟢');
                    
                    echo '<div class="task-item ' . $classeTarefa . ' ' . $classePrioridade . '">';
                    echo '<div class="task-content">';
                    echo '<div class="task-header">';
                    echo '<h3>' . $tarefa['titulo'] . '</h3>';
                    echo '<span class="prioridade-icon">' . $iconePrioridade . '</span>';
                    echo '</div>';
                    echo '<p>' . ($tarefa['descricao'] ?: '<em>Sem descrição</em>') . '</p>';
                    echo '<div class="task-meta">';
                    echo '<span class="data">📅 ' . $tarefa['data_criacao'] . '</span>';
                    echo '<span class="status ' . ($tarefa['concluida'] ? 'concluido' : 'pendente') . '">';
                    echo $tarefa['concluida'] ? '✅ Concluída' : '⏳ Pendente';
                    echo '</span>';
                    echo '</div>';
                    echo '</div>';
                    
                    echo '<div class="task-actions">';
                    if (!$tarefa['concluida']) {
                        echo '<a href="?concluir=' . $tarefa['id'] . '" class="btn btn-concluir" title="Marcar como concluída">✅</a>';
                    }
                    echo '<a href="?excluir=' . $tarefa['id'] . '" class="btn btn-excluir" title="Excluir tarefa" onclick="return confirm(\'Tem certeza que deseja excluir esta tarefa?\')">🗑️</a>';
                    echo '</div>';
                    echo '</div>';
                }
                
                echo '</div>';
                
                // Estatísticas
                echo '<div class="stats">';
                echo '<div class="stat-item">';
                echo '<span class="stat-number">' . $total . '</span>';
                echo '<span class="stat-label">Total</span>';
                echo '</div>';
                echo '<div class="stat-item">';
                echo '<span class="stat-number pendente">' . $pendentes . '</span>';
                echo '<span class="stat-label">Pendentes</span>';
                echo '</div>';
                echo '<div class="stat-item">';
                echo '<span class="stat-number concluido">' . $concluidas . '</span>';
                echo '<span class="stat-label">Concluídas</span>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
        
    </div>
    
    <script src="script.js"></script>
</body>
</html>



















