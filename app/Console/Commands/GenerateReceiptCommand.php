<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domains\Receipt\Actions\GenerateReceiptAction;
use Illuminate\Console\Command;
use JsonException;

class GenerateReceiptCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'receipt:generate {foodType} {--image}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a structured receipt payload using AI';

    public function __construct(
        private readonly GenerateReceiptAction $generateReceiptAction
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $foodType = (string) $this->argument('foodType');
        $withImage = (bool) $this->option('image');

        $generated = $this->generateReceiptAction->execute($foodType, $withImage);

        try {
            $this->line(json_encode($generated->toArray(), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        } catch (JsonException) {
            $this->error('Unable to encode generated payload as JSON.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
