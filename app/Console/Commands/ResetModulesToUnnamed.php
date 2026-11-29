<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\CourseSession;
use App\Models\Module;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetModulesToUnnamed extends Command
{
    protected $signature = 'modules:reset-to-unnamed
        {--force : Reassign all CourseSessions to the Unnamed module and delete old cluttered modules}';

    protected $description = 'Consolidate all CourseSessions under a single Unnamed module and remove cluttered legacy modules without deleting any sessions or units.';

    public function handle(): int
    {
        $force = (bool) $this->option('force');
        $oldModulesCount = Module::where('slug', '!=', 'unnamed')->count();
        $sessionsCount = CourseSession::count();

        $this->info(($force ? '[EXECUTION]' : '[DRY RUN]') . ' Module cleanup summary:');
        $this->line("  - CourseSessions to keep & assign to 'Unnamed': {$sessionsCount}");
        $this->line("  - Legacy modules (slug != 'unnamed') to remove: {$oldModulesCount}");

        if (!$force) {
            $this->warn('Dry run complete. No database changes were made. Re-run with --force to apply.');
            return self::SUCCESS;
        }

        DB::transaction(function () {
            $unnamed = Module::firstOrCreate(
                ['slug' => 'unnamed'],
                [
                    'name' => 'Unnamed',
                    'course_id' => Course::query()->value('id') ?? 1,
                    'sort_order' => 9999,
                    'is_active' => true,
                ]
            );

            CourseSession::query()->update(['module_id' => $unnamed->id]);
            Module::where('id', '!=', $unnamed->id)->delete();
        });

        $this->info("Done! All {$sessionsCount} CourseSessions are now grouped under 'Unnamed', and {$oldModulesCount} old modules were removed.");

        return self::SUCCESS;
    }
}
