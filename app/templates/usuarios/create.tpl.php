
<div class="container mx-auto p-4 max-w-md">
    <h1 class="text-2xl font-bold mb-6">Novo Usuário</h1>
    
    <?php if (!empty($erro)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="/usuarios/store" class="space-y-4">
        <div>
            <label for="nome" class="block mb-1">Nome *</label>
            <input type="text" id="nome" name="nome" required
                   value="<?= htmlspecialchars($dados['nome'] ?? '') ?>"
                   class="w-full px-3 py-2 border rounded">
        </div>
        
        <div>
            <label for="email" class="block mb-1">Email *</label>
            <input type="email" id="email" name="email" required
                   value="<?= htmlspecialchars($dados['email'] ?? '') ?>"
                   class="w-full px-3 py-2 border rounded">
        </div>
        
        <div>
            <label for="senha" class="block mb-1">Senha *</label>
            <input type="password" id="senha" name="senha" required
                   class="w-full px-3 py-2 border rounded">
        </div>
        
        <div class="flex justify-end space-x-3">
            <a href="/usuarios" class="px-4 py-2 border rounded">Cancelar</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                Salvar Usuário
            </button>
        </div>
    </form>
</div>