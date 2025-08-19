<div class="max-w-md mx-auto bg-white p-8 rounded shadow">

    <img src="<?= asset('/image/vbconsult.png') ?>" alt="vb">
    
    <?php if (!empty($erro)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="/login">
        <div class="mb-4">
            <label for="email" class="block text-gray-700 mb-2">E-mail</label>
            <input type="email" id="email" name="email" required
                   class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <div class="mb-6">
            <label for="senha" class="block text-gray-700 mb-2">Senha</label>
            <input type="password" id="senha" name="senha" required
                   class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        
        <button type="submit" class="w-full bg-blue-950 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
            Entrar
        </button>
    </form>
</div>