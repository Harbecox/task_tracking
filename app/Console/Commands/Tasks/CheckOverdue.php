<?php

namespace App\Console\Commands\Tasks;

use App\Enums\NotificationTypeEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\UserPositionEnum;
use App\Jobs\SendTaskNotificationJob;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;

class CheckOverdue extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:check-overdue {--dry-run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $manager_id = User::query()->where('position',UserPositionEnum::MANAGER)->inRandomOrder()->first()->id;
        $tasks = Task::query()->where('status', TaskStatusEnum::IN_PROCESS)
            ->where('created_at', '<', Carbon::now()->subDays(7))
            ->get();
        foreach ($tasks as $task) {
            SendTaskNotificationJob::dispatch($task->id,NotificationTypeEnum::OVERDUE->value);
            if(!$this->option('dry-run')){
                $task->comments()->create([
                    'user_id' => $manager_id,
                    'comment' => 'Task is overdue! Created '.$task->created_at,
                ]);
            }
        }
        $this->info('Overdue tasks count: '.count($tasks));
    }

    protected function getOptions(): array
    {
        return [
            ['dry-run', null, InputOption::VALUE_OPTIONAL, 'Show what would be done without making changes'],
        ];
    }
}
