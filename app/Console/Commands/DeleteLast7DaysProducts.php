<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DeleteLast7DaysProducts extends Command
{
    protected $signature = 'products:delete-last-7-days {--force : Skip confirmation}';
    protected $description = 'Delete all products created in the last 7 days';

    public function handle()
    {
        $this->info('Delete Products Created in Last 7 Days');
        $this->info('=======================================');

        $sevenDaysAgo = Carbon::now()->subDays(7);
        $this->info("Deleting products created from: {$sevenDaysAgo->toDateTimeString()} to now");

        // Find all products created in last 7 days
        $this->info('1. Finding products created in last 7 days...');
        $recentProducts = DB::table('product')
            ->where('created_at', '>=', $sevenDaysAgo)
            ->select('id', 'product_name', 'product_type', 'created_at')
            ->get();

        if ($recentProducts->count() == 0) {
            $this->info('   ✓ No products found created in the last 7 days.');
            return;
        }

        $this->info("   Found {$recentProducts->count()} products created in last 7 days:");
        foreach ($recentProducts as $product) {
            $type = $product->product_type == 2 ? 'Variant' : 'Simple';
            $this->line("   - ID: {$product->id}, Name: {$product->product_name}, Type: {$type}, Created: {$product->created_at}");
        }

        $productIds = $recentProducts->pluck('id')->toArray();
        $this->info("   Product IDs to delete: " . implode(', ', $productIds));

        // Find related data
        $this->info('2. Finding related data...');

        // Find inventory records
        $inventoryRecords = DB::table('product_selected_attribute_list')
            ->whereIn('product_id', $productIds)
            ->count();

        $this->info("   - Found {$inventoryRecords} inventory records");

        // Find selected attributes
        $selectedAttributes = DB::table('product_selected_attributes')
            ->whereIn('product_id', $productIds)
            ->count();

        $this->info("   - Found {$selectedAttributes} selected attribute records");

        // Find product variations
        $productVariations = DB::table('product_variations')
            ->whereIn('product_id', $productIds)
            ->count();

        $this->info("   - Found {$productVariations} product variation records");

        // Find product categories
        $productCategories = DB::table('product_category')
            ->whereIn('product_id', $productIds)
            ->count();

        $this->info("   - Found {$productCategories} product category records");

        // Confirmation
        $this->warn('3. CONFIRMATION REQUIRED');
        $this->warn('This will delete:');
        $this->warn("- " . count($productIds) . " products");
        $this->warn("- {$inventoryRecords} inventory records");
        $this->warn("- {$selectedAttributes} selected attribute records");
        $this->warn("- {$productVariations} product variation records");
        $this->warn("- {$productCategories} product category records");

        if (!$this->option('force')) {
            if (!$this->confirm('Do you want to proceed with deletion?')) {
                $this->info('Operation cancelled. No products were deleted.');
                return;
            }
        }

        $this->info('4. Starting deletion process...');

        DB::beginTransaction();

        try {
            // Delete product variations first
            if ($productVariations > 0) {
                $deleted = DB::table('product_variations')
                    ->whereIn('product_id', $productIds)
                    ->delete();
                $this->info("   ✓ Deleted {$deleted} product variation records");
            }

            // Delete selected attributes
            if ($selectedAttributes > 0) {
                $deleted = DB::table('product_selected_attributes')
                    ->whereIn('product_id', $productIds)
                    ->delete();
                $this->info("   ✓ Deleted {$deleted} selected attribute records");
            }

            // Delete inventory records
            if ($inventoryRecords > 0) {
                $deleted = DB::table('product_selected_attribute_list')
                    ->whereIn('product_id', $productIds)
                    ->delete();
                $this->info("   ✓ Deleted {$deleted} inventory records");
            }

            // Delete product categories
            if ($productCategories > 0) {
                $deleted = DB::table('product_category')
                    ->whereIn('product_id', $productIds)
                    ->delete();
                $this->info("   ✓ Deleted {$deleted} product category records");
            }

            // Finally delete the products themselves
            $deletedProducts = DB::table('product')
                ->whereIn('id', $productIds)
                ->delete();
            $this->info("   ✓ Deleted {$deletedProducts} product records");

            DB::commit();

            $this->info('✅ SUCCESS!');
            $this->info('All products created in last 7 days and their related data have been deleted.');
            $this->info("Total products deleted: {$deletedProducts}");

        } catch (\Exception $e) {
            DB::rollback();
            $this->error('❌ ERROR during deletion: ' . $e->getMessage());
            $this->error('Transaction rolled back. No data was deleted.');
        }
    }
}
