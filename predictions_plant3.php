<?php
class PlantGrowthPredictor {
    private $data;
    
    public function __construct() {
        $this->data = [
            'Week' => [1, 2, 3, 1, 2, 3],
            'Spray' => ['Manual', 'Manual', 'Manual', 'Machine', 'Machine', 'Machine'],
            'LeafCount' => [8, 11, 13, 10, 13, 15],
            'Survivability' => [100, 95, 90, 100, 98, 96],
            'Chlorophyll' => [null, 0.67, 0.71, null, 0.70, 0.74] // No data for week 1
        ];
    }
    
    // Linear regression that handles available data points
    private function linearRegression($x, $y) {
        // Filter out null values but keep the data points
        $valid_data = [];
        for ($i = 0; $i < count($x); $i++) {
            if ($y[$i] !== null) {
                $valid_data[] = [
                    'x' => $x[$i],
                    'y' => $y[$i]
                ];
            }
        }
        
        // We need at least 2 data points for regression
        if (count($valid_data) < 2) {
            return ['slope' => 0, 'intercept' => 0, 'valid' => false, 'data_points' => count($valid_data)];
        }
        
        $n = count($valid_data);
        $sum_x = 0;
        $sum_y = 0;
        $sum_xy = 0;
        $sum_xx = 0;
        
        foreach ($valid_data as $point) {
            $sum_x += $point['x'];
            $sum_y += $point['y'];
            $sum_xy += $point['x'] * $point['y'];
            $sum_xx += $point['x'] * $point['x'];
        }
        
        $slope = ($n * $sum_xy - $sum_x * $sum_y) / ($n * $sum_xx - $sum_x * $sum_x);
        $intercept = ($sum_y - $slope * $sum_x) / $n;
        
        return [
            'slope' => $slope, 
            'intercept' => $intercept, 
            'valid' => true, 
            'data_points' => count($valid_data)
        ];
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
            
            // Perform regression for each spray type using available data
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
            
            // Generate data for all weeks (1-6)
            $metric_predictions = [];
            for ($week = 1; $week <= 6; $week++) {
                // For weeks 1-3: Use actual data where available
                // For weeks 4-6: Use predictions
                // Special case: For Chlorophyll week 1, use prediction since we have no data
                
                $is_future_week = $week >= 4;
                $is_chlorophyll_missing_week1 = ($metric === 'Chlorophyll' && $week === 1);
                
                $use_prediction = $is_future_week || $is_chlorophyll_missing_week1;
                
                // Manual spray
                $manual_actual_value = null;
                $manual_pred_value = null;
                
                // Find actual value if it exists
                foreach ($manual_data as $data_point) {
                    if ($data_point['week'] === $week && $data_point['value'] !== null) {
                        $manual_actual_value = $data_point['value'];
                    }
                }
                
                // Calculate prediction if needed
                if ($use_prediction && $manual_model['valid']) {
                    $manual_pred_value = $manual_model['slope'] * $week + $manual_model['intercept'];
                    
                    // Apply constraints
                    if ($metric === 'Survivability') {
                        if ($manual_pred_value > 100) $manual_pred_value = 100;
                        if ($manual_pred_value < 0) $manual_pred_value = 0;
                    }
                    if ($metric === 'Chlorophyll' && $manual_pred_value < 0) {
                        $manual_pred_value = 0;
                    }
                    
                    $manual_pred_value = round($manual_pred_value, 3);
                }
                
                // Machine spray
                $machine_actual_value = null;
                $machine_pred_value = null;
                
                // Find actual value if it exists
                foreach ($machine_data as $data_point) {
                    if ($data_point['week'] === $week && $data_point['value'] !== null) {
                        $machine_actual_value = $data_point['value'];
                    }
                }
                
                // Calculate prediction if needed
                if ($use_prediction && $machine_model['valid']) {
                    $machine_pred_value = $machine_model['slope'] * $week + $machine_model['intercept'];
                    
                    // Apply constraints
                    if ($metric === 'Survivability') {
                        if ($machine_pred_value > 100) $machine_pred_value = 100;
                        if ($machine_pred_value < 0) $machine_pred_value = 0;
                    }
                    if ($metric === 'Chlorophyll' && $machine_pred_value < 0) {
                        $machine_pred_value = 0;
                    }
                    
                    $machine_pred_value = round($machine_pred_value, 3);
                }
                
                // Manual data point
                $metric_predictions[] = [
                    'week' => $week,
                    'spray_type' => 'Manual',
                    'value' => $use_prediction ? $manual_pred_value : $manual_actual_value,
                    'is_actual' => !$use_prediction && $manual_actual_value !== null,
                    'is_prediction' => $use_prediction,
                    'data_type' => $use_prediction ? 'predicted' : ($manual_actual_value !== null ? 'actual' : 'missing')
                ];
                
                // Machine data point
                $metric_predictions[] = [
                    'week' => $week,
                    'spray_type' => 'Machine',
                    'value' => $use_prediction ? $machine_pred_value : $machine_actual_value,
                    'is_actual' => !$use_prediction && $machine_actual_value !== null,
                    'is_prediction' => $use_prediction,
                    'data_type' => $use_prediction ? 'predicted' : ($machine_actual_value !== null ? 'actual' : 'missing')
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
            
            // Fill with data
            foreach ($predictions['predictions'][$metric] as $point) {
                $index = $point['week'] - 1;
                
                if ($point['spray_type'] === 'Manual') {
                    if ($point['is_actual']) {
                        // Actual data
                        $formatted[$metric]['manual_actual'][$index] = $point['value'];
                        $formatted[$metric]['manual'][$index] = $point['value'];
                    } else if ($point['is_prediction']) {
                        // Prediction
                        $formatted[$metric]['manual'][$index] = $point['value'];
                    }
                    // If both are false, it remains null (missing data)
                } else {
                    if ($point['is_actual']) {
                        // Actual data
                        $formatted[$metric]['machine_actual'][$index] = $point['value'];
                        $formatted[$metric]['machine'][$index] = $point['value'];
                    } else if ($point['is_prediction']) {
                        // Prediction
                        $formatted[$metric]['machine'][$index] = $point['value'];
                    }
                    // If both are false, it remains null (missing data)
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