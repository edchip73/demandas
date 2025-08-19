<div class="container mx-auto p-4 max-w-3xl">
    <h1 class="text-2xl font-bold mb-6">Confirmar Exclusão</h1>
    
    <?php if (!empty($erro)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <p class="mb-4">Tem certeza que deseja excluir a demanda <strong>"<?= htmlspecialchars($demanda['titulo']) ?>"</strong>?</p>
        
        <div class="flex justify-end space-x-3">
            <a href="/demandas" class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-100">
                Cancelar
            </a>
            <form method="POST" action="/demandas/excluir/<?= $demanda['id'] ?>" 
                  id="formExcluir" class="inline">
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                    Confirmar Exclusão
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('formExcluir').addEventListener('submit', function(e) {
    if (!confirm('Esta ação não pode ser desfeita. Confirmar exclusão?')) {
        e.preventDefault(); // Cancela o submit se o usuário disser "Não"
    }
});
</script>