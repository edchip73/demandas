<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Demandas</title>
    <link rel="icon" href="<?= asset('/image/vb.png') ?>" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                screens: {
                    'sm': '432px',
                    'md': '768px',
                    'lg': '1024px',
                    'xl': '1366px',
                },
                extend: {
                    spacing: {
                        '128': '32rem',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100">
    <nav class="bg-blue-950 text-white p-2 sm:p-4">
        <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center">
            <img src="<?= asset('/image/vb.png') ?>" alt="vb" class="w-12 sm:w-16 mb-2 sm:mb-0">
            <?php if ($this->session->get('usuario_id')): ?>
                <div class="flex flex-col sm:flex-row items-center space-y-2 sm:space-y-0 sm:space-x-4">
                    <div class="flex flex-wrap justify-center sm:flex-nowrap gap-2 sm:gap-4">
                        <a href="/demandas" class="px-2 sm:px-4 py-1 sm:py-2 text-white hover:bg-blue-900 rounded transition text-sm sm:text-base">
                            <i class="fas fa-tasks mr-1 sm:mr-2"></i>Demandas
                        </a>
                        <a href="/dashboard" class="px-2 sm:px-4 py-1 sm:py-2 text-white hover:bg-blue-900 rounded transition text-sm sm:text-base">
                            <i class="fas fa-chart-pie mr-1 sm:mr-2"></i>Dashboard
                        </a>
                        <a href="/usuarios" class="px-2 sm:px-4 py-1 sm:py-2 text-white hover:bg-blue-900 rounded transition text-sm sm:text-base">
                            <i class="fas fa-users mr-1 sm:mr-2"></i>Usuários
                        </a>
                    </div>
                    <div class="flex items-center space-x-2 sm:space-x-4 text-sm sm:text-base">
                        <span>Olá, <?= htmlspecialchars($this->session->get('usuario_nome')) ?></span>
                        <a href="/logout" class="hover:underline">Sair</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <main class="container mx-auto p-2 sm:p-4">
        <?= $content ?>
    </main>
</body>

</html>