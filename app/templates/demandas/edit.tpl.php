<div class="container mx-auto p-4 max-w-4xl">
    <h1 class="text-2xl font-bold mb-6">Editar Demanda #<?= $demanda['id'] ?></h1>

    <?php if (!empty($erro)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/demandas/atualizar/<?= $demanda['id'] ?>" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="origem" class="block text-gray-700 mb-1">Origem *</label>
                <input type="text" id="origem" name="origem" required
                    value="<?= htmlspecialchars($demanda['origem']) ?>"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="data_abertura" class="block text-gray-700 mb-1">Data de Abertura</label>
                <input type="date" id="data_abertura" name="data_abertura" required
                    value="<?= htmlspecialchars($demanda['data_abertura']) ?>"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="demandante" class="block text-gray-700 mb-1">Demandante *</label>
                <input type="text" id="demandante" name="demandante" required
                    value="<?= htmlspecialchars($demanda['demandante']) ?>"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="area" class="block text-gray-700 mb-1">Área *</label>
                <input type="text" id="area" name="area" required
                    value="<?= htmlspecialchars($demanda['area']) ?>"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div>
            <label for="tipo" class="block text-gray-700 mb-1">Tipo *</label>
            <input type="text" id="tipo" name="tipo" required
                value="<?= htmlspecialchars($demanda['tipo']) ?>"
                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label for="descricao" class="block text-gray-700 mb-1">Descrição *</label>
            <textarea id="descricao" name="descricao" rows="4" required
                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($demanda['descricao']) ?></textarea>
        </div>

        <div>
            <label for="diretriz" class="block text-gray-700 mb-1">Diretriz</label>
            <input type="text" id="diretriz" name="diretriz"
                value="<?= htmlspecialchars($demanda['diretriz']) ?>"
                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="responsavel" class="block text-gray-700 mb-1">Responsável</label>
                <input type="text" id="responsavel" name="responsavel"
                    value="<?= htmlspecialchars($demanda['responsavel'] ?? '') ?>"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="status" class="block text-gray-700 mb-1">Status *</label>
                <select id="status" name="status" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Concluído" <?= $demanda['status'] === 'Concluído' ? 'selected' : '' ?>>Concluído</option>
                    <option value="Entregue pela NBS" <?= $demanda['status'] === 'Entregue pela NBS' ? 'selected' : '' ?>>Entregue pela NBS</option>
                    <option value="Em andamento" <?= $demanda['status'] === 'Em andamento' ? 'selected' : '' ?>>Em andamento</option>
                    <option value="Aguardando Retorno da Área" <?= $demanda['status'] === 'Aguardando Retorno da Área' ? 'selected' : '' ?>>Aguardando Retorno da Área</option>
                    <option value="Aguardando Retorno NBS" <?= $demanda['status'] === 'Aguardando Retorno NBS' ? 'selected' : '' ?>>Aguardando Retorno NBS</option>
                    <option value="Aguardando Fornecedor" <?= $demanda['status'] === 'Aguardando Fornecedor' ? 'selected' : '' ?>>Aguardando Fornecedor</option>
                    <option value="Pendente" <?= $demanda['status'] === 'Pendente' ? 'selected' : '' ?>>Pendente</option>
                    <option value="Interrompido" <?= $demanda['status'] === 'Interrompido' ? 'selected' : '' ?>>Interrompido</option>
                    <option value="Não iniciado" <?= $demanda['status'] === 'Não iniciado' ? 'selected' : '' ?>>Não iniciado</option>
                    <option value="Em Desenvolvimento" <?= $demanda['status'] === 'Em Desenvolvimento' ? 'selected' : '' ?>>Em Desenvolvimento</option>
                    <option value="Gerência de Mudanças / NBS" <?= $demanda['status'] === 'Gerência de Mudanças / NBS' ? 'selected' : '' ?>>Gerência de Mudanças / NBS</option>
                    <option value="Em Homologação da Área" <?= $demanda['status'] === 'Em Homologação da Área' ? 'selected' : '' ?>>Em Homologação da Área</option>
                    <option value="Em Teste" <?= $demanda['status'] === 'Em Teste' ? 'selected' : '' ?>>Em Teste</option>
                    <option value="Aberto Chamado em NBS / Fornecedor" <?= $demanda['status'] === 'Aberto Chamado em NBS / Fornecedor' ? 'selected' : '' ?>>Aberto Chamado em NBS / Fornecedor</option>
                    <option value="Descartado" <?= $demanda['status'] === 'Descartado' ? 'selected' : '' ?>>Descartado</option>
                    <option value="Duplicado" <?= $demanda['status'] === 'Duplicado' ? 'selected' : '' ?>>Duplicado</option>
                </select>
            </div>
            
        </div>

        <div>
            <label for="observacao" class="block text-gray-700 mb-1">Observações</label>
            <textarea id="observacao" name="observacao" rows="3"
                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"><?= htmlspecialchars($demanda['observacao'] ?? '') ?></textarea>
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="/demandas" class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-100 transition duration-200">
                Cancelar
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition duration-200">
                Atualizar Demanda
            </button>
        </div>
    </form>
</div>