<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportProductMaster extends Command
{
    protected $signature = 'products:import-master';
    protected $description = 'Import Laudable Product Master products using item_code as the matching key';

    public function handle(): int
    {
        $file = database_path('seeders/product_master_import.csv');

        if (! file_exists($file)) {
            $this->error("Import file not found: {$file}");
            return self::FAILURE;
        }

        $handle = fopen($file, 'r');

        if ($handle === false) {
            $this->error('Could not open the Product Master CSV file.');
            return self::FAILURE;
        }

        $headers = fgetcsv($handle);

        if (! is_array($headers)) {
            fclose($handle);
            $this->error('The CSV file is empty or invalid.');
            return self::FAILURE;
        }

        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);
        $processed = 0;
        $skipped = 0;

        try {
            DB::transaction(function () use ($handle, $headers, &$processed, &$skipped) {
                while (($values = fgetcsv($handle)) !== false) {
                    if (count($values) !== count($headers)) {
                        $skipped++;
                        continue;
                    }

                    $row = array_combine($headers, $values);
                    $code = trim((string) ($row['item_code'] ?? ''));

                    if ($code === '') {
                        $skipped++;
                        continue;
                    }

                    Item::updateOrCreate(
                        ['item_code' => $code],
                        [
                            'category' => trim((string) ($row['category'] ?? '')),
                            'description' => trim((string) ($row['description'] ?? '')),
                            'unit' => trim((string) ($row['unit'] ?? 'PCS')) ?: 'PCS',
                            'active' => (bool) ((int) ($row['active'] ?? 1)),
                        ]
                    );

                    $processed++;
                }
            });
        } catch (\Throwable $e) {
            fclose($handle);
            $this->error('Import failed. No partial import was committed.');
            $this->line($e->getMessage());
            return self::FAILURE;
        }

        fclose($handle);

        $this->info("Product Master import completed. {$processed} products processed; {$skipped} rows skipped.");
        $this->comment('Existing products were matched by item_code and updated; missing products were added.');
        return self::SUCCESS;
    }
}
