<?php

namespace App\Console\Commands;

use App\Enums\ReportStatusEnum;
use App\Models\Report;
use App\Models\ReportStatus;
use Illuminate\Console\Command;

class AddInitialReportStatusesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reports:add-initial-statuses';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add initial submitted status to reports that don\'t have any status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $reports = Report::whereDoesntHave('statuses')->get();
        
        if ($reports->isEmpty()) {
            $this->info('All reports already have statuses.');
            return;
        }

        $this->info("Found {$reports->count()} reports without statuses. Adding initial statuses...");

        $bar = $this->output->createProgressBar($reports->count());
        $bar->start();

        foreach ($reports as $report) {
            ReportStatus::create([
                'report_id' => $report->id,
                'status' => ReportStatusEnum::SUBMITTED,
                'created_by' => $report->initiator_id,
                'notes' => 'Report submitted',
            ]);
            
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Successfully added initial statuses to all reports.');
    }
}
