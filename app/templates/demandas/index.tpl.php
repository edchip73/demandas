<div class="container mx-auto p-2 sm:p-4">
    <!-- Cabeçalho e Busca -->
    <div class="flex flex-col gap-3 mb-4 sm:mb-6">
        <div class="w-full">
            <h1 class="text-xl sm:text-2xl font-bold">Lista de Demandas</h1>
            <?php if (!empty($termoBusca)): ?>
                <p class="text-xs sm:text-sm text-gray-600">Resultados para: "<?= htmlspecialchars($termoBusca) ?>"</p>
            <?php endif; ?>
        </div>

        <div class="w-full flex flex-col sm:flex-row gap-2">
            <form method="GET" action="/demandas" class="flex-1">
                <div class="relative">
                    <input type="text" name="busca" placeholder="Pesquisar"
                        value="<?= !empty($termoBusca) ? htmlspecialchars($termoBusca) : '' ?>"
                        class="w-full px-3 py-1 sm:px-4 sm:py-2 border rounded-lg focus:outline-none focus:ring-1 sm:focus:ring-2 focus:ring-blue-500 text-sm sm:text-base">
                    <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </form>
            <a href="/demandas/nova" class="bg-blue-950 hover:bg-blue-700 text-white font-medium py-1 px-3 sm:py-2 sm:px-4 rounded-lg transition duration-200 whitespace-nowrap text-sm sm:text-base text-center">
                Nova Demanda
            </a>
        </div>
    </div>

    <?php if (empty($demandas)): ?>
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-3 mb-4 rounded text-sm sm:text-base">
            <p><?= !empty($termoBusca) ? 'Nenhum resultado encontrado.' : 'Nenhuma demanda cadastrada no sistema.' ?></p>
        </div>
    <?php else: ?>
        <!-- Tabela - Versão Desktop -->
        <div class="hidden sm:block bg-white shadow-md rounded-lg overflow-x-auto">
            <table class="min-w-full leading-normal text-sm">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-3 py-2 sm:px-5 sm:py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                        <th class="px-3 py-2 sm:px-5 sm:py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Origem</th>
                        <th class="px-3 py-2 sm:px-5 sm:py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Data</th>
                        <th class="px-3 py-2 sm:px-5 sm:py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Demandante</th>

                        <th class="px-3 py-2 sm:px-5 sm:py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Descrição</th>
                        <th class="px-3 py-2 sm:px-5 sm:py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-3 py-2 sm:px-5 sm:py-3 border-b-2 border-gray-200 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($demandas as $demanda): ?>
                        <?php

                           $statusColor = 'gray';
                        switch($demanda['status']) {
                            case 'Concluído':
                            case 'Entregue pela NBS':
                                $statusColor = 'green';
                                break;
                            case 'Em andamento':
                            case 'Aguardando Retorno da Área':
                            case 'Aguardando Retorno NBS':
                            case 'Aguardando Fornecedor':
                                $statusColor = 'yellow';
                                break;
                            case 'Pendente':
                            case 'Interrompido':
                            case 'Não iniciado':
                                $statusColor = 'red';
                                break;
                          
                            case 'Em Desenvolvimento':
                            case 'Gerência de Mudanças / NBS':
                            case 'Em Homologação da Área':  
                            case 'Em Teste':      
                                $statusColor = 'sky';
                                break;
                        
                            case 'Aberto Chamado em NBS / Fornecedor':
                                $statusColor = 'orange';
                                break;
                            case 'Descartado':
                            case 'Duplicado':
                                $statusColor = 'stone';
                                break;
                        }
                        ?>
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-3 py-2 sm:px-5 sm:py-3 border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap"><?= htmlspecialchars($demanda['id']) ?></p>
                            </td>
                            <td class="px-3 py-2 sm:px-5 sm:py-3 border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap"><?= htmlspecialchars($demanda['origem']) ?></p>
                            </td>
                            <td class="px-3 py-2 sm:px-5 sm:py-3 border-b border-gray-200">
                                <p class="text-gray-900 whitespace-no-wrap">
                                    <?= date('d/m/Y', strtotime($demanda['data_abertura'])) ?>
                                </p>
                            </td>
                            <td class="px-3 py-2 sm:px-5 sm:py-3 border-b border-gray-200">
                                <div class="demandante-view">
                                    <p class="text-gray-900 whitespace-no-wrap cursor-pointer hover:text-blue-600 hover:underline"
                                        onclick="editarDemandante(this, <?= $demanda['id'] ?>)">
                                        <?= htmlspecialchars($demanda['demandante']) ?>
                                    </p>
                                </div>
                                <div class="demandante-edit hidden">
                                    <input type="text"
                                        class="w-full px-2 py-1 border rounded focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm"
                                        value="<?= htmlspecialchars($demanda['demandante']) ?>"
                                        onblur="atualizarDemandante(this, <?= $demanda['id'] ?>)"
                                        onkeypress="if(event.keyCode === 13) this.blur()">
                                </div>
                            </td>
                           
                            <td class="px-3 py-2 sm:px-5 sm:py-3 border-b border-gray-200">
                                <p class="text-gray-600 whitespace-no-wrap">
                                    <?= htmlspecialchars(substr($demanda['descricao'], 0, 30)) ?>
                                    <?= strlen($demanda['descricao']) > 30 ? '...' : '' ?>
                                </p>
                            </td>
                            <td class="px-3 py-2 sm:px-5 sm:py-3 border-b border-gray-200">
                                <span class="relative inline-block px-2 py-1 text-xs sm:text-sm font-semibold text-<?= $statusColor ?>-900 leading-tight">
                                    <span aria-hidden class="absolute inset-0 bg-<?= $statusColor ?>-200 opacity-50 rounded-full"></span>
                                    <span class="relative"><?= htmlspecialchars($demanda['status']) ?></span>
                                </span>
                            </td>
                            <td class="px-3 py-2 sm:px-5 sm:py-3 border-b border-gray-200">
                                <div class="flex space-x-2">
                                    <button onclick="mostrarModal(<?= htmlspecialchars(json_encode($demanda)) ?>)" 
                                        class="text-gray-600 hover:text-gray-900 transition duration-200"
                                        title="Visualizar completo">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                    <a href="/demandas/editar/<?= $demanda['id'] ?>"
                                        class="text-blue-600 hover:text-blue-900 transition duration-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                    <a href="/demandas/excluir/<?= $demanda['id'] ?>"
                                        class="text-red-600 hover:text-red-900 transition duration-200"
                                        onclick="return confirm('Tem certeza que deseja excluir esta demanda?')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Lista - Versão Mobile -->
       <div class="sm:hidden space-y-3">
    <?php foreach ($demandas as $demanda): ?>
       
        <div class="bg-white p-3 rounded-lg shadow">
            <div class="flex justify-between items-start">
                <div>
                    <p class="font-semibold text-gray-900"><?= htmlspecialchars($demanda['origem']) ?> #<?= htmlspecialchars($demanda['id']) ?></p>
                    <p class="text-sm text-gray-600"><?= date('d/m/Y', strtotime($demanda['data_abertura'])) ?></p>
                </div>
                <span class="inline-block px-2 py-1 text-xs font-semibold text-<?= $statusColor ?>-900 bg-<?= $statusColor ?>-200 rounded-full">
                    <?= htmlspecialchars($demanda['status']) ?>
                </span>
            </div>

            <div class="mt-2">
                <p class="text-sm"><span class="font-medium">Descrição:</span>
                    <span class="text-gray-600">
                        <?= htmlspecialchars(substr($demanda['descricao'], 0, 50)) ?>
                        <?= strlen($demanda['descricao']) > 50 ? '...' : '' ?>
                    </span>
                </p>
            </div>

            <div class="mt-3 flex justify-between items-center">
                <button onclick="mostrarModal(<?= htmlspecialchars(json_encode($demanda)) ?>)"
                    class="text-gray-600 hover:text-gray-900 text-sm flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Ver mais
                </button>
                <div class="flex space-x-2">
                    <a href="/demandas/editar/<?= $demanda['id'] ?>" class="text-blue-600 hover:text-blue-900 text-sm flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        Editar
                    </a>
                    <a href="/demandas/excluir/<?= $demanda['id'] ?>" class="text-red-600 hover:text-red-900 text-sm flex items-center"
                        onclick="return confirm('Tem certeza que deseja excluir esta demanda?')">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        Excluir
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

        <!-- Modal -->
        <div id="modalDemanda" class="fixed inset-0 z-50 hidden overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                    <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                </div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4" id="modalTitle">
                            Detalhes da Demanda
                        </h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">ID</label>
                                <p class="mt-1 text-sm text-gray-900" id="modalId"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Origem</label>
                                <p class="mt-1 text-sm text-gray-900" id="modalOrigem"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Data Abertura</label>
                                <p class="mt-1 text-sm text-gray-900" id="modalData"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Demandante</label>
                                <p class="mt-1 text-sm text-gray-900" id="modalDemandante"></p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Descrição</label>
                                <p class="mt-1 text-sm text-gray-900" id="modalDescricao"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Diretriz</label>
                                <p class="mt-1 text-sm text-gray-900" id="modalDiretriz"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Responsável</label>
                                <p class="mt-1 text-sm text-gray-900" id="modalResponsavel"></p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <p class="mt-1 text-sm text-gray-900" id="modalStatus"></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" onclick="fecharModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Fechar
                        </button>
                    </div>
                </div>
            </div>
        </div>

      <script>
    // Funções para edição de demandante (mantidas do código anterior)
    function editarDemandante(element, idDemanda) {
        const cell = element.closest('td');
        cell.querySelector('.demandante-view').classList.add('hidden');
        cell.querySelector('.demandante-edit').classList.remove('hidden');
        cell.querySelector('.demandante-edit input').focus();
    }

    function editarDemandanteMobile(element, idDemanda) {
        const container = element.closest('p');
        const currentText = element.textContent;

        container.innerHTML =
            `<input type="text"
                class="w-full px-2 py-1 border rounded focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm"
                value="${currentText}"
                onblur="atualizarDemandanteMobile(this, ${idDemanda}, this.parentNode, '${currentText}')"
                onkeypress="if(event.keyCode === 13) this.blur()">`;
        container.querySelector('input').focus();
    }

    function atualizarDemandante(input, idDemanda) {
        const novoDemandante = input.value.trim();
        if (novoDemandante && novoDemandante !== input.dataset.original) {
            fetch(`/demandas/atualizar_demandante/${idDemanda}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest' // Para identificar como requisição AJAX
                },
                body: `demandante=${encodeURIComponent(novoDemandante)}`
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erro na atualização: ${response.status}`);
                }
                return response.text();
            })
            .then(data => {
                const cell = input.closest('td');
                cell.querySelector('.demandante-view p').textContent = novoDemandante;
                cell.querySelector('.demandante-view').classList.remove('hidden');
                cell.querySelector('.demandante-edit').classList.add('hidden');
                input.dataset.original = novoDemandante;
            })
            .catch(error => {
                console.error('Erro ao atualizar demandante:', error);
                alert('Erro ao atualizar o demandante.');
                const cell = input.closest('td');
                cell.querySelector('.demandante-view').classList.remove('hidden');
                cell.querySelector('.demandante-edit').classList.add('hidden');
                input.value = input.dataset.original; // Reverte ao valor original em caso de erro
            });
        } else {
            const cell = input.closest('td');
            cell.querySelector('.demandante-view').classList.remove('hidden');
            cell.querySelector('.demandante-edit').classList.add('hidden');
        }
    }

    function atualizarDemandanteMobile(input, idDemanda, container, originalText) {
        const novoDemandante = input.value.trim();
        if (novoDemandante && novoDemandante !== originalText) {
            fetch(`/demandas/atualizar_demandante/${idDemanda}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest' // Para identificar como requisição AJAX
                },
                body: `demandante=${encodeURIComponent(novoDemandante)}`
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Erro na atualização: ${response.status}`);
                }
                return response.text();
            })
            .then(data => {
                container.innerHTML = `<p class="text-gray-900 whitespace-no-wrap cursor-pointer hover:text-blue-600 hover:underline"
                                            onclick="editarDemandanteMobile(this, ${idDemanda})">${novoDemandante}</p>`;
            })
            .catch(error => {
                console.error('Erro ao atualizar demandante:', error);
                alert('Erro ao atualizar o demandante.');
                container.innerHTML = `<p class="text-gray-900 whitespace-no-wrap cursor-pointer hover:text-blue-600 hover:underline"
                                            onclick="editarDemandanteMobile(this, ${idDemanda})">${originalText}</p>`;
            });
        } else {
            container.innerHTML = `<p class="text-gray-900 whitespace-no-wrap cursor-pointer hover:text-blue-600 hover:underline"
                                        onclick="editarDemandanteMobile(this, ${idDemanda})">${originalText}</p>`;
        }
    }

    // Funções para o modal
    function mostrarModal(demanda) {
        document.getElementById('modalId').textContent = demanda.id;
        document.getElementById('modalOrigem').textContent = demanda.origem;
        document.getElementById('modalData').textContent = new Date(demanda.data_abertura).toLocaleDateString('pt-BR');
        document.getElementById('modalDemandante').textContent = demanda.demandante;
        document.getElementById('modalDescricao').textContent = demanda.descricao;
        document.getElementById('modalDiretriz').textContent = demanda.diretriz;
        document.getElementById('modalResponsavel').textContent = demanda.responsavel || 'Não atribuído';
        document.getElementById('modalStatus').textContent = demanda.status;

        document.getElementById('modalDemanda').classList.remove('hidden');
    }

    function fecharModal() {
        document.getElementById('modalDemanda').classList.add('hidden');
    }

    // Fechar modal ao clicar fora
    window.onclick = function(event) {
        const modal = document.getElementById('modalDemanda');
        if (event.target === modal) {
            fecharModal();
        }
    }
</script>
    <?php endif; ?>
</div>