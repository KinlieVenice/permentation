<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plant Growth Analysis & Predictions</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 30px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .header p {
            font-size: 1.2em;
            opacity: 0.9;
        }

        /* Plant Tabs */
        .plant-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .plant-tab {
            background: #f8f9fa;
            padding: 15px 25px;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .plant-tab:hover {
            background: #e9ecef;
        }

        .plant-tab.active {
            background: #3498db;
            color: white;
            border-color: #2980b9;
        }

        .plant-content {
            display: none;
        }

        .plant-content.active {
            display: block;
        }

        .metrics-grid {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .metric-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #3498db;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 250px;
        }

        .metric-card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.2em;
        }

        .metric-card p {
            margin: 8px 0;
            color: #555;
        }

        .metric-card .value {
            font-weight: bold;
            color: #2c3e50;
        }

        /* SIMPLE 3-COLUMN GRAPH LAYOUT */
        .charts-container {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            width: 100%;
        }

        .chart-wrapper {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            flex: 1;
            min-width: 300px;
        }

        .chart-title {
            font-size: 1.2em;
            color: #2c3e50;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 600;
        }

        .chart-container {
            height: 300px;
            width: 100%;
        }

        .legend {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
            flex-wrap: wrap;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8em;
        }

        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 3px;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
            width: 100%;
        }

        .table-title {
            font-size: 1.4em;
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
        }

        tr:nth-child(even) {
            background: #f8f9fa;
        }

        tr:hover {
            background: #e3f2fd;
        }

        .actual {
            background-color: #d4edda !important;
        }

        .predicted {
            background-color: #fff3cd !important;
        }

        .spray-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
        }

        .spray-manual {
            background: #d1ecf1;
            color: #0c5460;
        }

        .spray-machine {
            background: #f8d7da;
            color: #721c24;
        }

        .loading {
            text-align: center;
            padding: 60px;
            font-size: 1.2em;
            color: #6c757d;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            border-left: 4px solid #dc3545;
        }

        /* Simple mobile fix */
        @media (max-width: 1000px) {
            .charts-container {
                flex-wrap: wrap;
            }
            
            .chart-wrapper {
                flex: 1 1 calc(50% - 20px);
            }
        }

        @media (max-width: 600px) {
            .charts-container,
            .metrics-grid {
                flex-direction: column;
            }
            
            .chart-wrapper {
                min-width: 100%;
            }
            
            body {
                padding: 10px;
            }
            
            .plant-tabs {
                flex-direction: column;
            }
        }

    
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🌱 Plant Growth Analysis</h1>
            <p>Real-time predictions using Linear Regression</p>
        </div>
        
        <!-- Plant Selection Tabs -->
        <div class="plant-tabs">
            <div class="plant-tab active" data-plant="plant1">🌿 Plant 1</div>
            <div class="plant-tab" data-plant="plant2">🌿 Plant 2</div>
            <div class="plant-tab" data-plant="plant3">🌿 Plant 3</div>
        </div>
        
        <div class="content">
            <div id="loading" class="loading">
                <div>Loading predictions and generating charts...</div>
            </div>
            
            <!-- Plant 1 Content -->
            <div id="plant1-content" class="plant-content active">
                <div class="metrics-grid" id="plant1-modelInfo"></div>
                <div class="charts-container">
                    <div class="chart-wrapper">
                        <div class="chart-title">📊 Leaf Count Over Time</div>
                        <div class="chart-container">
                            <canvas id="plant1-leafCountChart"></canvas>
                        </div>
                        <div class="legend" id="plant1-leafcountLegend"></div>
                    </div>
                    <div class="chart-wrapper">
                        <div class="chart-title">💚 Survivability Rate (%)</div>
                        <div class="chart-container">
                            <canvas id="plant1-survivabilityChart"></canvas>
                        </div>
                        <div class="legend" id="plant1-survivabilityLegend"></div>
                    </div>
                    <div class="chart-wrapper">
                        <div class="chart-title">🍃 Chlorophyll Content</div>
                        <div class="chart-container">
                            <canvas id="plant1-chlorophyllChart"></canvas>
                        </div>
                        <div class="legend" id="plant1-chlorophyllLegend"></div>
                    </div>
                </div>
                <div class="table-container">
                    <div class="table-title">Detailed Predictions Table - Plant 1</div>
                    <div id="plant1-predictionsTable"></div>
                </div>
            </div>
            
            <!-- Plant 2 Content -->
            <div id="plant2-content" class="plant-content">
                <div class="metrics-grid" id="plant2-modelInfo"></div>
                <div class="charts-container">
                    <div class="chart-wrapper">
                        <div class="chart-title">📊 Leaf Count Over Time</div>
                        <div class="chart-container">
                            <canvas id="plant2-leafCountChart"></canvas>
                        </div>
                        <div class="legend" id="plant2-leafcountLegend"></div>
                    </div>
                    <div class="chart-wrapper">
                        <div class="chart-title">💚 Survivability Rate (%)</div>
                        <div class="chart-container">
                            <canvas id="plant2-survivabilityChart"></canvas>
                        </div>
                        <div class="legend" id="plant2-survivabilityLegend"></div>
                    </div>
                    <div class="chart-wrapper">
                        <div class="chart-title">🍃 Chlorophyll Content</div>
                        <div class="chart-container">
                            <canvas id="plant2-chlorophyllChart"></canvas>
                        </div>
                        <div class="legend" id="plant2-chlorophyllLegend"></div>
                    </div>
                </div>
                <div class="table-container">
                    <div class="table-title">Detailed Predictions Table - Plant 2</div>
                    <div id="plant2-predictionsTable"></div>
                </div>
            </div>
            
            <!-- Plant 3 Content -->
            <div id="plant3-content" class="plant-content">
                <div class="metrics-grid" id="plant3-modelInfo"></div>
                <div class="charts-container">
                    <div class="chart-wrapper">
                        <div class="chart-title">📊 Leaf Count Over Time</div>
                        <div class="chart-container">
                            <canvas id="plant3-leafCountChart"></canvas>
                        </div>
                        <div class="legend" id="plant3-leafcountLegend"></div>
                    </div>
                    <div class="chart-wrapper">
                        <div class="chart-title">💚 Survivability Rate (%)</div>
                        <div class="chart-container">
                            <canvas id="plant3-survivabilityChart"></canvas>
                        </div>
                        <div class="legend" id="plant3-survivabilityLegend"></div>
                    </div>
                    <div class="chart-wrapper">
                        <div class="chart-title">🍃 Chlorophyll Content</div>
                        <div class="chart-container">
                            <canvas id="plant3-chlorophyllChart"></canvas>
                        </div>
                        <div class="legend" id="plant3-chlorophyllLegend"></div>
                    </div>
                </div>
                <div class="table-container">
                    <div class="table-title">Detailed Predictions Table - Plant 3</div>
                    <div id="plant3-predictionsTable"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Plant data configuration
        const plantConfigs = {
            plant1: { 
                dataUrl: 'predictions_plant1.php',
                name: 'Plant 1'
            },
            plant2: { 
                dataUrl: 'predictions_plant2.php',
                name: 'Plant 2'
            },
            plant3: { 
                dataUrl: 'predictions_plant3.php',
                name: 'Plant 3'
            }
        };

        let currentPlant = 'plant1';
        let plantData = {};

        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, setting up plant tabs...');
            setupPlantTabs();
            loadPlantData('plant1');
        });

        function setupPlantTabs() {
            const tabs = document.querySelectorAll('.plant-tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const plantId = this.getAttribute('data-plant');
                    
                    // Update active tab
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Update active content
                    document.querySelectorAll('.plant-content').forEach(content => {
                        content.classList.remove('active');
                    });
                    document.getElementById(plantId + '-content').classList.add('active');
                    
                    // Load data if not already loaded
                    if (!plantData[plantId]) {
                        loadPlantData(plantId);
                    } else {
                        // Data already loaded, just display it
                        displayPlantData(plantId, plantData[plantId]);
                    }
                    
                    currentPlant = plantId;
                });
            });
        }

        function loadPlantData(plantId) {
            const config = plantConfigs[plantId];
            document.getElementById('loading').style.display = 'block';
            
            fetch(config.dataUrl)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log(`Data loaded successfully for ${plantId}:`, data);
                    
                    if (!data.success) {
                        throw new Error('API returned error: ' + (data.error || 'Unknown error'));
                    }
                    
                    // Store data
                    plantData[plantId] = data;
                    
                    // Display data
                    displayPlantData(plantId, data);
                    
                    document.getElementById('loading').style.display = 'none';
                })
                .catch(error => {
                    console.error(`Error loading data for ${plantId}:`, error);
                    document.getElementById('loading').innerHTML = 
                        `<div class="error">Error loading data for ${config.name}: ${error.message}</div>`;
                });
        }

        function displayPlantData(plantId, data) {
            displayModelInfo(plantId, data.predictions.models_info);
            createCharts(plantId, data.chart_data);
            displayPredictionsTable(plantId, data.predictions);
        }

        function displayModelInfo(plantId, modelsInfo) {
            const container = document.getElementById(plantId + '-modelInfo');
            
            if (!modelsInfo) {
                container.innerHTML = '<div class="error">No model information available</div>';
                return;
            }
            
            let html = '';
            
            for (const [metric, info] of Object.entries(modelsInfo)) {
                const metricName = metric.replace(/([A-Z])/g, ' $1').trim();
                const manualSlope = info.manual.slope.toFixed(3);
                const machineSlope = info.machine.slope.toFixed(3);
                
                // Fix division by zero for machine advantage
                let machineAdvantage;
                if (Math.abs(manualSlope) < 0.001) {
                    machineAdvantage = "N/A";
                } else {
                    machineAdvantage = ((machineSlope - manualSlope) / manualSlope * 100).toFixed(1) + '%';
                }
                
                html += `
                    <div class="metric-card">
                        <h3>${metricName} Analysis</h3>
                        <p><span class="value">Manual Spray:</span> ${manualSlope} units/week</p>
                        <p><span class="value">Machine Spray:</span> ${machineSlope} units/week</p>
                        <p><span class="value">Performance Gap:</span> ${(machineSlope - manualSlope).toFixed(3)} units/week</p>
                        <p><span class="value">Machine Advantage:</span> ${machineAdvantage}</p>
                    </div>
                `;
            }
            
            container.innerHTML = html;
        }

        function createCharts(plantId, chartData) {
            console.log(`Creating charts for ${plantId} with data:`, chartData);
            
            if (!chartData) {
                console.error('No chart data available');
                return;
            }

            const chartConfigs = {
                LeafCount: {
                    title: 'Leaf Count',
                    yLabel: 'Number of Leaves',
                    colorManual: 'rgba(52, 152, 219, 1)',
                    colorMachine: 'rgba(231, 76, 60, 1)'
                },
                Survivability: {
                    title: 'Survivability',
                    yLabel: 'Survival Rate (%)',
                    colorManual: 'rgba(46, 204, 113, 1)',
                    colorMachine: 'rgba(155, 89, 182, 1)'
                },
                Chlorophyll: {
                    title: 'Chlorophyll',
                    yLabel: 'Chlorophyll Content',
                    colorManual: 'rgba(241, 196, 15, 1)',
                    colorMachine: 'rgba(230, 126, 34, 1)'
                }
            };

            for (const [metric, config] of Object.entries(chartConfigs)) {
                createChart(plantId, metric, config, chartData[metric]);
            }
        }

        function createChart(plantId, metric, config, data) {
            const canvasId = plantId + '-' + metric.charAt(0).toLowerCase() + metric.slice(1) + 'Chart';
            const canvasElement = document.getElementById(canvasId);
            
            if (!canvasElement) {
                console.error('Canvas element not found:', canvasId);
                return;
            }

            const ctx = canvasElement.getContext('2d');
            
            // Destroy existing chart if it exists
            if (canvasElement.chart) {
                canvasElement.chart.destroy();
            }

            canvasElement.chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.weeks.map(w => `Week ${w}`),
                    datasets: [
                        {
                            label: 'Manual Spray (Actual)',
                            data: data.manual_actual,
                            borderColor: config.colorManual,
                            backgroundColor: config.colorManual,
                            borderWidth: 3,
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            showLine: true,
                            tension: 0.2
                        },
                        {
                            label: 'Machine Spray (Actual)',
                            data: data.machine_actual,
                            borderColor: config.colorMachine,
                            backgroundColor: config.colorMachine,
                            borderWidth: 3,
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            showLine: true,
                            tension: 0.2
                        },
                        {
                            label: 'Manual Spray (Predicted)',
                            data: data.manual.map((val, idx) => data.manual_actual[idx] === null ? val : null),
                            borderColor: config.colorManual,
                            backgroundColor: config.colorManual,
                            borderWidth: 2,
                            borderDash: [5, 5],
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            tension: 0.3
                        },
                        {
                            label: 'Machine Spray (Predicted)',
                            data: data.machine.map((val, idx) => data.machine_actual[idx] === null ? val : null),
                            borderColor: config.colorMachine,
                            backgroundColor: config.colorMachine,
                            borderWidth: 2,
                            borderDash: [5, 5],
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            cornerRadius: 6
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(0, 0, 0, 0.1)' },
                            title: {
                                display: true,
                                text: 'Week',
                                color: '#666',
                                font: { weight: 'bold' }
                            }
                        },
                        y: {
                            grid: { color: 'rgba(0, 0, 0, 0.1)' },
                            title: {
                                display: true,
                                text: config.yLabel,
                                color: '#666',
                                font: { weight: 'bold' }
                            },
                            beginAtZero: metric !== 'Chlorophyll'
                        }
                    },
                    interaction: { intersect: false, mode: 'index' },
                    animation: { duration: 1000, easing: 'easeOutQuart' }
                }
            });

            // Create legend
            createLegend(plantId, metric, config);
        }

        function createLegend(plantId, metric, config) {
            const legendId = plantId + '-' + metric.toLowerCase() + 'Legend';
            const legendContainer = document.getElementById(legendId);
            
            if (!legendContainer) {
                console.error('Legend container not found for:', legendId);
                return;
            }
            
            const legends = [
                { color: config.colorManual, label: 'Manual Spray - Actual' },
                { color: config.colorMachine, label: 'Machine Spray - Actual' },
                { color: config.colorManual, label: 'Manual Spray - Predicted', dashed: true },
                { color: config.colorMachine, label: 'Machine Spray - Predicted', dashed: true }
            ];

            let html = '';
            legends.forEach(legend => {
                html += `
                    <div class="legend-item">
                        <div class="legend-color" style="
                            background-color: ${legend.color}; 
                            ${legend.dashed ? 'background: repeating-linear-gradient(45deg, transparent, transparent 2px, ' + legend.color + ' 2px, ' + legend.color + ' 4px)' : ''}
                        "></div>
                        <span>${legend.label}</span>
                    </div>
                `;
            });

            legendContainer.innerHTML = html;
        }

        function displayPredictionsTable(plantId, predictions) {
            const container = document.getElementById(plantId + '-predictionsTable');
            
            if (!predictions || !predictions.predictions) {
                container.innerHTML = '<div class="error">No prediction data available</div>';
                return;
            }
            
            // Group data by week and spray type
            const groupedData = {};
            
            ['LeafCount', 'Survivability', 'Chlorophyll'].forEach(metric => {
                if (predictions.predictions[metric]) {
                    predictions.predictions[metric].forEach(item => {
                        const key = `${item.week}-${item.spray_type}`;
                        if (!groupedData[key]) {
                            groupedData[key] = {
                                week: item.week,
                                spray_type: item.spray_type,
                                is_actual: item.is_actual
                            };
                        }
                        groupedData[key][metric] = item.predicted_value;
                    });
                }
            });

            // Convert to array and sort
            const rows = Object.values(groupedData).sort((a, b) => {
                if (a.week !== b.week) return a.week - b.week;
                return a.spray_type.localeCompare(b.spray_type);
            });

            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>Week</th>
                            <th>Spray Type</th>
                            <th>Leaf Count</th>
                            <th>Survivability (%)</th>
                            <th>Chlorophyll</th>
                            <th>Data Type</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            if (rows.length === 0) {
                html += `<tr><td colspan="6" style="text-align: center;">No data available</td></tr>`;
            } else {
                rows.forEach(row => {
                    const rowClass = row.is_actual ? 'actual' : 'predicted';
                    const dataType = row.is_actual ? 'Actual Data' : 'Predicted';
                    
                    html += `
                        <tr class="${rowClass}">
                            <td><strong>Week ${row.week}</strong></td>
                            <td>
                                <span class="spray-badge spray-${row.spray_type.toLowerCase()}">
                                    ${row.spray_type}
                                </span>
                            </td>
                            <td>${row.LeafCount?.toFixed(1) || '-'}</td>
                            <td>${row.Survivability?.toFixed(1) || '-'}</td>
                            <td>${row.Chlorophyll?.toFixed(3) || '-'}</td>
                            <td>
                                <span style="font-weight: 600; color: ${row.is_actual ? '#27ae60' : '#e67e22'}">
                                    ${dataType}
                                </span>
                            </td>
                        </tr>
                    `;
                });
            }

            html += `
                    </tbody>
                </table>
            `;

            container.innerHTML = html;
        }
    </script>
</body>
</html>