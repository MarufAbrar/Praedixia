<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ClimateData;
use App\Models\Alert;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class RiskEngineService
{
    /**
     * Main method to evaluate risk for new reports
     * Can accept a single new report or evaluate all recent reports
     */
    public function evaluateReports($newReport = null)
    {
        // Get reports from last 48 hours
        // If a new report is provided, include it in analysis
        $query = Report::where('created_at', '>=', now()->subHours(48));

        if ($newReport) {
            // Make sure the new report is included even if older than 48 hours
            $query->orWhere('id', $newReport->id);
        }

        $reports = $query->orderBy('created_at', 'desc')->get();

        if ($reports->isEmpty()) {
            Log::info('No reports found for risk analysis');
            return null;
        }

        // Group reports by location
        $reportsByLocation = $reports->groupBy('location');

        foreach ($reportsByLocation as $location => $locationReports) {
            $this->analyzeLocation($location, $locationReports);
        }

        return true;
    }

    /**
     * Analyze a specific location for disease risk
     */
    private function analyzeLocation($location, $reports)
    {
        // Get latest climate data for this location
        $climateData = ClimateData::where('region', $location)
            ->orderBy('recorded_at', 'desc')
            ->first();

        if (!$climateData) {
            Log::warning("No climate data found for location: {$location}");
            return;
        }

        Log::info("Analyzing location: {$location} with " . $reports->count() . " reports");

        // Check for Cholera risk
        $choleraRisk = $this->checkCholeraRisk($reports, $climateData);
        if ($choleraRisk['risk'] !== 'none') {
            $this->createOrUpdateAlert($location, 'Cholera', $choleraRisk, $reports, $climateData);
        }

        // Check for Malaria risk
        $malariaRisk = $this->checkMalariaRisk($reports, $climateData);
        if ($malariaRisk['risk'] !== 'none') {
            $this->createOrUpdateAlert($location, 'Malaria', $malariaRisk, $reports, $climateData);
        }

        // Check for Dengue risk
        $dengueRisk = $this->checkDengueRisk($reports, $climateData);
        if ($dengueRisk['risk'] !== 'none') {
            $this->createOrUpdateAlert($location, 'Dengue', $dengueRisk, $reports, $climateData);
        }
    }

    /**
     * Cholera Risk Detection Rules
     * Diarrhea cases + flooding/heavy rainfall + contaminated water sources
     */
    private function checkCholeraRisk($reports, $climateData)
    {
        $diarrheaReports = $reports->filter(function($report) {
            return stripos($report->symptom, 'diarrhea') !== false;
        });

        $totalDiarrheaCases = $diarrheaReports->sum('cases');

        // Check for water-related keywords in notes
        $hasWaterIssues = $reports->contains(function($report) {
            $notes = strtolower($report->notes ?? '');
            return strpos($notes, 'water') !== false
                || strpos($notes, 'flood') !== false
                || strpos($notes, 'contaminated') !== false;
        });

        // Risk calculation logic
        if ($totalDiarrheaCases >= 5 && $climateData->flooding && $climateData->rainfall > 50) {
            return [
                'risk' => 'high',
                'reasoning' => "{$totalDiarrheaCases} diarrhea cases reported with active flooding and heavy rainfall ({$climateData->rainfall}mm). High risk of waterborne disease outbreak."
            ];
        }

        if ($totalDiarrheaCases >= 3 && ($climateData->flooding || $climateData->rainfall > 30)) {
            return [
                'risk' => 'medium',
                'reasoning' => "{$totalDiarrheaCases} diarrhea cases reported with concerning environmental conditions. Monitor water sources closely."
            ];
        }

        if ($totalDiarrheaCases >= 2 && $hasWaterIssues) {
            return [
                'risk' => 'low',
                'reasoning' => "Potential water quality issues detected. Continue monitoring diarrhea cases."
            ];
        }

        return ['risk' => 'none', 'reasoning' => null];
    }

    /**
     * Malaria Risk Detection Rules
     * Fever cases + warm temperature + standing water/burial sites
     */
    private function checkMalariaRisk($reports, $climateData)
    {
        $feverReports = $reports->filter(function($report) {
            return stripos($report->symptom, 'fever') !== false;
        });

        $totalFeverCases = $feverReports->sum('cases');

        // Check for mosquito-related keywords
        $hasMosquitoRisk = $reports->contains(function($report) {
            $notes = strtolower($report->notes ?? '');
            return strpos($notes, 'mosquito') !== false
                || strpos($notes, 'standing water') !== false
                || strpos($notes, 'stagnant') !== false;
        });

        // Risk calculation logic
        if ($totalFeverCases >= 5 && $climateData->temperature > 30 && $hasMosquitoRisk) {
            return [
                'risk' => 'high',
                'reasoning' => "{$totalFeverCases} fever cases with ideal mosquito breeding conditions (temp {$climateData->temperature}°C). High malaria outbreak risk."
            ];
        }

        if ($totalFeverCases >= 3 && $climateData->temperature > 28) {
            return [
                'risk' => 'medium',
                'reasoning' => "{$totalFeverCases} fever cases in warm conditions. Increase mosquito control measures."
            ];
        }

        if ($totalFeverCases >= 2 && $hasMosquitoRisk) {
            return [
                'risk' => 'low',
                'reasoning' => "Mosquito breeding indicators present. Monitor fever cases closely."
            ];
        }

        return ['risk' => 'none', 'reasoning' => null];
    }

    /**
     * Dengue Risk Detection Rules
     * Rash + fever + heavy rainfall + standing water
     */
    private function checkDengueRisk($reports, $climateData)
    {
        $rashReports = $reports->filter(function($report) {
            return stripos($report->symptom, 'rash') !== false;
        });

        $feverReports = $reports->filter(function($report) {
            return stripos($report->symptom, 'fever') !== false;
        });

        $totalRashCases = $rashReports->sum('cases');
        $totalFeverCases = $feverReports->sum('cases');

        // Check for dengue-related keywords
        $hasDengueRisk = $reports->contains(function($report) {
            $notes = strtolower($report->notes ?? '');
            return strpos($notes, 'standing water') !== false
                || strpos($notes, 'stagnant') !== false
                || strpos($notes, 'container') !== false;
        });

        // Risk calculation logic
        if ($totalRashCases >= 3 && $totalFeverCases >= 3 && $climateData->rainfall > 40 && $hasDengueRisk) {
            return [
                'risk' => 'high',
                'reasoning' => "{$totalRashCases} rash and {$totalFeverCases} fever cases after heavy rainfall ({$climateData->rainfall}mm). High dengue outbreak risk."
            ];
        }

        if (($totalRashCases >= 2 || $totalFeverCases >= 3) && $climateData->rainfall > 30) {
            return [
                'risk' => 'medium',
                'reasoning' => "Symptom cluster detected with favorable conditions for mosquito breeding. Monitor for dengue."
            ];
        }

        if (($totalRashCases >= 1 || $totalFeverCases >= 2) && $hasDengueRisk) {
            return [
                'risk' => 'low',
                'reasoning' => "Potential dengue indicators present. Increase surveillance."
            ];
        }

        return ['risk' => 'none', 'reasoning' => null];
    }

    /**
     * Create or update alert for a location and disease
     */
    private function createOrUpdateAlert($location, $disease, $riskData, $reports, $climateData)
    {
        $triggeringReportIds = $reports->pluck('id')->toArray();

        // Check if pending alert already exists for this location and disease
        $existingAlert = Alert::where('location', $location)
            ->where('disease', $disease)
            ->where('status', 'pending')
            ->first();

        if ($existingAlert) {
            // Update existing alert if risk level changed
            if ($existingAlert->risk_level !== $riskData['risk']) {
                $existingAlert->update([
                    'risk_level' => $riskData['risk'],
                    'triggering_reports' => $triggeringReportIds,
                    'ai_reasoning' => $riskData['reasoning'],
                ]);
                Log::info("Alert updated for {$location} - {$disease} risk: {$riskData['risk']}");
            }
        } else {
            // Create new alert
            Alert::create([
                'location' => $location,
                'disease' => $disease,
                'risk_level' => $riskData['risk'],
                'status' => 'pending',
                'triggering_reports' => $triggeringReportIds,
                'ai_reasoning' => $riskData['reasoning'],
            ]);
            Log::info("New alert created for {$location} - {$disease} risk: {$riskData['risk']}");
        }
    }

    /**
     * Run risk evaluation manually or via cron job
     */
    public function runFullAnalysis()
    {
        DB::beginTransaction();
        try {
            $result = $this->evaluateReports();
            DB::commit();
            return $result;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Risk engine failed: " . $e->getMessage());
            throw $e;
        }
    }
}
