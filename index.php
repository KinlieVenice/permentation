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
            background: #f8fdf8; /* Very light green tint instead of pure white */
            min-height: 100vh;
            max-width: 120rem;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #2d5016 0%, #4a7c3a 100%); /* Forest greens */
            color: white;
            padding: 30px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(74, 124, 58, 0.2);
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
            background: #e8f4e8; /* Light eco-green */
            padding: 15px 25px;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            font-weight: 600;
            color: #2d5016; /* Dark forest green text */
        }

        .plant-tab:hover {
            background: #d4e8d4;
            border-color: #4a7c3a;
        }

        .plant-tab.active {
            background: #4a7c3a; /* Medium forest green */
            color: white;
            border-color: #2d5016;
            box-shadow: 0 2px 8px rgba(74, 124, 58, 0.3);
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
            background: white;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #4a7c3a; /* Forest green accent */
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            flex: 1;
            min-width: 250px;
            border: 1px solid #e8f4e8;
        }

        .metric-card h3 {
            color: #2d5016; /* Dark forest green */
            margin-bottom: 15px;
            font-size: 1.2em;
        }

        .metric-card p {
            margin: 8px 0;
            color: #555;
        }

        .metric-card .value {
            font-weight: bold;
            color: #2d5016; /* Dark forest green */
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
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            flex: 1;
            min-width: 300px;
            border: 1px solid #e8f4e8;
        }

        .chart-title {
            font-size: 1.2em;
            color: #2d5016; /* Dark forest green */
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
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            overflow-x: auto;
            width: 100%;
            border: 1px solid #e8f4e8;
        }

        .table-title {
            font-size: 1.4em;
            color: #2d5016; /* Dark forest green */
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
            background: linear-gradient(135deg, #4a7c3a, #3a6630); /* Forest greens */
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e8f4e8; /* Light eco border */
        }

        tr:nth-child(even) {
            background: #f8fdf8; /* Very light green tint */
        }

        tr:hover {
            background: #e8f4e8; /* Light eco-green hover */
        }

        .actual {
            background-color: #e8f4e8 !important; /* Light eco-green for actual data */
            border-left: 4px solid #4a7c3a;
        }

        .predicted {
            background-color: #fff9e6 !important; /* Light warm yellow for predictions */
            border-left: 4px solid #e6b400;
        }

        .spray-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 600;
        }

        .spray-manual {
            background: #e1f0e1; /* Very light green */
            color: #2d5016; /* Dark forest green */
            border: 1px solid #4a7c3a;
        }

        .spray-machine {
            background: #f0e8e1; /* Light earthy tone */
            color: #5d4037; /* Earth brown */
            border: 1px solid #8d6e63;
        }

        .loading {
            text-align: center;
            padding: 60px;
            font-size: 1.2em;
            color: #4a7c3a; /* Forest green */
        }

        .error {
            background: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            border-left: 4px solid #c62828;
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
                const manualValid = info.manual.valid;
                const machineValid = info.machine.valid;
                
                const manualSlope = manualValid ? info.manual.slope.toFixed(3) : 'N/A';
                const machineSlope = machineValid ? info.machine.slope.toFixed(3) : 'N/A';
                
                const manualDataPoints = info.manual.data_points || 0;
                const machineDataPoints = info.machine.data_points || 0;
                
                // Calculate performance gap only if both are valid
                let performanceGap = 'N/A';
                let machineAdvantage = 'N/A';
                
                if (manualValid && machineValid) {
                    performanceGap = (info.machine.slope - info.manual.slope).toFixed(3);
                    
                    if (Math.abs(info.manual.slope) > 0.001) {
                        machineAdvantage = ((info.machine.slope - info.manual.slope) / info.manual.slope * 100).toFixed(1) + '%';
                    } else {
                        machineAdvantage = 'N/A';
                    }
                }
                
                // Data quality indicator
                const dataQuality = manualValid && machineValid ? '✅' : '⚠️';
                
                html += `
                    <div class="metric-card">
                        <h3>${dataQuality} ${metricName} Analysis</h3>
                        <p><span class="value">Manual Spray:</span> ${manualSlope} units/week</p>
                        <p><span class="value">Machine Spray:</span> ${machineSlope} units/week</p>
                        <p><span class="value">Performance Gap:</span> ${performanceGap} units/week</p>
                        <p><span class="value">Machine Advantage:</span> ${machineAdvantage}</p>
                        <p style="color: #6c757d; font-size: 0.8em;">
                            📊 Data points: Manual (${manualDataPoints}), Machine (${machineDataPoints})
                            ${metric === 'Chlorophyll' ? '<br>🌱 Chlorophyll measured from Week 2' : ''}
                        </p>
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
                colorManual: 'rgba(74, 124, 58, 1)',    // Forest green
                colorMachine: 'rgba(141, 110, 99, 1)'   // Earth brown
            },
            Survivability: {
                title: 'Survivability',
                yLabel: 'Survival Rate (%)',
                colorManual: 'rgba(106, 168, 79, 1)',   // Brighter green
                colorMachine: 'rgba(93, 64, 55, 1)'     // Darker earth
            },
            Chlorophyll: {
                title: 'Chlorophyll',
                yLabel: 'Chlorophyll Content',
                colorManual: 'rgba(129, 199, 132, 1)',  // Light green
                colorMachine: 'rgba(161, 136, 127, 1)'  // Light earth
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
                            data: data.manual_actual.map((val, idx) => {
                                // For chlorophyll, only show actual data from week 2 onwards
                                if (metric === 'Chlorophyll' && idx === 0) return null;
                                return idx <= 2 ? val : null;
                            }),
                            borderColor: config.colorManual,
                            backgroundColor: config.colorManual,
                            borderWidth: 3,
                            pointRadius: data.manual_actual.map((val, idx) => {
                                // For chlorophyll, no point for week 1
                                if (metric === 'Chlorophyll' && idx === 0) return 0;
                                return val === null ? 0 : (idx <= 2 ? 6 : 0);
                            }),
                            pointHoverRadius: data.manual_actual.map((val, idx) => {
                                if (metric === 'Chlorophyll' && idx === 0) return 0;
                                return val === null ? 0 : (idx <= 2 ? 8 : 0);
                            }),
                            showLine: true,
                            tension: 0.2,
                            spanGaps: false
                        },
                        {
                            label: 'Machine Spray (Actual)',
                            data: data.machine_actual.map((val, idx) => {
                                // For chlorophyll, only show actual data from week 2 onwards
                                if (metric === 'Chlorophyll' && idx === 0) return null;
                                return idx <= 2 ? val : null;
                            }),
                            borderColor: config.colorMachine,
                            backgroundColor: config.colorMachine,
                            borderWidth: 3,
                            pointRadius: data.machine_actual.map((val, idx) => {
                                if (metric === 'Chlorophyll' && idx === 0) return 0;
                                return val === null ? 0 : (idx <= 2 ? 6 : 0);
                            }),
                            pointHoverRadius: data.machine_actual.map((val, idx) => {
                                if (metric === 'Chlorophyll' && idx === 0) return 0;
                                return val === null ? 0 : (idx <= 2 ? 8 : 0);
                            }),
                            showLine: true,
                            tension: 0.2,
                            spanGaps: false
                        },
                        {
                            label: 'Manual Spray (Predicted)',
                            data: data.manual.map((val, idx) => {
                                // For ALL metrics: show predictions from week 3 onwards
                                if (idx >= 2) { // Week 3, 4, 5, 6
                                    return val;
                                }
                                // For chlorophyll: show estimated week 1 AND connect to week 2
                                if (metric === 'Chlorophyll' && idx <= 1) { // Week 1 and 2
                                    return val;
                                }
                                // For other metrics: only show from week 3
                                return null;
                            }),
                            borderColor: config.colorManual,
                            backgroundColor: config.colorManual,
                            borderWidth: 2,
                            borderDash: [5, 5], // Broken/dashed line for ALL prediction data
                            pointRadius: data.manual.map((val, idx) => {
                                if (idx >= 2 && val !== null) return 4; // Weeks 3-6
                                if (metric === 'Chlorophyll' && idx <= 1 && val !== null) return 4; // Chlorophyll weeks 1-2
                                return 0;
                            }),
                            pointHoverRadius: data.manual.map((val, idx) => {
                                if (idx >= 2 && val !== null) return 6;
                                if (metric === 'Chlorophyll' && idx <= 1 && val !== null) return 6;
                                return 0;
                            }),
                            tension: 0.3,
                            spanGaps: false
                        },
                        {
                            label: 'Machine Spray (Predicted)',
                            data: data.machine.map((val, idx) => {
                                // For ALL metrics: show predictions from week 3 onwards
                                if (idx >= 2) { // Week 3, 4, 5, 6
                                    return val;
                                }
                                // For chlorophyll: show estimated week 1 AND connect to week 2
                                if (metric === 'Chlorophyll' && idx <= 1) { // Week 1 and 2
                                    return val;
                                }
                                // For other metrics: only show from week 3
                                return null;
                            }),
                            borderColor: config.colorMachine,
                            backgroundColor: config.colorMachine,
                            borderWidth: 2,
                            borderDash: [5, 5], // Broken/dashed line for ALL prediction data
                            pointRadius: data.machine.map((val, idx) => {
                                if (idx >= 2 && val !== null) return 4; // Weeks 3-6
                                if (metric === 'Chlorophyll' && idx <= 1 && val !== null) return 4; // Chlorophyll weeks 1-2
                                return 0;
                            }),
                            pointHoverRadius: data.machine.map((val, idx) => {
                                if (idx >= 2 && val !== null) return 6;
                                if (metric === 'Chlorophyll' && idx <= 1 && val !== null) return 6;
                                return 0;
                            }),
                            tension: 0.3,
                            spanGaps: false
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
                            cornerRadius: 6,
                            filter: function(tooltipItem) {
                                return tooltipItem.raw !== null;
                            },
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    if (context.parsed.y !== null) {
                                        const weekIndex = context.dataIndex;
                                        const isPredicted = weekIndex >= 3 || 
                                            (metric === 'Chlorophyll' && weekIndex <= 1) ||
                                            context.dataset.label.includes('Predicted');
                                        
                                        label += context.parsed.y.toFixed(metric === 'Chlorophyll' ? 3 : 1);
                                        if (isPredicted) {
                                            label += ' (predicted)';
                                        }
                                    }
                                    return label;
                                }
                            }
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
                            beginAtZero: true
                        }
                    },
                    interaction: { intersect: false, mode: 'index' },
                    animation: { duration: 1000, easing: 'easeOutQuart' }
                }
            });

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

            for (let week = 1; week <= 6; week++) {
                for (let sprayType of ['Manual', 'Machine']) {
                    const leafCountData = predictions.predictions.LeafCount.find(
                        item => item.week === week && item.spray_type === sprayType
                    );
                    const survivabilityData = predictions.predictions.Survivability.find(
                        item => item.week === week && item.spray_type === sprayType
                    );
                    const chlorophyllData = predictions.predictions.Chlorophyll.find(
                        item => item.week === week && item.spray_type === sprayType
                    );
                    
                    // Determine data types and styling
                    let rowClass = 'actual';
                    let overallDataType = 'Actual Data';
                    let dataTypeColor = '#27ae60';
                    let tooltip = '';
                    
                    if (week >= 4) {
                        rowClass = 'predicted';
                        overallDataType = 'Predicted';
                        dataTypeColor = '#e67e22';
                        tooltip = 'Future prediction based on linear regression';
                    } else if (week === 1) {
                        rowClass = 'predicted';
                        overallDataType = 'Mixed Data';
                        dataTypeColor = '#e67e22';
                        tooltip = 'Leaf Count & Survivability: Actual data<br>Chlorophyll: Estimated from Week 2-3 trend';
                    }
                    
                    html += `
                        <tr class="${rowClass}">
                            <td><strong>Week ${week}</strong></td>
                            <td>
                                <span class="spray-badge spray-${sprayType.toLowerCase()}">
                                    ${sprayType}
                                </span>
                            </td>
                            <td>
                                <div style="position: relative;">
                                    ${leafCountData && leafCountData.value !== null ? leafCountData.value.toFixed(1) : '-'}
                                    ${week <= 3 ? '' : '<div style="font-size: 0.7em; color: #666;">predicted</div>'}
                                </div>
                            </td>
                            <td>
                                <div style="position: relative;">
                                    ${survivabilityData && survivabilityData.value !== null ? survivabilityData.value.toFixed(1) : '-'}
                                    ${week <= 3 ? '' : '<div style="font-size: 0.7em; color: #666;">predicted</div>'}
                                </div>
                            </td>
                            <td>
                                <div style="position: relative;">
                                    ${chlorophyllData && chlorophyllData.value !== null ? chlorophyllData.value.toFixed(3) : '-'}
                                    ${week === 1 ? 
                                        '<div style="font-size: 0.7em; color: #e67e22; font-weight: bold;">estimated</div>' : 
                                        week <= 3 ? '' : '<div style="font-size: 0.7em; color: #666;">predicted</div>'
                                    }
                                </div>
                            </td>
                            <td>
                                <span style="font-weight: 600; color: ${dataTypeColor}" 
                                    title="${tooltip}">
                                    ${overallDataType}
                                    ${tooltip ? ' ⓘ' : ''}
                                </span>
                            </td>
                        </tr>
                    `;
                }
            }

            html += `
                    </tbody>
                </table>
                <div style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 5px; font-size: 0.9em;">
                    <strong>Data Legend:</strong>
                    <span style="color: #27ae60;">● Actual</span> | 
                    <span style="color: #e67e22;">● Predicted</span> | 
                    <span style="color: #e67e22;">● Estimated Chlorophyll</span> (calculated from Week 2-3 trend)
                </div>
            `;

            container.innerHTML = html;
        }
    </script>
</body>
</html>