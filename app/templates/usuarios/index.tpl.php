<div class="bg-white shadow rounded-lg p-4 sm:p-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 gap-3">
        <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Gerenciamento de Usuários</h1>
        <a href="/usuarios/novo" class="bg-blue-950 hover:bg-blue-900 text-white px-3 py-2 sm:px-4 sm:py-2 rounded transition w-full sm:w-auto text-center text-sm sm:text-base">
            <i class="fas fa-plus mr-1"></i>Novo Usuário
        </a>
    </div>

    <div class="overflow-x-auto">
        <!-- Desktop Table (1366x768) -->
        <table class="min-w-full divide-y divide-gray-200 hidden sm:table">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Criado em</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $usuario['id'] ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?= htmlspecialchars($usuario['nome']) ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= htmlspecialchars($usuario['email']) ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= date('d/m/Y', strtotime($usuario['criado_em'])) ?></td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="/usuarios/editar/<?= $usuario['id'] ?>" class="text-blue-600 hover:text-blue-900"><i class="fas fa-edit mr-1"></i>Editar</a>
                        <a href="/usuarios/excluir/<?= $usuario['id'] ?>" class="text-red-600 hover:text-red-900"><i class="fas fa-trash mr-1"></i>Excluir</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Mobile Cards (432x960) -->
        <div class="sm:hidden space-y-3">
            <?php foreach ($usuarios as $usuario): ?>
            <div class="bg-gray-50 p-3 rounded-lg shadow">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="font-medium text-gray-900"><?= htmlspecialchars($usuario['nome']) ?></h3>
                        <p class="text-sm text-gray-500">ID: <?= $usuario['id'] ?></p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="/usuarios/editar/<?= $usuario['id'] ?>" class="text-blue-600" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="/usuarios/excluir/<?= $usuario['id'] ?>" class="text-red-600" title="Excluir">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
                <div class="mt-2 text-sm">
                    <p class="text-gray-600"><span class="font-medium">Email:</span> <?= htmlspecialchars($usuario['email']) ?></p>
                    <p class="text-gray-600"><span class="font-medium">Criado em:</span> <?= date('d/m/Y', strtotime($usuario['criado_em'])) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>