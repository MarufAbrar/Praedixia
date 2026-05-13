<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RiskEngineService;

class DetectRisks extends Command
{
    protected $signature = 'risks:detect';
    protected $description = 'Run AI risk detection engine to generate disease outbreak alerts';

    public function handle(RiskEngineService $riskEngine)
    {
        $this->info('🤖 Starting AI Risk Detection Engine...');

        $startTime = microtime(true);

        try {
            $riskEngine->runFullAnalysis();
            $endTime = microtime(true);
            $executionTime = round($endTime - $startTime, 2);

            $this->info('✅ Risk detection completed successfully!');
            $this->info("⏱️ Execution time: {$executionTime} seconds");

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Risk detection failed: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
