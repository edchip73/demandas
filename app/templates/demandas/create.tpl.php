<div class="container mx-auto p-4 max-w-4xl">
    <h1 class="text-2xl font-bold mb-6">Nova Demanda</h1>

    <?php if (!empty($erro)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/demandas/store" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="origem" class="block text-gray-700 mb-1">Origem *</label>
                <input type="text" id="origem" name="origem" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="data_abertura" class="block text-gray-700 mb-1">Data de Abertura *</label>
                <input type="date" id="data_abertura" name="data_abertura" required
                    value="<?= date('Y-m-d') ?>"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="demandante" class="block text-gray-700 mb-1">Demandante *</label>
                <input type="text" id="demandante" name="demandante" required
                    value="<?= $this->session->get('usuario_nome') ?? '' ?>"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="area" class="block text-gray-700 mb-1">Área *</label>
                <input type="text" id="area" name="area" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="tipo" class="block text-gray-700 mb-1">Tipo *</label>
                <input type="text" id="tipo" name="tipo" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div>
            <label for="descricao" class="block text-gray-700 mb-1">Descrição *</label>
            <textarea id="descricao" name="descricao" rows="4" required
                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <div>
            <label for="diretriz" class="block text-gray-700 mb-1">Diretriz</label>
            <input type="text" id="diretriz" name="diretriz"
                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="responsavel" class="block text-gray-700 mb-1">Responsável</label>
                <input type="text" id="responsavel" name="responsavel"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label for="status" class="block text-gray-700 mb-1">Status *</label>
                <select id="status" name="status" required
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Pendente" selected>Pendente</option>
                    <option value="Em andamento">Em andamento</option>
                    <option value="Descartado">Descartado</option>
                    <option value="Não iniciado">Não iniciado</option>
                    <option value="Em Desenvolvimento">Em Desenvolvimento</option>
                    <option value="Aguardando Retorno da Área">Aguardando Retorno da Área</option>
                    <option value="Interrompido">Interrompido</option>
                    <option value="Gerência de Mudanças / NBS">Gerência de Mudanças / NBS</option>
                    <option value="Aguardando Retorno NBS">Aguardando Retorno NBS</option>
                    <option value="Em Homologação da Área">Em Homologação da Área</option>
                    <option value="Aberto Chamado em NBS / Fornecedor">Aberto Chamado em NBS / Fornecedor</option>
                    <option value="Em Teste">Em Teste</option>
                    <option value="Aguardando Fornecedor">Aguardando Fornecedor</option>
                    <option value="Entregue pela NBS">Entregue pela NBS</option>
                    <option value="Concluído">Concluído</option>
                </select>
            </div>
        </div>

        <div>
            <label for="observacao" class="block text-gray-700 mb-1">Observações</label>
            <textarea id="observacao" name="observacao" rows="3"
                class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <div class="flex justify-end space-x-3 pt-4">
            <a href="/demandas" class="px-4 py-2 border rounded text-gray-700 hover:bg-gray-100 transition duration-200">
                Cancelar
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition duration-200">
                Salvar Demanda
            </button>
        </div>
    </form>
</div>