<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\DamageController;
use App\Http\Controllers\DegreeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\AbdullahController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DamageStockController;
use App\Http\Controllers\StaffDueAddController;
use App\Http\Controllers\ShortProductController;
use App\Http\Controllers\CampaignProductController;
use App\Http\Controllers\DamageShortProductController;



Route::middleware('auth')->group(function () {

   // ---- Designation route ----
   Route::resource('designation', DegreeController::class);

   Route::get('saleEdit/{id}', [AbdullahController::class, 'saleEdit'])->name('saleEdit');

   // ---- Staff route ----
   Route::resource('staff', StaffController::class);
   Route::delete('staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');
   Route::get('staff/{id}/details', [StaffController::class, 'details']);
   Route::get('staff/{id}/ledger', [StaffController::class, 'ledger']);
   Route::get('printstaffledger/{id}', [StaffController::class, 'printstaffledger'])->name('staff.printledger');

   // ---- Salary route ----
   Route::resource('salary', SalaryController::class);
   Route::delete('salary/{id}', [SalaryController::class, 'destroy'])->name('salary.destroy');
   Route::get('getstaffsalary', [SalaryController::class, 'getstaffsalary']);

   // ---- Damage route ----
   Route::resource('damage', DamageController::class);
   Route::get('damage-stock', [DamageController::class, 'DamageStock'])->name('DamageStock');
   Route::resource('damage-return', DamageStockController::class);
   Route::get('getproductcompanywisefordareturn', [DamageStockController::class, 'getproductcompanywisefordareturn']);
   Route::get('getcompanywiseproductdmreturn', [DamageStockController::class, 'getcompanywiseproductdmreturn']);
   // ---- Area route ----
   Route::resource('area', AreaController::class);
   Route::post('changeAreastatus', [AreaController::class, 'changeAreastatus']);

   // =========== Report Controlelr =============
   Route::get('daily-sale-report', [ReportController::class, 'Dailysalereport']);
   Route::get('getdailysalereport', [ReportController::class, 'getdailysalereport']);
   Route::get('daily-sale_product-report', [ReportController::class, 'DailyProductSaleReport']);
   Route::get('getdailysaleproductreport', [ReportController::class, 'getdailysaleproductreport']);

   Route::get('opening-stock-report', [ReportController::class, 'opStockReport']);
   Route::get('getOpStockProduct', [ReportController::class, 'getOpStockProduct']);

   Route::get('claim-report', [ReportController::class, 'claimReport']);
   Route::get('getClaimReport', [ReportController::class, 'getClaimReport']);

   Route::get('staff-collection-report', [ReportController::class, 'staffCollectionReport']);
   Route::get('getStaffCollectionReport', [ReportController::class, 'getStaffCollectionReport']);

   Route::get('damage-report', [ReportController::class, 'damageReport']);
   Route::get('getDamageReport', [ReportController::class, 'getDamageReport']);

   Route::get('damage-return-report', [ReportController::class, 'damageReturnReport']);
   Route::get('getDamageReturnReport', [ReportController::class, 'getDamageReturnReport']);

   Route::get('damage-stock-report', [ReportController::class, 'damagestock'])->name('damage.stock');
   Route::get('getdamagestockreport', [ReportController::class, 'getdamagestockreport']);

   Route::get('purchaseproductreport', [ReportController::class, 'purchaseproductreport']);
   Route::get('getpurchaseproductreport', [ReportController::class, 'getpurchaseproductreport']);
   // ============================== Campaign Route =============================
   Route::resource('campaign', CampaignController::class);
   Route::get('campaignStatusCange', [CampaignController::class, 'campaignStatusCange'])->name('campaignStatusCange');
   Route::get('addChampaignProduct/{id}', [CampaignProductController::class, 'addChampaignProduct'])->name('addChampaignProduct');
   Route::post('getProductCategoryId', [CampaignProductController::class, 'getProductCategoryId'])->name('getProductCategoryId');
   Route::resource('campaign-product', CampaignProductController::class);

   // ==================== Staff Due Add ==================================
   Route::resource('staff-due', StaffDueAddController::class);
   Route::get('staffDueData', [StaffDueAddController::class, 'staffDueData'])->name('staffDueData');

   # SHORT/LOSE PRODUCT
   Route::resource('short-product', ShortProductController::class);
   Route::get('short_product_list', [ShortProductController::class, 'short_product_list'])->name('short_product_list');

   # DAMAGE SHORT PRODUCTS
   Route::resource('damage-short-product', DamageShortProductController::class);
   Route::get('damage_short_product_list', [DamageShortProductController::class, 'damage_short_product_list'])->name('damage_short_product_list');

      // ========== Campaign Discount Route ===========
   Route::get('campaign-discount-report', [ReportController::class, 'CamDisReport'])->name('cam_dis_report');
   Route::get('getcampaigndiscountreport', [ReportController::class, 'getcampaigndiscountreport']);


   # DISCOUNT SECTION
   Route::get('get_product_discount', [SaleController::class, 'get_product_discount']);

});

require __DIR__ . '/auth.php';
