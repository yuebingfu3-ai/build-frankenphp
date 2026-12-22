<?php

namespace App\Jobs\Timer;

use App\Tasks\AutoArchivedTask;
use Hhxsv5\LaravelS\Swoole\Task\Task;
use Hhxsv5\LaravelS\Swoole\Timer\CronJob;

class SystemCronJob extends CronJob
{
protected $i = 0;

public function interval()
{
return 60000;  
}

public function isImmediate()
{
return true;  
}

public function run()
{
$this->i++;
$autoArchivedTask = new AutoArchivedTask();
Task::deliver($autoArchivedTask);
}
}
