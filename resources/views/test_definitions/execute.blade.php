<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <nav class="flex text-sm text-gray-500 mb-1" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('test-definitions.index') }}" class="inline-flex items-center hover:text-gray-900">
                                Test Definitions
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                </svg>
                                <a href="{{ route('test-definitions.show', $testDefinition) }}" class="hover:text-gray-900">
                                    {{ Str::limit($testDefinition->description, 50) }}
                                </a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                                </svg>
                                <span class="ml-1 text-gray-700 font-medium">Test Execution</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    Test Execution
                </h2>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Desktop: Two-column layout, Mobile: Stacked -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-6">
            <!-- Left Column: Execution Logs & Live Screenshots (Desktop) / First (Mobile) -->
            <div class="lg:sticky lg:top-6 lg:h-[calc(100vh-3rem)] flex flex-col">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 flex flex-col flex-grow">
                    <!-- Tab Navigation -->
                    <div class="border-b border-gray-200 bg-gray-50/50 flex-shrink-0">
                        <nav class="flex -mb-px" aria-label="Tabs">
                            <button id="tab-execution-logs" class="tab-button active flex-1 px-4 py-3 text-sm font-medium text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors" data-tab="execution-logs">
                                Execution Logs
                            </button>
                            <button id="tab-live-screenshots" class="tab-button flex-1 px-4 py-3 text-sm font-medium text-center border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors" data-tab="live-screenshots">
                                Live Screenshots
                            </button>
                        </nav>
                    </div>
                    
                    <!-- Tab Content: Execution Logs -->
                    <div id="tab-content-execution-logs" class="tab-content flex flex-col flex-grow min-h-0">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center flex-shrink-0">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Execution Logs</h3>
                                <p class="text-sm text-gray-500 mt-1">Combined real-time test execution output</p>
                            </div>
                            <button id="clear-logs-btn" class="text-sm text-gray-600 hover:text-gray-900 border border-gray-300 px-3 py-1 rounded hover:bg-gray-50 transition">
                                Clear
                            </button>
                        </div>
                        <div class="bg-[#1e1e1e] rounded-b-xl shadow-2xl overflow-hidden flex-grow flex flex-col min-h-0">
                            <div class="bg-[#2d2d2d] px-4 py-2 flex items-center gap-2 border-b border-[#3e3e3e] flex-shrink-0">
                                <div class="flex gap-2">
                                    <div class="w-3 h-3 rounded-full bg-[#ff5f56]"></div>
                                    <div class="w-3 h-3 rounded-full bg-[#ffbd2e]"></div>
                                    <div class="w-3 h-3 rounded-full bg-[#27c93f]"></div>
                                </div>
                                <div class="ml-4 text-xs text-gray-400 font-mono">klydos-agent execution-log</div>
                            </div>
                            <div id="logs-container" class="p-6 font-mono text-sm leading-relaxed overflow-x-auto overflow-y-auto flex-grow">
                                <div class="text-gray-500">Waiting for execution to start...</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tab Content: Live Screenshots -->
                    <div id="tab-content-live-screenshots" class="tab-content hidden flex flex-col flex-grow min-h-0">
                        <div class="p-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center flex-shrink-0">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Live Screenshots</h3>
                                <p class="text-sm text-gray-500 mt-1">Real-time screenshots captured during test execution</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 flex-grow overflow-y-auto overflow-x-hidden p-6 min-h-0">
                            <div id="live-screenshots-container" class="space-y-4">
                                <div class="text-center text-gray-500 py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p>Waiting for screenshots...</p>
                                    <p class="text-xs text-gray-400 mt-1">Screenshots will appear here as the test executes</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Progress Information (Desktop) / Second (Mobile) -->
            <div class="space-y-6">
                <!-- Test Definition Info -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $testDefinition->description }}</h3>
                                <p class="text-sm text-gray-500 mt-1">
                                    Website: <a href="{{ route('websites.show', $testDefinition->website) }}" class="text-indigo-600 hover:text-indigo-800">{{ $testDefinition->website->url }}</a>
                                </p>
                            </div>
                            <div id="status-badge" class="px-4 py-2 rounded-lg text-sm font-bold uppercase tracking-wider bg-gray-100 text-gray-700 border border-gray-200">
                                PENDING
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Test Cases -->
                <div id="test-cases-container" class="space-y-4">
                    @foreach($testDefinition->testCases as $testCaseIndex => $testCase)
                        @php
                            $latestTestRun = $testCase->testRuns->first();
                            $steps = $testCase->steps ?? [];
                        @endphp
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 test-case-card" data-test-case-id="{{ $testCase->id }}">
                            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-lg font-bold text-gray-900">Test Case #{{ $testCaseIndex + 1 }}</h3>
                                            <!-- AI Thinking Indicator -->
                                            <div class="ai-thinking-indicator hidden flex items-center gap-2 text-sm text-indigo-600">
                                                <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                <span class="font-medium">AI thinking...</span>
                                            </div>
                                        </div>
                                        <p class="text-sm text-gray-500 mt-1">{{ count($steps) }} steps</p>
                                    </div>
                                    <div class="test-case-status-badge px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider bg-gray-100 text-gray-700 border border-gray-200">
                                        PENDING
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Test Case Progress -->
                            <div class="p-6 border-b border-gray-100">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm text-gray-600">Progress</span>
                                        <svg class="test-case-progress-spinner animate-spin h-4 w-4 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-1 overflow-hidden relative">
                                    <div class="test-case-progress-bar-loading-container" style="display: none;">
                                        <div class="test-case-progress-bar-indicator absolute top-0 h-full bg-purple-600 rounded-full animate-loading-indicator" style="width: 200px;"></div>
                                    </div>
                                    <div class="test-case-progress-bar bg-indigo-600 h-1 transition-all duration-300 ease-out rounded-full" style="width: 0%"></div>
                                </div>
                            </div>

                            <!-- Test Case Steps -->
                            <div class="p-6">
                                @if(empty($steps))
                                    <!-- AI-Driven Execution: Steps will be populated dynamically -->
                                    <div class="test-case-steps space-y-2" id="ai-driven-steps-{{ $testCase->id }}">
                                        <div class="text-sm text-gray-500 italic">
                                            Waiting for AI to decide actions... Steps will appear here as they are executed.
                                        </div>
                                    </div>
                                @else
                                    <!-- Pre-generated Steps -->
                                    <div class="test-case-steps space-y-2">
                                        @foreach($steps as $index => $step)
                                            <div class="step-item flex items-start gap-3 p-3 rounded-lg border border-gray-200 bg-gray-50 transition-all" data-step="{{ $index + 1 }}" data-test-case-id="{{ $testCase->id }}">
                                                <div class="step-icon flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                                    {{ $index + 1 }}
                                                </div>
                                                <div class="flex-grow">
                                                    <div class="font-semibold text-sm text-gray-900 mb-1">
                                                        {{ ucfirst(str_replace('_', ' ', $step['action'] ?? 'Unknown')) }}
                                                    </div>
                                                    <div class="text-xs text-gray-600 font-mono space-y-1">
                                                        @if(isset($step['url']))
                                                            <div>URL: <span class="text-indigo-600">{{ $step['url'] }}</span></div>
                                                        @endif
                                                        @if(isset($step['selector']))
                                                            <div>Selector: <span class="text-indigo-600">{{ $step['selector'] }}</span></div>
                                                        @endif
                                                        @if(isset($step['value']))
                                                            <div>Value: <span class="text-indigo-600">{{ $step['value'] }}</span></div>
                                                        @endif
                                                    </div>
                                                    <div class="step-status mt-1 text-xs font-medium"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Actions -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                    <div class="p-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Actions</h3>
                            <p class="text-sm text-gray-500 mt-1">Manage test execution</p>
                        </div>
                        <div class="flex gap-3">
                            <a href="{{ route('test-definitions.show', $testDefinition) }}" class="px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                                Back to Definition
                            </a>
                            <button id="stop-btn" class="px-4 py-2 bg-red-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition hidden">
                                Stop Test
                            </button>
                            <button id="re-run-btn" class="px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition hidden">
                                Re-run All Tests
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    @push('styles')
    <style>
        @keyframes loading-indicator {
            0% {
                left: -200px;
            }
            100% {
                left: 100%;
            }
        }
        
        .animate-loading-indicator {
            animation: loading-indicator 0.8s linear infinite;
        }
        
        .test-case-progress-bar-loading-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
    </style>
    @endpush

    @push('scripts')
    @php
        // Prepare test cases data with their latest test runs
        $testCasesData = $testDefinition->testCases->map(function($testCase) {
            $latestTestRun = $testCase->testRuns->first();
            return [
                'id' => $testCase->id,
                'steps' => $testCase->steps ?? [],
                'testRun' => $latestTestRun ? [
                    'id' => $latestTestRun->id,
                    'status' => $latestTestRun->status,
                    'current_step' => $latestTestRun->current_step ?? 0,
                    'total_steps' => $latestTestRun->total_steps ?? count($testCase->steps ?? []),
                    'result' => $latestTestRun->result,
                    'logs' => $latestTestRun->logs ?? [],
                    'screenshot' => $latestTestRun->screenshot ?? null,
                    'executed_actions' => $latestTestRun->executed_actions ?? null,
                ] : null,
            ];
        })->values()->toArray();
    @endphp
    <script>
        (function() {
            // Wait for DOM to be ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initExecution);
            } else {
                initExecution();
            }

            function initExecution() {
                // API configuration
                const testDefinitionId = {{ $testDefinition->id }};
                const testRunId = {{ $testRun->id }};
                const progressUrl = `{{ route('test-definitions.progress', ['testDefinition' => $testDefinition->id, 'testRun' => $testRun->id]) }}`;
                const runAsyncUrl = `{{ route('test-definitions.run', ['testDefinition' => $testDefinition->id]) }}?async=1`;
                const stopUrl = `{{ route('test-definitions.stop', ['testDefinition' => $testDefinition->id, 'testRun' => $testRun->id]) }}`;
                
                // Test cases data from server with their latest test runs
                const testCasesData = @json($testCasesData);
                
                let isCompleted = false;
                let allLogs = [];
                let pollingInterval = null;
                let testCaseStates = {};
                let testCases = Array.isArray(testCasesData) ? testCasesData : [];
                let activeTab = 'execution-logs'; // Track active tab
                let executionStarted = false; // Flag to prevent duplicate execution starts
                let screenshotUpdateTimeout = null; // Timeout for debounced screenshot updates

                // Elements
                const statusBadge = document.getElementById('status-badge');
                const logsContainer = document.getElementById('logs-container');
                const reRunBtn = document.getElementById('re-run-btn');
                const stopBtn = document.getElementById('stop-btn');
                const clearLogsBtn = document.getElementById('clear-logs-btn');
                
                // Track last activity time per test case for AI thinking detection
                let lastActivityTime = {};
                
                // Tab elements
                const tabButtons = document.querySelectorAll('.tab-button');
                const tabContents = document.querySelectorAll('.tab-content');

                if (!logsContainer) {
                    console.error('Logs container not found');
                    return;
                }

                // Tab switching functionality
                function switchTab(tabName) {
                    activeTab = tabName;
                    
                    // Update tab buttons
                    tabButtons.forEach(btn => {
                        const isActive = btn.getAttribute('data-tab') === tabName;
                        if (isActive) {
                            btn.classList.add('active', 'text-indigo-600', 'border-indigo-500');
                            btn.classList.remove('text-gray-500', 'border-transparent');
                        } else {
                            btn.classList.remove('active', 'text-indigo-600', 'border-indigo-500');
                            btn.classList.add('text-gray-500', 'border-transparent');
                        }
                    });
                    
                    // Update tab contents
                    tabContents.forEach(content => {
                        if (content.id === `tab-content-${tabName}`) {
                            content.classList.remove('hidden');
                            content.classList.add('flex');
                        } else {
                            content.classList.add('hidden');
                            content.classList.remove('flex');
                        }
                    });
                    
                    // If switching to live screenshots tab, update the display immediately
                    if (tabName === 'live-screenshots') {
                        // Clear any pending screenshot update timeout
                        if (screenshotUpdateTimeout) {
                            clearTimeout(screenshotUpdateTimeout);
                            screenshotUpdateTimeout = null;
                        }
                        // Show current screenshots immediately when switching to this tab
                        updateLiveScreenshots();
                    }
                }
                
                // Add click handlers to tab buttons
                tabButtons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const tabName = btn.getAttribute('data-tab');
                        switchTab(tabName);
                    });
                });

                // Merge new logs with existing logs (avoid duplicates) - defined early for initialization
                function mergeLogs(newLogs) {
                    if (!Array.isArray(newLogs)) return;
                    
                    newLogs.forEach(log => {
                        if (typeof log === 'string' && !allLogs.includes(log)) {
                            allLogs.push(log);
                        }
                    });
                    
                    // Keep only last 1000 logs to prevent memory issues
                    if (allLogs.length > 1000) {
                        allLogs = allLogs.slice(-1000);
                    }
                    
                    updateLogs(allLogs);
                }

                // Update logs function
                function updateLogs(logs) {
                    if (!logsContainer) return;
                    logsContainer.innerHTML = '';
                    logs.forEach(log => {
                        const logLine = document.createElement('div');
                        logLine.className = 'mb-1 flex';
                        
                        const prompt = document.createElement('span');
                        prompt.className = 'text-gray-500 mr-4 select-none';
                        prompt.textContent = '$';
                        
                        const content = document.createElement('span');
                        
                        // Color code based on log type
                        if (log.includes('[ERROR]') || log.includes('FAILED') || log.includes('FAIL')) {
                            content.className = 'text-red-400';
                            content.textContent = log;
                        } else if (log.includes('[STEP') && log.includes('✓')) {
                            // Success checkmark
                            const beforeCheck = log.substring(0, log.indexOf('✓'));
                            const checkSpan = document.createElement('span');
                            checkSpan.className = 'text-green-400 font-bold';
                            checkSpan.textContent = '✓';
                            const afterCheck = log.substring(log.indexOf('✓') + 1);
                            content.className = 'text-gray-300';
                            content.textContent = beforeCheck;
                            content.appendChild(checkSpan);
                            content.appendChild(document.createTextNode(afterCheck));
                        } else if (log.includes('[INFO]')) {
                            content.className = 'text-blue-400';
                            content.textContent = log;
                        } else if (log.includes('[STEP')) {
                            content.className = 'text-yellow-300';
                            content.textContent = log;
                        } else if (log.includes('OK')) {
                            const beforeOk = log.substring(0, log.indexOf('OK'));
                            const okSpan = document.createElement('span');
                            okSpan.className = 'text-green-400 font-bold';
                            okSpan.textContent = 'OK';
                            content.className = 'text-gray-300';
                            content.textContent = beforeOk;
                            content.appendChild(okSpan);
                        } else {
                            content.className = 'text-gray-300';
                            content.textContent = log;
                        }
                        
                        logLine.appendChild(prompt);
                        logLine.appendChild(content);
                        logsContainer.appendChild(logLine);
                    });
                    
                    // Auto-scroll to bottom
                    logsContainer.scrollTop = logsContainer.scrollHeight;
                }
                
                // Update live screenshots display
                function updateLiveScreenshots() {
                    const container = document.getElementById('live-screenshots-container');
                    if (!container) return;
                    
                    // Get all test cases with screenshots
                    const testCasesWithScreenshots = testCases.filter(tc => {
                        const state = testCaseStates[tc.id];
                        return state && state.screenshot;
                    });
                    
                    if (testCasesWithScreenshots.length === 0) {
                        container.innerHTML = `
                            <div class="text-center text-gray-500 py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p>Waiting for screenshots...</p>
                                <p class="text-xs text-gray-400 mt-1">Screenshots will appear here as the test executes</p>
                            </div>
                        `;
                        return;
                    }
                    
                    // Clear container
                    container.innerHTML = '';
                    
                    // Show screenshots for each test case (or most recent if single)
                    if (testCasesWithScreenshots.length === 1) {
                        const tc = testCasesWithScreenshots[0];
                        const state = testCaseStates[tc.id];
                        const testCaseIndex = testCases.findIndex(t => t.id === tc.id);
                        
                        container.innerHTML = `
                            <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
                                <div class="p-4 border-b border-gray-200 bg-gray-50">
                                    <h4 class="text-sm font-semibold text-gray-900">Test Case #${testCaseIndex + 1}</h4>
                                    <p class="text-xs text-gray-500 mt-1">Step ${state.currentStep} of ${state.totalSteps}</p>
                                </div>
                                <div class="p-4 bg-gray-100">
                                    <div class="rounded-lg border border-gray-300 overflow-hidden bg-white flex items-center justify-center">
                                        <img src="data:image/png;base64,${state.screenshot}" alt="Live screenshot" class="max-w-full h-auto" />
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        // Multiple test cases - show all
                        testCasesWithScreenshots.forEach(tc => {
                            const state = testCaseStates[tc.id];
                            const testCaseIndex = testCases.findIndex(t => t.id === tc.id);
                            
                            const screenshotCard = document.createElement('div');
                            screenshotCard.className = 'bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden';
                            screenshotCard.innerHTML = `
                                <div class="p-4 border-b border-gray-200 bg-gray-50">
                                    <h4 class="text-sm font-semibold text-gray-900">Test Case #${testCaseIndex + 1}</h4>
                                    <p class="text-xs text-gray-500 mt-1">Step ${state.currentStep} of ${state.totalSteps}</p>
                                </div>
                                <div class="p-4 bg-gray-100">
                                    <div class="rounded-lg border border-gray-300 overflow-hidden bg-white flex items-center justify-center">
                                        <img src="data:image/png;base64,${state.screenshot}" alt="Live screenshot for Test Case #${testCaseIndex + 1}" class="max-w-full h-auto" />
                                    </div>
                                </div>
                            `;
                            container.appendChild(screenshotCard);
                        });
                    }
                    
                    // Auto-scroll to bottom to show latest screenshot
                    container.scrollTop = container.scrollHeight;
                }

                // Initialize test case states from server data
                testCases.forEach(testCase => {
                    if (!testCase || !testCase.id) return;
                    const testRun = testCase.testRun;
                    testCaseStates[testCase.id] = {
                        currentStep: testRun ? (testRun.current_step || 0) : 0,
                        totalSteps: testRun ? (testRun.total_steps || testCase.steps.length) : (testCase.steps || []).length,
                        status: testRun ? (testRun.status || 'pending') : 'pending',
                        result: testRun ? (testRun.result || null) : null,
                        logs: testRun ? (testRun.logs || []) : [],
                        screenshot: testRun ? (testRun.screenshot || null) : null,
                        executedActions: testRun ? (testRun.executed_actions || null) : null
                    };
                    
                    // Initialize activity time for AI thinking detection
                    if (testRun && testRun.status === 'running') {
                        lastActivityTime[testCase.id] = Date.now();
                    }
                    
                    // Initialize logs from server data
                    if (testRun && testRun.logs && Array.isArray(testRun.logs)) {
                        mergeLogs(testRun.logs);
                    }
                });

                // Initialize UI with current state
                if (!testCases || testCases.length === 0) {
                    mergeLogs(['[ERROR] No test cases found']);
                    if (statusBadge) {
                        statusBadge.className = 'px-4 py-2 rounded-lg text-sm font-bold uppercase tracking-wider bg-red-100 text-red-700 border border-red-200';
                        statusBadge.textContent = 'ERROR';
                    }
                    return;
                }

                // Update UI with initial state from server
                let initialOverallProgress = 0;
                let initialCompletedCases = 0;
                let initialOverallStatus = 'pending';
                let initialOverallResult = null;
                
                testCases.forEach(testCase => {
                    const state = testCaseStates[testCase.id];
                    if (state) {
                        updateTestCaseUI(testCase.id, state);
                        if (state.status === 'completed') {
                            initialCompletedCases++;
                            if (state.result === 'stopped') {
                                initialOverallResult = 'stopped';
                            } else if (state.result === 'fail') {
                                initialOverallResult = 'fail';
                            } else if (initialOverallResult !== 'fail' && initialOverallResult !== 'stopped') {
                                initialOverallResult = 'pass';
                            }
                        } else if (state.status === 'running') {
                            initialOverallStatus = 'running';
                        } else if (state.status === 'pending' && initialOverallStatus === 'pending') {
                            // If any test case is pending and we haven't seen running/completed, keep as pending
                            // This means execution hasn't started yet or is about to start
                            initialOverallStatus = 'pending';
                        }
                    }
                });
                
                // Calculate initial overall progress
                const totalSteps = testCases.reduce((sum, tc) => {
                    const state = testCaseStates[tc.id];
                    return sum + (state ? state.totalSteps : 0);
                }, 0);
                const completedSteps = testCases.reduce((sum, tc) => {
                    const state = testCaseStates[tc.id];
                    return sum + (state ? state.currentStep : 0);
                }, 0);
                initialOverallProgress = totalSteps > 0 ? Math.round((completedSteps / totalSteps) * 100) : 0;
                
                // Check if all are completed
                const allCompleted = testCases.every(tc => {
                    const state = testCaseStates[tc.id];
                    return state && state.status === 'completed';
                });
                if (allCompleted) {
                    initialOverallStatus = 'completed';
                    // Check if any were stopped
                    const anyStopped = testCases.some(tc => {
                        const state = testCaseStates[tc.id];
                        return state && state.result === 'stopped';
                    });
                    if (anyStopped) {
                        initialOverallResult = 'stopped';
                    }
                }
                
                // Update overall UI with initial state
                updateOverallProgress(initialOverallStatus, initialOverallResult, initialOverallProgress, initialCompletedCases);
                
                // Initialize live screenshots display if active tab is live-screenshots
                if (activeTab === 'live-screenshots') {
                    updateLiveScreenshots();
                }

                // Start execution after page is fully loaded and UI is initialized
                // Use setTimeout to ensure DOM is fully ready
                setTimeout(() => {
                    startExecution();
                }, 100);

                // Update test case UI
                function updateTestCaseUI(testCaseId, state) {
                    const testCaseCard = document.querySelector(`.test-case-card[data-test-case-id="${testCaseId}"]`);
                    if (!testCaseCard) return;

                    const statusBadgeEl = testCaseCard.querySelector('.test-case-status-badge');
                    const progressBarEl = testCaseCard.querySelector('.test-case-progress-bar');
                    const progressBarLoadingContainer = testCaseCard.querySelector('.test-case-progress-bar-loading-container');
                    const progressSpinner = testCaseCard.querySelector('.test-case-progress-spinner');
                    const aiThinkingIndicator = testCaseCard.querySelector('.ai-thinking-indicator');
                    
                    // Check if this is an AI-driven test case (no pre-generated steps)
                    const testCase = testCases.find(tc => tc.id === testCaseId);
                    const isAiDriven = testCase && (!testCase.steps || testCase.steps.length === 0);

                    // Update status badge
                    const statusColors = {
                        'pending': 'bg-gray-100 text-gray-700 border-gray-200',
                        'running': 'bg-blue-100 text-blue-700 border-blue-200',
                        'completed': state.result === 'stopped' ? 'bg-orange-100 text-orange-700 border-orange-200' : (state.result === 'pass' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-red-100 text-red-700 border-red-200'),
                    };
                    const statusText = {
                        'pending': 'PENDING',
                        'running': 'RUNNING',
                        'completed': state.result === 'stopped' ? 'STOPPED' : (state.result === 'pass' ? 'PASS' : 'FAIL'),
                    };
                    if (statusBadgeEl) {
                        statusBadgeEl.className = `px-3 py-1 rounded-lg text-xs font-bold uppercase tracking-wider border ${statusColors[state.status] || statusColors.pending}`;
                        statusBadgeEl.textContent = statusText[state.status] || 'PENDING';
                    }

                    // Update progress - show loading indicator when running, hide static bar
                    if (state.status === 'running') {
                        // Show animated loading indicator
                        if (progressBarLoadingContainer) {
                            progressBarLoadingContainer.style.display = 'block';
                        }
                        // Show spinner when running
                        if (progressSpinner) {
                            progressSpinner.classList.remove('hidden');
                        }
                        // Hide static progress bar
                        if (progressBarEl) {
                            progressBarEl.style.width = '0%';
                        }
                    } else {
                        // Hide loading indicator when not running
                        if (progressBarLoadingContainer) {
                            progressBarLoadingContainer.style.display = 'none';
                        }
                        // Show static progress bar for completed/pending states
                        const progress = state.totalSteps > 0 ? Math.round((state.currentStep / state.totalSteps) * 100) : 0;
                        if (progressBarEl) {
                            progressBarEl.style.width = progress + '%';
                        }
                    }

                    // Hide spinner when test case is completed (passed or failed)
                    if (progressSpinner) {
                        if (state.status === 'completed') {
                            progressSpinner.classList.add('hidden');
                        } else {
                            progressSpinner.classList.remove('hidden');
                        }
                    }

                    // Update step indicators
                    updateTestCaseSteps(testCaseCard, state.currentStep, state.status, state.result, state.executedActions);
                    
                    // Handle AI-driven execution display - always update to show placeholder if no actions yet
                    const stepsContainer = document.getElementById(`ai-driven-steps-${testCaseId}`);
                    if (stepsContainer) {
                        // This is an AI-driven test case, update steps display
                        updateAiDrivenSteps(testCaseId, state.executedActions || null);
                    }
                    
                    // Show AI thinking indicator when status is running and no recent activity
                    if (aiThinkingIndicator && isAiDriven) {
                        const now = Date.now();
                        const lastActivity = lastActivityTime[testCaseId] || now;
                        const timeSinceLastActivity = now - lastActivity;
                        
                        // Show indicator if running and no activity for 3+ seconds (AI is thinking)
                        if (state.status === 'running' && timeSinceLastActivity >= 3000) {
                            aiThinkingIndicator.classList.remove('hidden');
                        } else {
                            aiThinkingIndicator.classList.add('hidden');
                        }
                    } else if (aiThinkingIndicator) {
                        aiThinkingIndicator.classList.add('hidden');
                    }
                }
                
                // Update AI-driven steps display
                function updateAiDrivenSteps(testCaseId, executedActions) {
                    const stepsContainer = document.getElementById(`ai-driven-steps-${testCaseId}`);
                    
                    if (!stepsContainer) return;
                    
                    // Clear and rebuild steps
                    stepsContainer.innerHTML = '';
                    
                    // If no actions, show placeholder message
                    if (!executedActions || !Array.isArray(executedActions) || executedActions.length === 0) {
                        stepsContainer.innerHTML = '<div class="text-sm text-gray-500 italic">Waiting for AI to decide actions... Steps will appear here as they are executed.</div>';
                        return;
                    }
                    
                    executedActions.forEach((action, index) => {
                        const stepDiv = document.createElement('div');
                        stepDiv.className = 'step-item flex items-start gap-3 p-3 rounded-lg border transition-all';
                        
                        // Determine status styling
                        const isCompleted = action.success !== false;
                        const stepStatus = isCompleted ? 
                            (action.aiAction?.action === 'PASS' ? 'bg-green-50 border-green-200' : 
                             action.aiAction?.action === 'FAIL' ? 'bg-red-50 border-red-200' : 
                             'bg-blue-50 border-blue-200') : 
                            'bg-red-50 border-red-200';
                        stepDiv.className += ' ' + stepStatus;
                        
                        // Step icon
                        const iconDiv = document.createElement('div');
                        iconDiv.className = `flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold ${
                            isCompleted && action.aiAction?.action === 'PASS' ? 'bg-green-500 text-white' :
                            !isCompleted || action.aiAction?.action === 'FAIL' ? 'bg-red-500 text-white' :
                            'bg-blue-500 text-white'
                        }`;
                        iconDiv.textContent = index + 1;
                        
                        // Step content
                        const contentDiv = document.createElement('div');
                        contentDiv.className = 'flex-grow';
                        
                        const titleDiv = document.createElement('div');
                        titleDiv.className = 'font-semibold text-sm text-gray-900 mb-1';
                        const actionName = action.aiAction?.action || action.step?.action || 'Unknown';
                        titleDiv.textContent = action.aiAction?.description || actionName;
                        
                        const detailsDiv = document.createElement('div');
                        detailsDiv.className = 'text-xs text-gray-600 font-mono space-y-1';
                        
                        if (action.step?.selector) {
                            const selectorDiv = document.createElement('div');
                            selectorDiv.innerHTML = `Selector: <span class="text-indigo-600">${action.step.selector}</span>`;
                            detailsDiv.appendChild(selectorDiv);
                        }
                        
                        if (action.step?.value !== undefined && action.step?.value !== null) {
                            const valueDiv = document.createElement('div');
                            valueDiv.innerHTML = `Value: <span class="text-indigo-600">${action.step.value}</span>`;
                            detailsDiv.appendChild(valueDiv);
                        }
                        
                        contentDiv.appendChild(titleDiv);
                        contentDiv.appendChild(detailsDiv);
                        
                        stepDiv.appendChild(iconDiv);
                        stepDiv.appendChild(contentDiv);
                        
                        stepsContainer.appendChild(stepDiv);
                    });
                }

                // Update overall progress
                function updateOverallProgress(overallStatus, overallResult, overallProgressPercent, completedCases) {
                    // Update overall status badge
                    if (statusBadge) {
                        if (overallStatus === 'completed') {
                            if (overallResult === 'stopped') {
                                statusBadge.className = 'px-4 py-2 rounded-lg text-sm font-bold uppercase tracking-wider bg-orange-100 text-orange-700 border border-orange-200';
                                statusBadge.textContent = 'STOPPED';
                            } else {
                                statusBadge.className = `px-4 py-2 rounded-lg text-sm font-bold uppercase tracking-wider border ${overallResult === 'fail' ? 'bg-red-100 text-red-700 border-red-200' : 'bg-green-100 text-green-700 border-green-200'}`;
                                statusBadge.textContent = overallResult === 'fail' ? 'FAIL' : 'PASS';
                            }
                        } else if (overallStatus === 'running') {
                            statusBadge.className = 'px-4 py-2 rounded-lg text-sm font-bold uppercase tracking-wider bg-blue-100 text-blue-700 border border-blue-200';
                            statusBadge.textContent = 'RUNNING';
                        } else {
                            statusBadge.className = 'px-4 py-2 rounded-lg text-sm font-bold uppercase tracking-wider bg-gray-100 text-gray-700 border border-gray-200';
                            statusBadge.textContent = 'PENDING';
                        }
                    }

                    // Show/hide stop button based on status
                    // Show button when running (execution is active) or when polling is active
                    if (stopBtn) {
                        const shouldShow = overallStatus === 'running' || (pollingInterval !== null && !isCompleted);
                        if (shouldShow) {
                            stopBtn.classList.remove('hidden');
                        } else {
                            stopBtn.classList.add('hidden');
                        }
                    }

                    if (overallStatus === 'completed') {
                        isCompleted = true;
                        if (reRunBtn) {
                            reRunBtn.classList.remove('hidden');
                        }
                        // Stop polling when completed
                        if (pollingInterval) {
                            clearInterval(pollingInterval);
                            pollingInterval = null;
                        }
                    }
                }

                // Update step indicators for a test case
                function updateTestCaseSteps(testCaseCard, completedSteps, status, result, executedActions = null) {
                    if (!testCaseCard) return;
                    
                    const stepItems = testCaseCard.querySelectorAll('.step-item');
                    const currentStepNum = completedSteps + 1;

                    stepItems.forEach((item, index) => {
                        if (!item) return;
                        
                        const stepNum = index + 1;
                        const icon = item.querySelector('.step-icon');
                        const statusDiv = item.querySelector('.step-status');

                        if (!icon || !statusDiv) return;

                        if (stepNum <= completedSteps) {
                            // Completed step
                            item.classList.remove('border-gray-200', 'bg-gray-50', 'border-blue-200', 'bg-blue-50', 'border-red-200', 'bg-red-50');
                            item.classList.add('border-green-200', 'bg-green-50');
                            icon.classList.remove('bg-gray-100', 'text-gray-500', 'border-gray-200', 'bg-blue-100', 'text-blue-700', 'border-blue-300', 'bg-red-100', 'text-red-700', 'border-red-300', 'animate-pulse');
                            icon.classList.add('bg-green-100', 'text-green-700', 'border-green-300');
                            icon.innerHTML = '✓';
                            statusDiv.textContent = 'Completed';
                            statusDiv.className = 'mt-1 text-xs font-medium text-green-700';
                        } else if (stepNum === currentStepNum && status === 'running') {
                            // Current step being executed
                            item.classList.remove('border-gray-200', 'bg-gray-50', 'border-green-200', 'bg-green-50', 'border-red-200', 'bg-red-50');
                            item.classList.add('border-blue-200', 'bg-blue-50');
                            icon.classList.remove('bg-gray-100', 'text-gray-500', 'border-gray-200', 'bg-green-100', 'text-green-700', 'border-green-300', 'bg-red-100', 'text-red-700', 'border-red-300');
                            icon.classList.add('bg-blue-100', 'text-blue-700', 'border-blue-300', 'animate-pulse');
                            icon.textContent = stepNum;
                            statusDiv.textContent = 'Running...';
                            statusDiv.className = 'mt-1 text-xs font-medium text-blue-700';
                        } else if (stepNum === currentStepNum && status === 'completed' && result === 'fail') {
                            // Failed step
                            item.classList.remove('border-gray-200', 'bg-gray-50', 'border-green-200', 'bg-green-50', 'border-blue-200', 'bg-blue-50');
                            item.classList.add('border-red-200', 'bg-red-50');
                            icon.classList.remove('bg-gray-100', 'text-gray-500', 'border-gray-200', 'bg-green-100', 'text-green-700', 'border-green-300', 'bg-blue-100', 'text-blue-700', 'border-blue-300', 'animate-pulse');
                            icon.classList.add('bg-red-100', 'text-red-700', 'border-red-300');
                            icon.innerHTML = '✗';
                            statusDiv.textContent = 'Failed';
                            statusDiv.className = 'mt-1 text-xs font-medium text-red-700';
                        } else {
                            // Pending step
                            item.classList.remove('border-green-200', 'bg-green-50', 'border-blue-200', 'bg-blue-50', 'border-red-200', 'bg-red-50');
                            item.classList.add('border-gray-200', 'bg-gray-50');
                            icon.classList.remove('bg-green-100', 'text-green-700', 'border-green-300', 'bg-blue-100', 'text-blue-700', 'border-blue-300', 'bg-red-100', 'text-red-700', 'border-red-300', 'animate-pulse');
                            icon.classList.add('bg-gray-100', 'text-gray-500', 'border-gray-200');
                            icon.textContent = stepNum;
                            statusDiv.textContent = '';
                            statusDiv.className = 'mt-1 text-xs font-medium';
                        }
                    });
                }

                // Poll progress from API
                async function pollProgress() {
                    try {
                        const response = await fetch(progressUrl, {
                            method: 'GET',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                        });

                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }

                        const data = await response.json();
                        
                        if (!data) {
                            console.warn('Empty response from progress endpoint');
                            return;
                        }
                        
                        // Update overall progress
                        updateOverallProgress(
                            data.overall_status || 'pending',
                            data.overall_result || null,
                            data.overall_progress || 0,
                            data.completed_test_cases || 0
                        );

                        // Update each test case
                        if (data.test_runs && Array.isArray(data.test_runs)) {
                            let hasNewScreenshot = false;
                            
                            data.test_runs.forEach(testRun => {
                                if (!testRun || !testRun.test_case_id) return;
                                
                                const testCaseId = testRun.test_case_id;
                                const previousState = testCaseStates[testCaseId];
                                const previousScreenshot = previousState?.screenshot;
                                const previousActions = previousState?.executedActions;
                                const previousLogsLength = previousState?.logs?.length || 0;
                                const newScreenshot = testRun.screenshot || null;
                                
                                // Check if screenshot changed
                                if (newScreenshot && newScreenshot !== previousScreenshot) {
                                    hasNewScreenshot = true;
                                }
                                
                                // Always use the latest executed_actions from API response
                                // This ensures steps appear in real-time as they are executed
                                const newExecutedActions = testRun.executed_actions || null;
                                
                                // Track activity: update timestamp if there's new activity
                                const hasNewActivity = 
                                    (newScreenshot && newScreenshot !== previousScreenshot) ||
                                    (newExecutedActions && JSON.stringify(newExecutedActions) !== JSON.stringify(previousActions)) ||
                                    (testRun.logs && Array.isArray(testRun.logs) && testRun.logs.length > previousLogsLength);
                                
                                if (hasNewActivity) {
                                    lastActivityTime[testCaseId] = Date.now();
                                }
                                
                                testCaseStates[testCaseId] = {
                                    currentStep: testRun.current_step || 0,
                                    totalSteps: testRun.total_steps || 0,
                                    status: testRun.status || 'pending',
                                    result: testRun.result || null,
                                    logs: testRun.logs || [],
                                    screenshot: newScreenshot || testCaseStates[testCaseId]?.screenshot || null,
                                    executedActions: newExecutedActions
                                };
                                
                                // Always update UI to show latest steps, even if actions haven't changed
                                // This ensures steps appear in real-time as they are executed
                                updateTestCaseUI(testCaseId, testCaseStates[testCaseId]);
                                
                                // Merge logs from this test run
                                if (testRun.logs && Array.isArray(testRun.logs)) {
                                    mergeLogs(testRun.logs);
                                }
                            });
                            
                            // Update live screenshots if new screenshot arrived and tab is active
                            // Use debounce to update after 0.5s instead of immediately after every step
                            if (hasNewScreenshot && activeTab === 'live-screenshots') {
                                // Clear any existing timeout
                                if (screenshotUpdateTimeout) {
                                    clearTimeout(screenshotUpdateTimeout);
                                }
                                // Set new timeout to update after 0.5 seconds
                                screenshotUpdateTimeout = setTimeout(() => {
                                    updateLiveScreenshots();
                                    screenshotUpdateTimeout = null;
                                }, 500);
                            }
                        }

                        // Stop polling if completed
                        if (data.overall_status === 'completed') {
                            if (pollingInterval) {
                                clearInterval(pollingInterval);
                                pollingInterval = null;
                            }
                            // Clear screenshot update timeout and show final screenshots
                            if (screenshotUpdateTimeout) {
                                clearTimeout(screenshotUpdateTimeout);
                                screenshotUpdateTimeout = null;
                            }
                            // Show final screenshots immediately when execution completes
                            if (activeTab === 'live-screenshots') {
                                updateLiveScreenshots();
                            }
                        }
                    } catch (error) {
                        console.error('Error polling progress:', error);
                        const errorMessage = error && error.message ? error.message : 'Unknown error';
                        mergeLogs([`[ERROR] Failed to fetch progress: ${errorMessage}`]);
                    }
                }

                // Start execution if not already running
                async function startExecution() {
                    // Prevent duplicate execution starts
                    if (executionStarted) {
                        return;
                    }

                    // Check if test is already completed or running
                    const anyTestCaseRunning = testCases.some(tc => {
                        const state = testCaseStates[tc.id];
                        return state && (state.status === 'running' || state.status === 'completed');
                    });

                    // If any test case is already running or completed, just start polling
                    if (anyTestCaseRunning) {
                        executionStarted = true;
                        // Show stop button since execution is active
                        if (stopBtn) {
                            stopBtn.classList.remove('hidden');
                        }
                        pollProgress();
                        pollingInterval = setInterval(pollProgress, 2000);
                        return;
                    }

                    // Check if test is pending - only start if pending
                    const allPending = testCases.every(tc => {
                        const state = testCaseStates[tc.id];
                        return !state || state.status === 'pending';
                    });

                    if (!allPending && !anyTestCaseRunning) {
                        // Test is in unknown state, just start polling
                        executionStarted = true;
                        // Show stop button since execution is active
                        if (stopBtn) {
                            stopBtn.classList.remove('hidden');
                        }
                        pollProgress();
                        pollingInterval = setInterval(pollProgress, 2000);
                        return;
                    }

                    // Mark as started before making API call
                    executionStarted = true;

                    try {
                        // Show stop button as soon as execution starts
                        if (stopBtn) {
                            stopBtn.classList.remove('hidden');
                        }
                        
                        // Don't add initialization messages here - they come from the API server
                        // Start polling - this will trigger execution via the progress endpoint
                        pollProgress();
                        
                        // Poll every 2 seconds
                        pollingInterval = setInterval(pollProgress, 2000);
                    } catch (error) {
                        console.error('Error starting execution:', error);
                        mergeLogs([`[ERROR] Failed to start execution: ${error.message}`]);
                        if (statusBadge) {
                            statusBadge.className = 'px-4 py-2 rounded-lg text-sm font-bold uppercase tracking-wider bg-red-100 text-red-700 border border-red-200';
                            statusBadge.textContent = 'ERROR';
                        }
                        executionStarted = false; // Allow retry on error
                    }
                }

                // Clear logs button
                if (clearLogsBtn) {
                    clearLogsBtn.addEventListener('click', () => {
                        allLogs = [];
                        updateLogs([]);
                    });
                }

                // Stop button
                if (stopBtn) {
                    stopBtn.addEventListener('click', async () => {
                        // Disable button to prevent multiple clicks
                        stopBtn.disabled = true;
                        stopBtn.textContent = 'Stopping...';
                        
                        // Get CSRF token from meta tag
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        if (!csrfToken) {
                            alert('CSRF token not found. Please refresh the page.');
                            stopBtn.disabled = false;
                            stopBtn.textContent = 'Stop Test';
                            return;
                        }

                        try {
                            const response = await fetch(stopUrl, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest',
                                },
                            });

                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }

                            const data = await response.json();
                            
                            if (data.success) {
                                // Add log message
                                mergeLogs(['[INFO] Test execution stopped by user']);
                                
                                // Stop polling immediately
                                if (pollingInterval) {
                                    clearInterval(pollingInterval);
                                    pollingInterval = null;
                                }
                                
                                // Update UI immediately by polling once more to get final state
                                await pollProgress();
                                
                                // Hide stop button
                                stopBtn.classList.add('hidden');
                            } else {
                                throw new Error(data.error || 'Failed to stop test execution');
                            }
                        } catch (error) {
                            console.error('Error stopping test:', error);
                            mergeLogs([`[ERROR] Failed to stop test execution: ${error.message}`]);
                            alert('Failed to stop test execution. Please try again.');
                            stopBtn.disabled = false;
                            stopBtn.textContent = 'Stop Test';
                        }
                    });
                }

                // Re-run button
                if (reRunBtn) {
                    reRunBtn.addEventListener('click', () => {
                        // Get CSRF token from meta tag
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        if (!csrfToken) {
                            alert('CSRF token not found. Please refresh the page.');
                            return;
                        }

                        // Create a form dynamically and submit it to handle POST and redirect
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = runAsyncUrl.replace('?async=1', '');

                        // Add CSRF token
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken;
                        form.appendChild(csrfInput);

                        // Add async parameter
                        const asyncInput = document.createElement('input');
                        asyncInput.type = 'hidden';
                        asyncInput.name = 'async';
                        asyncInput.value = '1';
                        form.appendChild(asyncInput);

                        // Append form to body and submit
                        document.body.appendChild(form);
                        form.submit();
                    });
                }

                // Execution is now started in the initialization section above
                // after UI is fully set up, not here
            }
        })();
    </script>
    @endpush
</x-app-layout>
