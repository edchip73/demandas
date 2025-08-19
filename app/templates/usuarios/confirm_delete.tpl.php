
<div class="container mx-auto p-4 max-w-md">
    <h1 class="text-2xl font-bold mb-6">Confirmar Exclusão</h1>
    
    <?php if (!empty($erro)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <p class="mb-4">Tem certeza que deseja excluir o usuário <strong><?= htmlspecialchars($usuario['nome']) ?></strong>?</p>
        
        <form method="POST" action="/usuarios/excluir/<?= $usuario['id'] ?>" class="flex justify-end space-x-3">
            <a href="/usuarios" class="px-4 py-2 border rounded">Cancelar</a>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded">
                Confirmar Exclusão
            </button>
        </form>
    </div>
</div>