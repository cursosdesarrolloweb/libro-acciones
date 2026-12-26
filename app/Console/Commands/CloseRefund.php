<?php

namespace App\Console\Commands;

use App\Actions\Orders\CloseRefundAction;
use App\Enums\RefundStatus;
use App\Models\Refund;
use Illuminate\Console\Command;

class CloseRefund extends Command
{
    protected $signature = 'refunds:close {order} {--failed}';

    protected $description = 'Cierra una devolución que está en proceso';

    public function handle(CloseRefundAction $closeRefund): int
    {
        $refund = Refund::where('order_id', $this->argument('order'))
            ->firstOrFail();

        $closeRefund($refund, $this->option('failed')
            ? RefundStatus::Failed
            : RefundStatus::Completed);

        $this->info("Devolución: {$refund->status->label()}");

        return self::SUCCESS;
    }
}
