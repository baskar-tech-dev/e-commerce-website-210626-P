<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Services\SkuGeneratorService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class StandardizeSkusCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'sku:standardize
                            {--apply : Apply the standardized SKUs to product_variants in a transaction}
                            {--dry-run : Preview changes and export CSV without modifying the database}';

    /**
     * The console command description.
     */
    protected $description = 'Preview or apply standardized Brand-Category-Style-Color-Size SKUs to existing product variants';

    public function handle(SkuGeneratorService $skuService): int
    {
        $apply = (bool) $this->option('apply');
        $rows = $skuService->auditExistingSkus();

        if (empty($rows)) {
            $this->info('No product variants found.');
            return self::SUCCESS;
        }

        $toChange = array_values(array_filter($rows, fn ($r) => !$r['matches_standard']));
        $alreadyStandard = count($rows) - count($toChange);

        $this->info(sprintf(
            'Found %d variants (%d already standardized, %d to update).',
            count($rows),
            $alreadyStandard,
            count($toChange)
        ));

        // Write CSV mapping
        $filename = $apply
            ? 'sku_mapping_applied_' . now()->format('Ymd_His') . '.csv'
            : 'sku_mapping_preview.csv';

        $csvHandle = fopen('php://temp', 'r+');
        fputcsv($csvHandle, [
            'variant_id',
            'product_id',
            'product_name',
            'category_name',
            'color',
            'size',
            'old_sku',
            'new_sku',
            'status',
        ]);

        foreach ($rows as $row) {
            fputcsv($csvHandle, [
                $row['variant_id'],
                $row['product_id'],
                $row['product_name'],
                $row['category_name'],
                $row['color'],
                $row['size'],
                $row['current_sku'],
                $row['recommended_sku'],
                $row['matches_standard'] ? 'unchanged' : ($apply ? 'updated' : 'pending'),
            ]);
        }

        rewind($csvHandle);
        $csvContent = stream_get_contents($csvHandle);
        fclose($csvHandle);

        Storage::disk('local')->put($filename, $csvContent);
        $this->line('Mapping CSV saved to: storage/app/' . $filename);

        if (!$apply) {
            $this->table(
                ['Variant ID', 'Product ID', 'Current SKU', 'Recommended SKU'],
                array_map(
                    fn ($r) => [$r['variant_id'], $r['product_id'], $r['current_sku'], $r['recommended_sku']],
                    array_slice($toChange, 0, 15)
                )
            );
            $this->comment('Dry-run complete. No database records were modified. Run with --apply to commit.');
            return self::SUCCESS;
        }

        if (empty($toChange)) {
            $this->info('All variants already match the standardized SKU format.');
            return self::SUCCESS;
        }

        $result = $skuService->standardizeExistingSkus();

        $this->info(sprintf('Successfully standardized %d variant SKUs in a single transaction.', $result['updated']));
        return self::SUCCESS;
    }
}
