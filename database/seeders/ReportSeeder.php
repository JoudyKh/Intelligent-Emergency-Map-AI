<?php

namespace Database\Seeders;

use App\Enums\ReportStatusEnum;
use App\Models\Report;
use App\Models\ReportStatus;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all existing reports and add initial status if they don't have one
        $reports = Report::whereDoesntHave('statuses')->get();
        
        foreach ($reports as $report) {
            ReportStatus::create([
                'report_id' => $report->id,
                'status' => ReportStatusEnum::SUBMITTED,
                'created_by' => $report->initiator_id,
                'notes' => 'Report submitted',
            ]);
        }
    }
}
