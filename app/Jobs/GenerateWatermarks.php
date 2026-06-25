<?php

namespace App\Jobs;

use App\Services\WatermarkService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateWatermarks implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected array $imagePaths)
    {
    }

    public function handle(WatermarkService $watermarkService): void
    {
        foreach ($this->imagePaths as $path) {
            $watermarkService->applyWatermark($path);
            $watermarkService->generatePreview($path);
        }
    }
}