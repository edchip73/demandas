<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-6">Dashboard de Status das Demandas</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-4 rounded shadow border-l-4 border-blue-500">
            <h3 class="font-bold text-gray-500">Total Demandas</h3>
            <p class="text-2xl"><?= array_sum($statusCounts) ?></p>
        </div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-green-500">
            <h3 class="font-bold text-gray-500">Concluídas/Entregues</h3>
            <p class="text-2xl text-green-600"><?= ($statusCounts['Concluído'] ?? 0) + ($statusCounts['Entregue pela NBS'] ?? 0) ?></p>
        </div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-red-500">
            <h3 class="font-bold text-gray-500">Pendentes/Interrompidas</h3>
            <p class="text-2xl text-red-600"><?= ($statusCounts['Pendente'] ?? 0) + ($statusCounts['Interrompido'] ?? 0) ?></p>
        </div>
        <div class="bg-white p-4 rounded shadow border-l-4 border-yellow-500">
            <h3 class="font-bold text-gray-500">Não iniciado</h3>
            <p class="text-2xl text-yellow-600"><?= $statusCounts['Não iniciado'] ?? 0 ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div id="piechart" class="w-full h-96 bg-white p-4 rounded shadow"></div>
        <div id="barchart" class="w-full h-96 bg-white p-4 rounded shadow"></div>
    </div>
</div>

<script src="https://www.gstatic.com/charts/loader.js"></script>
<script>
    google.charts.load('current', { packages: ['corechart'] });
    google.charts.setOnLoadCallback(drawCharts);

    function drawCharts() {
        const statusCountsPHP = <?= json_encode($statusCounts) ?>;
        const statusData = [['Status', 'Quantidade']];

        for (const status in statusCountsPHP) {
            statusData.push([status, parseInt(statusCountsPHP[status])]);
        }

        const pieData = google.visualization.arrayToDataTable(statusData);

        const pieOptions = {
            title: 'Distribuição de Status (Total: <?= array_sum($statusCounts) ?>)',
            pieHole: 0.4,
            colors: [
                '#10B981', // Concluído (verde)
                '#059669', // Entregue pela NBS (verde escuro)
                '#F59E0B', // Em andamento (amarelo)
                '#3B82F6', // Aguardando retorno área (azul)
                '#60A5FA', // Aguardando retorno NBS (azul claro)
                '#0284C7', // Aguardando fornecedor (azul)
                '#DC2626', // Pendente (vermelho escuro)
                '#EF4444', // Interrompido (vermelho)
                '#6B7280', // Não iniciado (cinza)
                '#8B5CF6', // Em desenvolvimento (roxo)
                '#7C3AED', // Gerência de Mudança (roxo)
                '#EC4899', // Em homologação (rosa)
                '#F97316', // Em teste (laranja)
                '#06B6D4', // Aberto chamado (ciano)
                '#6B7280', // Descartado (cinza)
                '#D1D5DB'  // Duplicado (cinza claro)
            ],
            chartArea: { width: '80%', height: '99%' },
            legend: { position: 'right' }
        };

        const barOptions = {
            title: 'Demandas por Status',
            bars: 'horizontal',
            colors: ['#3B82F6'],
            chartArea: { width: '70%', height: '80%' },
            hAxis: { format: '0' }
        };

        const pieChart = new google.visualization.PieChart(document.getElementById('piechart'));
        pieChart.draw(pieData, pieOptions);

        const barChart = new google.visualization.BarChart(document.getElementById('barchart'));
        barChart.draw(pieData, barOptions);
    }

    // Redimensiona os gráficos quando a janela muda de tamanho
    window.addEventListener('resize', function() {
        drawCharts();
    });
</script>