<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReportSeeder extends Seeder
{
    public function run()
    {
        // Get all CHW users
        $chws = User::where('role', 'chw')->get();

        if ($chws->isEmpty()) {
            $this->command->error('No CHW users found. Please run DemoUsersSeeder first.');
            return;
        }

        $locations = ['Amhara', 'Oromia', 'SNNPR', 'Tigray'];

        $symptomCombinations = [
            ['diarrhea', 'fever'],
            ['diarrhea', 'vomiting'],
            ['fever', 'cough'],
            ['diarrhea', 'fever', 'vomiting'],
            ['rash', 'fever'],
            ['cough', 'fever'],
            ['diarrhea'],
            ['fever'],
            ['vomiting'],
            ['diarrhea', 'fever', 'rash'],
        ];

        $notes = [
            'Heavy flooding in low-lying areas after recent rains',
            'Stagnant water observed near residential areas',
            'Multiple households reporting similar symptoms',
            'Children under 5 most affected',
            'Contaminated water sources suspected',
            'Mosquito breeding sites found near the village',
            'Recent heavy rainfall caused waterlogging',
            'Open defecation observed near water sources',
            'Poor sanitation conditions reported',
            'Immediate intervention needed',
        ];

        $this->command->info('🌾 Starting Report Seeder...');

        $reportCount = rand(30, 50);

        for ($i = 1; $i <= $reportCount; $i++) {
            $chw = $chws->random();
            $location = $locations[array_rand($locations)];
            $symptoms = $symptomCombinations[array_rand($symptomCombinations)];
            $symptomsString = implode(', ', $symptoms);
            $cases = rand(1, 50);
            $note = $notes[array_rand($notes)];
            $date = now()->subDays(rand(0, 30))->subHours(rand(0, 23));

            // Create a simple colored placeholder image
            $imagePath = $this->createPlaceholderImage($i, $location);

            Report::create([
                'location' => $location,
                'symptom' => $symptomsString,
                'cases' => $cases,
                'notes' => $note . " (Report #{$i})",
                'chw_name' => $chw->name,
                'image_path' => $imagePath,
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            if ($i % 10 == 0) {
                $this->command->info("📝 Created {$i} reports...");
            }
        }

        $this->command->info("✅ Successfully created {$reportCount} reports with placeholder images!");
    }

    /**
     * Create a simple placeholder image with text
     */
    private function createPlaceholderImage($reportId, $location)
    {
        try {
            // Create image with GD library
            $width = 800;
            $height = 600;

            $image = imagecreatetruecolor($width, $height);

            // Background color based on location
            $colors = [
                'Amhara' => [255, 200, 200], // Light red
                'Oromia' => [200, 255, 200], // Light green
                'SNNPR' => [200, 200, 255], // Light blue
                'Tigray' => [255, 255, 200], // Light yellow
            ];

            $bgColor = $colors[$location] ?? [200, 200, 200];
            $backgroundColor = imagecolorallocate($image, $bgColor[0], $bgColor[1], $bgColor[2]);
            imagefill($image, 0, 0, $backgroundColor);

            // Text color (dark gray)
            $textColor = imagecolorallocate($image, 50, 50, 50);

            // Add text
            $text = "Report #{$reportId}\n{$location} Region";
            imagestring($image, 5, 50, 250, $text, $textColor);

            // Save image
            $filename = 'report_' . $reportId . '_' . Str::random(8) . '.png';
            $path = 'report-images/' . $filename;

            // Create directory if not exists
            if (!Storage::disk('public')->exists('report-images')) {
                Storage::disk('public')->makeDirectory('report-images');
            }

            // Save to temp file then store
            $tempPath = tempnam(sys_get_temp_dir(), 'report_');
            imagepng($image, $tempPath);

            Storage::disk('public')->put($path, file_get_contents($tempPath));

            // Cleanup
            unlink($tempPath);
            imagedestroy($image);

            return $path;

        } catch (\Exception $e) {
            $this->command->warn("Failed to create placeholder image: " . $e->getMessage());
            return null;
        }
    }
}
