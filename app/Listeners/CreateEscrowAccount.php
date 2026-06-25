<?php

namespace App\Listeners;

use App\Events\AgreementReached;
use App\Services\EscrowService;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateEscrowAccount implements ShouldQueue
{
    public function __construct(protected EscrowService $escrowService)
    {
    }

    public function handle(AgreementReached $event): void
    {
        $this->escrowService->createEscrow($event->booking);
    }
}