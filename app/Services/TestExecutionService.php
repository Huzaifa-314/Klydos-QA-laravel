<?php

namespace App\Services;

use App\Models\TestCase;
use App\Models\TestRun;
use App\Models\TestDefinition;
use Illuminate\Support\Facades\Http;

class TestExecutionService
{
    /**
     * Run the test case and store the result.
     *
     * @param TestCase $testCase
     * @param TestRun|null $testRun If provided, updates existing test run with progress
     * @return TestRun
     */
    public function run(TestCase $testCase, ?TestRun $testRun = null): TestRun
    {
        // Create test run if not provided
        if (!$testRun) {
            $testRun = $testCase->testRuns()->create([
                'status' => 'running',
                'current_step' => 0,
                'total_steps' => count($testCase->steps),
                'result' => null,
                'logs' => [],
                'executed_at' => now(),
            ]);
        }

        // Call backend API
        $websiteUrl = $testCase->testDefinition->website->url;
        $apiUrl = config('services.test_execution_api.url');
        
        try {
            $response = Http::timeout(120)->post($apiUrl . '/api/test/execute', [
                'test_run_id' => (string) $testRun->id,
                'website_url' => $websiteUrl,
                'steps' => $testCase->steps,
                'expected_result' => $testCase->expected_result,
                'options' => [
                    'headless' => true,
                    'timeout' => 30000,
                    'screenshot_on_failure' => true,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Extract screenshot (could be single screenshot or first from screenshots array)
                $screenshot = null;
                if (isset($data['screenshot']) && !empty($data['screenshot'])) {
                    $screenshot = $data['screenshot'];
                } elseif (isset($data['screenshots']) && is_array($data['screenshots']) && !empty($data['screenshots'])) {
                    $screenshot = $data['screenshots'][0];
                }
                
                // Update test run with results
                $testRun->update([
                    'status' => $data['status'],
                    'current_step' => $data['current_step'],
                    'total_steps' => $data['total_steps'],
                    'result' => $data['result'],
                    'logs' => $data['logs'],
                    'screenshot' => $screenshot,
                ]);
            } else {
                // Handle error
                $errorBody = $response->body();
                $testRun->update([
                    'status' => 'completed',
                    'result' => 'fail',
                    'logs' => array_merge($testRun->logs ?? [], [
                        '[ERROR] Backend API call failed: ' . $errorBody
                    ]),
                ]);
            }
        } catch (\Exception $e) {
            // Handle exception (network error, timeout, etc.)
            $testRun->update([
                'status' => 'completed',
                'result' => 'fail',
                'logs' => array_merge($testRun->logs ?? [], [
                    '[ERROR] Backend API exception: ' . $e->getMessage()
                ]),
            ]);
        }

        return $testRun;
    }

    /**
     * Execute a single step of a test run (for progressive execution)
     * current_step represents the number of steps completed (0 = none completed yet)
     */
    public function executeStep(TestRun $testRun): TestRun
    {
        $testCase = $testRun->testCase;
        $websiteUrl = $testCase->testDefinition->website->url;
        $apiUrl = config('services.test_execution_api.url');
        
        // Check if already completed
        $completedSteps = $testRun->current_step ?? 0;
        if ($completedSteps >= count($testCase->steps) || $testRun->status === 'completed') {
            return $testRun->fresh();
        }
        
        try {
            // Call backend API for single step execution
            $response = Http::timeout(120)->post($apiUrl . '/api/test/execute-step', [
                'test_run_id' => (string) $testRun->id,
                'website_url' => $websiteUrl,
                'current_step' => $completedSteps,
                'steps' => $testCase->steps,
                'previous_state' => $testRun->previous_state ?? null,
                'options' => [
                    'headless' => true,
                    'timeout' => 30000,
                    'capture_live_screenshots' => true,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Extract screenshot (could be single screenshot or first from screenshots array)
                $screenshot = null;
                if (isset($data['screenshot']) && !empty($data['screenshot'])) {
                    $screenshot = $data['screenshot'];
                } elseif (isset($data['screenshots']) && is_array($data['screenshots']) && !empty($data['screenshots'])) {
                    $screenshot = $data['screenshots'][0];
                }
                
                // Update test run
                $testRun->update([
                    'status' => $data['status'],
                    'current_step' => $data['current_step'],
                    'total_steps' => $data['total_steps'],
                    'result' => $data['result'],
                    'logs' => array_merge($testRun->logs ?? [], $data['logs']),
                    'previous_state' => $data['next_state'] ?? null,
                    'screenshot' => $screenshot ?? $testRun->screenshot, // Keep existing screenshot if no new one
                ]);
            } else {
                // Handle error
                $errorBody = $response->body();
                $testRun->update([
                    'status' => 'completed',
                    'result' => 'fail',
                    'logs' => array_merge($testRun->logs ?? [], [
                        '[ERROR] Backend API call failed: ' . $errorBody
                    ]),
                ]);
            }
        } catch (\Exception $e) {
            // Handle exception (network error, timeout, etc.)
            $testRun->update([
                'status' => 'completed',
                'result' => 'fail',
                'logs' => array_merge($testRun->logs ?? [], [
                    '[ERROR] Backend API exception: ' . $e->getMessage()
                ]),
            ]);
        }

        return $testRun->fresh();
    }

    /**
     * Run AI-driven test execution (no pre-generated steps)
     *
     * @param TestDefinition $testDefinition
     * @return TestRun
     */
    public function runAiDriven(TestDefinition $testDefinition): TestRun
    {
        $website = $testDefinition->website;
        $websiteUrl = $website->url;
        $apiUrl = config('services.test_execution_api.url');

        // Create a test case if it doesn't exist (for backward compatibility)
        $testCase = $testDefinition->testCases()->first();
        if (!$testCase) {
            $testCase = $testDefinition->testCases()->create([
                'steps' => [], // Empty steps for AI-driven execution
                'status' => 'running',
                'expected_result' => 'Operation successful',
                'generation_source' => 'ai_driven',
            ]);
        } else {
            $testCase->update(['status' => 'running']);
        }

        // Create test run
        $testRun = $testCase->testRuns()->create([
            'status' => 'running',
            'current_step' => 0,
            'total_steps' => 0, // Will be determined during execution
            'result' => null,
            'logs' => [],
            'executed_at' => now(),
        ]);

        try {
            // Call AI-driven execution endpoint
            $response = Http::timeout(300)->post($apiUrl . '/api/test/execute-ai', [
                'test_run_id' => (string) $testRun->id,
                'website_url' => $websiteUrl,
                'test_definition' => $testDefinition->description,
                'options' => [
                    'headless' => true,
                    'timeout' => 30000,
                    'screenshot_on_failure' => true,
                    'capture_live_screenshots' => true,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Extract screenshot (could be single screenshot or first from screenshots array)
                $screenshot = null;
                if (isset($data['screenshot']) && !empty($data['screenshot'])) {
                    $screenshot = $data['screenshot'];
                } elseif (isset($data['screenshots']) && is_array($data['screenshots']) && !empty($data['screenshots'])) {
                    $screenshot = $data['screenshots'][0];
                }
                
                // Update test run with results
                $testRun->update([
                    'status' => $data['status'] ?? 'completed',
                    'current_step' => $data['current_step'] ?? 0,
                    'total_steps' => $data['total_steps'] ?? 0,
                    'result' => $data['result'] ?? 'fail',
                    'logs' => $data['logs'] ?? [],
                    'screenshot' => $screenshot,
                ]);

                // Store executed actions if available
                if (isset($data['executed_actions'])) {
                    $testRun->update([
                        'logs' => array_merge($testRun->logs ?? [], [
                            '[AI] Executed ' . count($data['executed_actions']) . ' actions',
                            '[AI] Actions: ' . json_encode($data['executed_actions']),
                        ]),
                    ]);
                }
            } else {
                // Handle error
                $errorBody = $response->body();
                $testRun->update([
                    'status' => 'completed',
                    'result' => 'fail',
                    'logs' => array_merge($testRun->logs ?? [], [
                        '[ERROR] Backend API call failed: ' . $errorBody
                    ]),
                ]);
            }
        } catch (\Exception $e) {
            // Handle exception (network error, timeout, etc.)
            $testRun->update([
                'status' => 'completed',
                'result' => 'fail',
                'logs' => array_merge($testRun->logs ?? [], [
                    '[ERROR] Backend API exception: ' . $e->getMessage()
                ]),
            ]);
        }

        $testCase->update(['status' => 'completed']);

        return $testRun->fresh();
    }

    /**
     * Start AI-driven test execution asynchronously (progressive execution)
     *
     * @param TestDefinition $testDefinition
     * @return TestRun
     */
    public function runAiDrivenAsync(TestDefinition $testDefinition): TestRun
    {
        $website = $testDefinition->website;
        $websiteUrl = $website->url;

        // Create a test case if it doesn't exist (for backward compatibility)
        $testCase = $testDefinition->testCases()->first();
        if (!$testCase) {
            $testCase = $testDefinition->testCases()->create([
                'steps' => [], // Empty steps for AI-driven execution
                'status' => 'pending',
                'expected_result' => 'Operation successful',
                'generation_source' => 'ai_driven',
            ]);
        } else {
            $testCase->update(['status' => 'pending']);
        }

        // Create test run with pending status - execution will start when page loads
        $testRun = $testCase->testRuns()->create([
            'status' => 'pending',
            'current_step' => 0,
            'total_steps' => 0, // Will be determined during execution
            'result' => null,
            'logs' => [],
            'executed_at' => now(),
        ]);

        // Don't execute first step immediately - wait for frontend to be ready
        // Execution will be triggered by the progress endpoint when frontend calls it

        return $testRun->fresh();
    }

    /**
     * Execute a single AI-driven step (for progressive execution)
     *
     * @param TestRun $testRun
     * @return TestRun
     */
    public function executeAiDrivenStep(TestRun $testRun): TestRun
    {
        $testCase = $testRun->testCase;
        $testDefinition = $testCase->testDefinition;
        $websiteUrl = $testDefinition->website->url;
        $apiUrl = config('services.test_execution_api.url');
        
        // Check if already completed
        if ($testRun->status === 'completed') {
            return $testRun->fresh();
        }
        
        try {
            // Call backend API for single AI-driven step execution
            $response = Http::timeout(120)->post($apiUrl . '/api/test/execute-ai-step', [
                'test_run_id' => (string) $testRun->id,
                'website_url' => $websiteUrl,
                'test_definition' => $testDefinition->description,
                'current_step' => $testRun->current_step ?? 0,
                'executed_actions' => $testRun->executed_actions ?? [],
                'previous_state' => $testRun->previous_state ?? null,
                'options' => [
                    'headless' => true,
                    'timeout' => 30000,
                    'capture_live_screenshots' => true,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Extract screenshot (could be single screenshot or first from screenshots array)
                $screenshot = null;
                if (isset($data['screenshot']) && !empty($data['screenshot'])) {
                    $screenshot = $data['screenshot'];
                } elseif (isset($data['screenshots']) && is_array($data['screenshots']) && !empty($data['screenshots'])) {
                    $screenshot = $data['screenshots'][0];
                }
                
                // Update test run
                $testRun->update([
                    'status' => $data['status'] ?? 'running',
                    'current_step' => $data['current_step'] ?? ($testRun->current_step ?? 0),
                    'total_steps' => $data['total_steps'] ?? ($testRun->current_step ?? 0),
                    'result' => $data['result'] ?? null,
                    'logs' => array_merge($testRun->logs ?? [], $data['logs'] ?? []),
                    'previous_state' => $data['next_state'] ?? null,
                    'executed_actions' => $data['executed_actions'] ?? $testRun->executed_actions ?? [],
                    'screenshot' => $screenshot ?? $testRun->screenshot, // Keep existing screenshot if no new one
                ]);

                // Update test case status if completed
                if ($data['status'] === 'completed') {
                    $testCase->update(['status' => 'completed']);
                }
            } else {
                // Handle error
                $errorBody = $response->body();
                $testRun->update([
                    'status' => 'completed',
                    'result' => 'fail',
                    'logs' => array_merge($testRun->logs ?? [], [
                        '[ERROR] Backend API call failed: ' . $errorBody
                    ]),
                ]);
                $testCase->update(['status' => 'completed']);
            }
        } catch (\Exception $e) {
            // Handle exception (network error, timeout, etc.)
            $testRun->update([
                'status' => 'completed',
                'result' => 'fail',
                'logs' => array_merge($testRun->logs ?? [], [
                    '[ERROR] Backend API exception: ' . $e->getMessage()
                ]),
            ]);
            $testCase->update(['status' => 'completed']);
        }

        return $testRun->fresh();
    }

    /**
     * Stop test execution for all running test cases in a test definition
     *
     * @param TestDefinition $testDefinition
     * @return array
     */
    public function stopTestExecution(TestDefinition $testDefinition): array
    {
        $stoppedCount = 0;
        $apiUrl = config('services.test_execution_api.url');
        
        // Get all test cases for this definition
        $testCases = $testDefinition->testCases()->with(['testRuns' => function ($query) {
            $query->latest()->limit(1);
        }])->get();
        
        foreach ($testCases as $testCase) {
            $latestTestRun = $testCase->testRuns->first();
            
            if ($latestTestRun && ($latestTestRun->status === 'running' || $latestTestRun->status === 'pending')) {
                // Call API server to stop the test run
                try {
                    $response = Http::timeout(5)->post($apiUrl . '/api/test/stop/' . $latestTestRun->id);
                    
                    if (!$response->successful()) {
                        // Log but continue - we'll still mark it as stopped in Laravel
                        \Log::warning("Failed to stop test run {$latestTestRun->id} in API server: " . $response->body());
                    }
                } catch (\Exception $e) {
                    // Log but continue - we'll still mark it as stopped in Laravel
                    \Log::warning("Exception while stopping test run {$latestTestRun->id} in API server: " . $e->getMessage());
                }
                
                // Mark test run as stopped in Laravel
                $latestTestRun->update([
                    'status' => 'completed',
                    'result' => 'stopped',
                    'logs' => array_merge($latestTestRun->logs ?? [], [
                        '[INFO] Test execution stopped by user',
                        '[INFO] Execution stopped at step ' . ($latestTestRun->current_step ?? 0),
                    ]),
                ]);
                
                // Update test case status
                $testCase->update(['status' => 'completed']);
                
                $stoppedCount++;
            }
        }
        
        return [
            'stopped_count' => $stoppedCount,
        ];
    }
}
