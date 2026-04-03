<?php ob_start(); ?>

<nav>
    <a href="/dashboard">Voltar</a>
</nav>

<h2>Editar Usuário</h2>

<form method="POST" action="/update">
    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
    <div class="form-group">
        <label>Nome</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
    </div>
    <div class="form-group">
        <label>E-mail</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>
    <button type="submit" class="btn">Salvar Alterações</button>
</form>

<?php 
$content = ob_get_clean();
require __DIR__ . '/layout.php';
?>
