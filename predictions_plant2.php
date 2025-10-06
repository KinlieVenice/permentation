<?php
// predictions.php - Complete PHP solution without Python
class PlantGrowthPredictor {
    private $data;
    
    public function __construct() {
        $this->data = [
            'Week' => [1, 2, 3, 1, 2, 3],
            'Spray' => ['Manual', 'Manual', 'Manual', 'Machine', 'Machine', 'Machine'],
            'LeafCount' => [2.024, 3.498, 3.774, 2.197, 2.428, 4.631],
            'Survivability' => [98.5, 97.5, 98.5, 99.5, 98, 98.5],
            'Chlorophyll' => [0, 0.521, 0.382, 0, 0.514, 0.433]
        ];
    }
    
    // Simple linear regression using least squares method
    private function linearRegression($x, $y) {
        $n = count($x);
        $sum_x = array_sum($x);
        $sum_y = array_sum($y);
        $sum_xy = 0;
        $sum_xx = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $sum_xy += $x[$i] * $y[$i];
            $sum_xx += $x[$i] * $x[$i];
        }
        
        $slope = ($n * $sum_xy - $sum_x * $sum_y) / ($n * $sum_xx - $sum_x * $sum_x);
        $intercept = ($sum_y - $slope * $sum_x) / $n;
        
        return ['slope' => $slope, 'intercept' => $intercept];
    }
    
    public function predictFutureValues() {
        $predictions = [
            'actual_data' => $this->data,
            'predictions' => [],
            'models_info' => []
        ];
        
        $metrics = ['LeafCount', 'Survivability', 'Chlorophyll'];
        
        foreach ($metrics as $metric) {
            // Separate data by spray type
            $manual_data = [];
            $machine_data = [];
            
            for ($i = 0; $i < count($this->data['Week']); $i++) {
                if ($this->data['Spray'][$i] === 'Manual') {
                    $manual_data[] = [
                        'week' => $this->data['Week'][$i],
                        'value' => $this->data[$metric][$i]
                    ];
                } else {
                    $machine_data[] = [
                        'week' => $this->data['Week'][$i],
                        'value' => $this->data[$metric][$i]
                    ];
                }
            }
            
            // Perform regression for each spray type
            $manual_weeks = array_column($manual_data, 'week');
            $manual_values = array_column($manual_data, 'value');
            $manual_model = $this->linearRegression($manual_weeks, $manual_values);
            
            $machine_weeks = array_column($machine_data, 'week');
            $machine_values = array_column($machine_data, 'value');
            $machine_model = $this->linearRegression($machine_weeks, $machine_values);
            
            // Store model info
            $predictions['models_info'][$metric] = [
                'manual' => $manual_model,
                'machine' => $machine_model
            ];
            
            // Generate predictions for weeks 1-6
            $metric_predictions = [];
            for ($week = 1; $week <= 6; $week++) {
                $manual_pred = $manual_model['slope'] * $week + $manual_model['intercept'];
                $machine_pred = $machine_model['slope'] * $week + $machine_model['intercept'];
                
                // Cap survivability at 100%
                if ($metric === 'Survivability') {
                    $manual_pred = min($manual_pred, 100);
                    $machine_pred = min($machine_pred, 100);
                }
                
                $metric_predictions[] = [
                    'week' => $week,
                    'spray_type' => 'Manual',
                    'predicted_value' => round($manual_pred, 2),
                    'is_actual' => $week <= 3
                ];
                
                $metric_predictions[] = [
                    'week' => $week,
                    'spray_type' => 'Machine',
                    'predicted_value' => round($machine_pred, 2),
                    'is_actual' => $week <= 3
                ];
            }
            
            $predictions['predictions'][$metric] = $metric_predictions;
        }
        
        return $predictions;
    }
    
    public function formatForCharts($predictions) {
        $formatted = [];
        
        foreach (['LeafCount', 'Survivability', 'Chlorophyll'] as $metric) {
            $formatted[$metric] = [
                'weeks' => range(1, 6),
                'manual' => [],
                'machine' => [],
                'manual_actual' => [],
                'machine_actual' => []
            ];
            
            // Initialize arrays with null values
            for ($i = 0; $i < 6; $i++) {
                $formatted[$metric]['manual'][$i] = null;
                $formatted[$metric]['machine'][$i] = null;
                $formatted[$metric]['manual_actual'][$i] = null;
                $formatted[$metric]['machine_actual'][$i] = null;
            }
            
            // Fill with actual data and predictions
            foreach ($predictions['predictions'][$metric] as $point) {
                $index = $point['week'] - 1;
                
                if ($point['spray_type'] === 'Manual') {
                    $formatted[$metric]['manual'][$index] = $point['predicted_value'];
                    if ($point['is_actual']) {
                        $formatted[$metric]['manual_actual'][$index] = $point['predicted_value'];
                    }
                } else {
                    $formatted[$metric]['machine'][$index] = $point['predicted_value'];
                    if ($point['is_actual']) {
                        $formatted[$metric]['machine_actual'][$index] = $point['predicted_value'];
                    }
                }
            }
        }
        
        return $formatted;
    }
}

// Handle the request
$predictor = new PlantGrowthPredictor();
$predictions = $predictor->predictFutureValues();
$chartData = $predictor->formatForCharts($predictions);

// Output as JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
echo json_encode([
    'success' => true,
    'predictions' => $predictions,
    'chart_data' => $chartData
]);
?>