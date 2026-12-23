<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\AtwaterFactorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\InvoicesController;
use App\Http\Controllers\EquipmentDispatchController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\CafeController;
use App\Http\Controllers\ClothController;
use App\Http\Controllers\DealershipController;
use App\Http\Controllers\DinnerController;
use App\Http\Controllers\DishCategoryController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\DishRecipeController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\GuardController;
use App\Http\Controllers\HeadcountController;
use App\Http\Controllers\HeadquarterController;
use App\Http\Controllers\IngredientCategoryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LaboralController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\InputController;
use App\Http\Controllers\NutritionalFactorController;
use App\Http\Controllers\LogisticController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\MercantilController;
use App\Http\Controllers\MineController;
use App\Http\Controllers\OrgArchiveController;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\GeneralReportController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\MenuCycleController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportSalesController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ServiceDesk\AuditController as ServiceDeskAuditController;
use App\Http\Controllers\ServiceDesk\ConfigController as ServiceDeskConfigController;
use App\Http\Controllers\ServiceDesk\IndicatorController as ServiceDeskIndicatorController;
use App\Http\Controllers\ServiceDesk\KedbController as ServiceDeskKedbController;
use App\Http\Controllers\ServiceDesk\PortalController as ServiceDeskPortalController;
use App\Http\Controllers\ServiceDesk\SurveyController as ServiceDeskSurveyController;
use App\Http\Controllers\ServiceDesk\TicketController as ServiceDeskTicketController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SubdealershipController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// ============================================================================
// RUTAS PÚBLICAS
// ============================================================================
Route::get('/', function () {
    return Inertia::render('auth/Login');
})->name('home');


// ============================================================================
// RUTAS AUTENTICADAS
// ============================================================================
Route::middleware(['auth', 'verified', 'check.permission'])->group(function () {

    // Dashboard
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manual de usuario del área de Nutrición. El segmento `manual` no tiene fila en
    // `permissions`, así que queda abierto a todo usuario autenticado (es solo documentación).
    Route::get('manual/nutricion', fn () => Inertia::render('manual/Nutricion'))->name('manual.nutricion');

    // ========================================================================
    // GESTIÓN DE USUARIOS Y PERMISOS
    // ========================================================================


    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UsersController::class, 'index'])->name('index');
        Route::post('/', [UsersController::class, 'store'])->name('store');
        Route::put('{id}', [UsersController::class, 'update'])->name('update');
        Route::delete('{id}', [UsersController::class, 'destroy'])->name('destroy');
        // ban / blacklist / assigned vivian aqui apuntando a metodos que UsersController
        // no tiene (estan en HeadcountController), asi que cualquier llamada daba 500.
        // Las versiones funcionales son headcount.ban / .blacklist / .assigned.
    });


    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::post('/', [RoleController::class, 'store'])->name('store');
        Route::post('permissions', [PermissionController::class, 'rolePermissions'])->name('permissions');
        Route::post('user', [PermissionController::class, 'roleUser'])->name('user');
    });

    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::post('/', [PermissionController::class, 'store'])->name('store');
        Route::put('{id}', [PermissionController::class, 'update'])->name('update');
        Route::delete('{id}', [PermissionController::class, 'destroy'])->name('destroy');
        Route::post('user/{id}', [PermissionController::class, 'userPermissions'])->name('user.update');
    });

    // ========================================================================
    // GUARDIAS Y ROLES DE GUARDIA
    // ========================================================================
    Route::prefix('guards')->name('guards.')->group(function () {
        Route::post('/', [GuardController::class, 'store'])->name('store');
        Route::post('roles', [GuardController::class, 'insertGuardRoles'])->name('roles.store');
        Route::delete('roles/{id}', [GuardController::class, 'deleteGuardRoles'])->name('roles.destroy');
        Route::post('roles/user', [GuardController::class, 'insertGuardRolesUser'])->name('roles.user.store');
        Route::delete('roles/user/{id}', [GuardController::class, 'deleteGuardRolesUser'])->name('roles.user.destroy');
        Route::put('roles/observation', [GuardController::class, 'updateObservation'])->name('roles.observation.update');
        Route::post('roles/replacement', [GuardController::class, 'assignReplacement'])->name('roles.replacement.store');
        Route::delete('roles/replacement/{id}', [GuardController::class, 'deleteReplacement'])->name('roles.replacement.destroy');
        Route::delete('{id}', [GuardController::class, 'destroy'])->name('destroy');
    });

    // ========================================================================
    // PERSONAL
    // ========================================================================
    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('index');
        Route::post('/', [StaffController::class, 'store'])->name('store');
        Route::put('{id}', [StaffController::class, 'update'])->name('update');
        Route::delete('{id}', [StaffController::class, 'destroy'])->name('destroy');
        Route::post('/update-status', [StaffController::class, 'updateStatusStaff'])->name('update-status');
        Route::post('/upload-file', [StaffController::class, 'uploadFile'])->name('upload-file');
        Route::post('/upload-filedate', [StaffController::class, 'uploadFileDate'])->name('update-filedate');
        Route::post('/update-file-status', [StaffController::class, 'updateFileStatus'])->name('update-file-status');
        Route::delete('/delete-file/{id}', [StaffController::class, 'deleteFile'])->name('delete-file');
        Route::post('/mass-upload-sctr', [StaffController::class, 'massUploadSctr'])->name('mass-upload-sctr');
    });

    Route::prefix('laboral')->name('laboral.')->group(function () {
        Route::get('/', [LaboralController::class, 'index'])->name('index');
    });

    Route::prefix('headcount')->name('headcount.')->group(function () {
        Route::get('/', [HeadcountController::class, 'index'])->name('index');
        Route::post('/', [HeadcountController::class, 'store'])->name('store');
        Route::get('ban/{id}', [HeadcountController::class, 'banUser'])->name('ban');
        Route::get('blacklist/{id}', [HeadcountController::class, 'blacklist'])->name('blacklist');
        Route::get('assigned/{id}', [HeadcountController::class, 'assignedUsers'])->name('assigned');
    });

    // ========================================================================
    // ÁREAS Y UBICACIONES
    // ========================================================================
    Route::prefix('areas')->name('areas.')->group(function () {
        Route::post('/', [AreaController::class, 'store'])->name('store');
        Route::delete('{id}', [AreaController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('mines')->name('mines.')->group(function () {
        Route::post('/', [MineController::class, 'store'])->name('store');
        Route::patch('{mine}', [MineController::class, 'update'])->name('update');
        Route::patch('{mine}/archive', [OrgArchiveController::class, 'mine'])->name('archive');
        Route::get('search/{word?}', [MineController::class, 'search'])->name('search');
        Route::post('serviceables', [MineController::class, 'mineServiceables'])->name('serviceables');
    });

    Route::prefix('units')->name('units.')->group(function () {
        Route::post('/', [UnitController::class, 'store'])->name('store');
        Route::patch('{unit}', [UnitController::class, 'update'])->name('update');
        Route::patch('{unit}/archive', [OrgArchiveController::class, 'unit'])->name('archive');
        Route::get('search/{mineId}/{word?}', [UnitController::class, 'search'])->name('search');
        Route::post('serviceables', [UnitController::class, 'unitServiceables'])->name('serviceables');
    });

    Route::prefix('cafes')->name('cafes.')->group(function () {
        Route::get('/roles', [CafeController::class, 'rolesIndex'])->name('roles.index');
        Route::post('/roles/{id}', [CafeController::class, 'syncRoles'])->name('roles.sync');
        Route::post('/', [CafeController::class, 'store'])->name('store');
        Route::patch('{cafe}', [CafeController::class, 'update'])->name('update');
        Route::patch('{cafe}/archive', [OrgArchiveController::class, 'cafe'])->name('archive');
        Route::get('{id}', [CafeController::class, 'show'])->name('show');
        Route::get('search/{unitId}/{word?}', [CafeController::class, 'search'])->name('search');
        Route::post('serviceables', [CafeController::class, 'cafeServiceables'])->name('serviceables');
        Route::get('{id}/export-headcount', [CafeController::class, 'exportHeadcount'])->name('export-headcount');
        Route::get('{id}/services', [CafeController::class, 'services'])->name('services');
    });

    Route::prefix('dealerships')->name('dealerships.')->group(function () {
        Route::get('/', [DealershipController::class, 'index'])->name('index');
        Route::post('/', [DealershipController::class, 'store'])->name('store');
        Route::put('{id}', [DealershipController::class, 'update'])->name('update');
        Route::delete('{id}', [DealershipController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('subdealerships')->name('subdealerships.')->group(function () {
        Route::get('/', [SubdealershipController::class, 'index'])->name('index');
        Route::post('/', [SubdealershipController::class, 'store'])->name('store');
        Route::get('/search', [SubdealershipController::class, 'search'])->name('search');
        Route::post('/{subdealership}/attach', [SubdealershipController::class, 'attachToMine'])->name('attach');
        Route::put('/{subdealership}', [SubdealershipController::class, 'update'])->name('update');
        Route::delete('/{id}', [SubdealershipController::class, 'destroy'])->name('destroy');
    });

    // ========================================================================
    // GESTIÓN DE ALIMENTOS
    // ========================================================================
    Route::prefix('food')->name('food.')->group(function () {
        Route::get('/', [FoodController::class, 'index'])->name('index');
        Route::get('structure-menu', [FoodController::class, 'structure'])->name('structure');
        Route::post('structure-menu', [FoodController::class, 'storeStructure'])->name('structure.store');
        Route::put('structure-menu/{id}', [FoodController::class, 'updateStructure'])->name('structure.update');
        Route::delete('structure-menu/{id}', [FoodController::class, 'destroyStructure'])->name('structure.destroy');
    });

    Route::get('atwater', [AtwaterFactorController::class, 'index'])->name('atwater.index');
    Route::put('atwater/ingredients/{ingredient}', [AtwaterFactorController::class, 'updateIngredientAtwater'])->name('atwater.ingredients.assign');

    Route::prefix('dishes')->name('dishes.')->group(function () {
        Route::get('search/{query?}', [DishController::class, 'search'])->name('search');
        Route::get('search-ingredients/{query}', [FoodController::class, 'searchIngredients'])->name('search-ingredients');
        Route::post('/', [DishController::class, 'store'])->name('store');
        Route::put('{id}', [DishController::class, 'update'])->name('update');
        Route::delete('{id}', [DishController::class, 'destroy'])->name('destroy');
        Route::post('import', [DishController::class, 'import'])->name('import');
    });

    Route::prefix('dish-recipes')->name('dish-recipes.')->group(function () {
        Route::get('lookup', [DishRecipeController::class, 'lookup'])->name('lookup');
        // Sustitutos del popover de quebrado. Va bajo dish-recipes (food + cycles) y no bajo
        // ingredients: desde Ciclos el usuario no suele tener el permiso de Ingredientes y la
        // petición devolvía 403, dejando el selector vacío.
        Route::get('substitutes/{id}', [IngredientController::class, 'substitutes'])->name('substitutes');
        // Cuántos ciclos/programaciones heredan un cambio a esta receta (aviso del editor de Ciclos).
        Route::get('{id}/usage', [DishRecipeController::class, 'usage'])->whereNumber('id')->name('usage');
        Route::put('{id}', [DishRecipeController::class, 'update'])->name('update');
    });

    Route::prefix('dish-categories')->name('dish-categories.')->group(function () {
        Route::post('/', [DishCategoryController::class, 'store'])->name('store');
        Route::delete('{id}', [DishCategoryController::class, 'destroy'])->name('destroy');
        Route::post('import', [DishCategoryController::class, 'import'])->name('import');
        Route::post('import-relationships', [DishCategoryController::class, 'importRelationships'])->name('import-relationships');
    });

    Route::prefix('levels')->name('levels.')->group(function () {
        Route::post('/', [LevelController::class, 'store'])->name('store');
        Route::delete('{id}', [LevelController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('ingredients')->name('ingredients.')->group(function () {
        Route::get('/', [IngredientController::class, 'index'])->name('index');
        Route::post('/', [IngredientController::class, 'store'])->name('store');
        Route::put('{id}', [IngredientController::class, 'update'])->name('update');
        Route::delete('{id}', [IngredientController::class, 'destroy'])->name('destroy');
        Route::post('{id}/dosification', [IngredientController::class, 'updateDosification'])->name('dosification.update');
        Route::get('search/{word?}', [IngredientController::class, 'search'])->name('search');
        Route::get('{id}/substitutes', [IngredientController::class, 'substitutes'])->name('substitutes');
        Route::post('import', [IngredientController::class, 'import'])->name('import');
        Route::post('import-energy', [IngredientController::class, 'importEnergy'])->name('import-energy');
        Route::post('import-dosifications', [IngredientController::class, 'importDosifications'])->name('import-dosifications');
    });

    Route::prefix('ingredient-categories')->name('ingredient-categories.')->group(function () {
        Route::post('/', [IngredientCategoryController::class, 'store'])->name('store');
        Route::delete('{id}', [IngredientCategoryController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('nutritional')->name('nutritional.')->group(function () {
        Route::get('/', [NutritionalFactorController::class, 'index'])->name('index');
        Route::post('/', [NutritionalFactorController::class, 'store'])->name('store');
        Route::post('import', [NutritionalFactorController::class, 'import'])->name('import');
        Route::put('{nutritional_factor}', [NutritionalFactorController::class, 'update'])->name('update');
        Route::delete('{nutritional_factor}', [NutritionalFactorController::class, 'destroy'])->name('destroy');
    });

    // ========================================================================
    // CENAS Y COMIDAS
    // ========================================================================
    Route::prefix('dinners')->name('dinners.')->group(function () {
        Route::get('/', [DinnerController::class, 'index'])->name('index');
        Route::get('/check-dni', [DinnerController::class, 'checkDni'])->name('check-dni');
        Route::post('/quick-register', [DinnerController::class, 'quickRegister'])->name('quick-register');
        Route::post('/save', [DinnerController::class, 'save'])->name('save');
        Route::post('/excel', [SaleController::class, 'excel'])->name('excel');
        Route::put('/{dinner}', [DinnerController::class, 'update'])->name('update');
        Route::delete('/{dinner}', [DinnerController::class, 'destroy'])->name('destroy');
        Route::get('pagination/{offset}', [DinnerController::class, 'pagination'])->name('pagination');
        Route::get('report/{dateInitial}/{datFinal}', [DinnerController::class, 'report'])->name('report');
    });

    // ========================================================================
    // SERVICIOS
    // ========================================================================
    Route::prefix('services')->name('services.')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('list', [ServiceController::class, 'list'])->name('list');
        Route::get('cafes-data', [ServiceController::class, 'cafesData'])->name('cafes-data');
        Route::post('cafes/{cafe}/sync', [ServiceController::class, 'syncCafeServices'])->name('sync-cafe');
        Route::post('/', [ServiceController::class, 'store'])->name('store');
        Route::delete('{id}', [ServiceController::class, 'destroy'])->name('destroy');
        Route::put('prices', [ServiceController::class, 'updatePrices'])->name('update-prices');
        Route::put('{id}', [ServiceController::class, 'update'])->name('update');
    });

    // ========================================================================
    // PROVEEDORES
    // ========================================================================
    Route::prefix('providers')->name('providers.')->group(function () {
        Route::get('/', [ProviderController::class, 'index'])->name('index');
        Route::post('/', [ProviderController::class, 'store'])->name('store');
        Route::put('{id}', [ProviderController::class, 'update'])->name('update');
        Route::delete('{id}', [ProviderController::class, 'destroy'])->name('destroy');
        Route::post('assign', [ProviderController::class, 'assign'])->name('assign');
        Route::put('assign/{id}', [ProviderController::class, 'updateAssignment'])->name('assign.update');
        Route::patch('assign/{id}/active', [ProviderController::class, 'toggleActiveAssignment'])->name('assign.toggle-active');
        Route::delete('assign/{id}', [ProviderController::class, 'deleteAssignment'])->name('assign.destroy');
        Route::post('import', [ProviderController::class, 'importAssignment'])->name('import');
        Route::post('import-ids', [ProviderController::class, 'importWithIds'])->name('import-ids');
        Route::get('coverage', [ProviderController::class, 'coverage'])->name('coverage');
    });

    // ========================================================================
    // NEGOCIOS
    // ========================================================================
    Route::prefix('businesses')->name('businesses.')->group(function () {
        Route::get('/', [BusinessController::class, 'index'])->name('index');
        Route::post('/', [BusinessController::class, 'store'])->name('store');
        Route::post('services', [BusinessController::class, 'businessServices'])->name('services');
        Route::post('{id}/logo', [BusinessController::class, 'uploadLogo'])->name('logo');
    });

    Route::post('/headquarters', [HeadquarterController::class, 'store'])->name('headquarters.store');
    Route::patch('/headquarters/{headquarter}', [HeadquarterController::class, 'update'])->name('headquarters.update');

    // ========================================================================
    // VENTAS
    // ========================================================================
    Route::get('pos', [PosController::class, 'index'])->name('pos.index');
    Route::get('pos/report', [PosController::class, 'report'])->name('pos.report');
    Route::get('pos/export-report', [PosController::class, 'exportReport'])->name('pos.export-report');
    Route::get('pos/export-inventory', [PosController::class, 'exportInventory'])->name('pos.export-inventory');
    Route::post('pos/store', [PosController::class, 'store'])->name('pos.store');
    // Bajo el segmento "pos" (no "dinners") a propósito: CheckRoutePermission autoriza GET por el
    // primer segmento de la URL, y un cajero con permiso de "POS" no necesariamente tiene el
    // permiso "Comensales" — bajo /dinners/... esta búsqueda quedaba bloqueada en silencio.
    Route::get('pos/find-dinner-by-dni', [DinnerController::class, 'findByDni'])->name('pos.find-dinner-by-dni');

    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/',      [ProductController::class, 'index'])->name('index');
        Route::post('/',     [ProductController::class, 'store'])->name('store');
        // Rutas de lotes con segmento fijo "batches" primero — deben registrarse antes que
        // {id} genérico, o Laravel intentaría matchear "batches" como si fuera un {id}.
        Route::delete('batches/{batchId}', [ProductController::class, 'destroyBatch'])->name('batches.destroy');
        Route::post('{id}/batches', [ProductController::class, 'storeBatch'])->name('batches.store');
        Route::put('{id}',   [ProductController::class, 'update'])->name('update');
        Route::patch('{id}/stock', [ProductController::class, 'updateStock'])->name('stock');
        Route::delete('{id}',[ProductController::class, 'destroy'])->name('destroy');
    });

    // ========================================================================
    // MAESTRO DE INSUMOS (Inputs)
    // ========================================================================
    Route::prefix('inputs')->name('inputs.')->group(function () {
        Route::get('/', [InputController::class, 'index'])->name('index');
        Route::post('/', [InputController::class, 'store'])->name('store');
        Route::post('import', [InputController::class, 'import'])->name('import');
        Route::put('{id}', [InputController::class, 'update'])->name('update');
        Route::delete('{id}', [InputController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('mercantiles')->name('mercantiles.')->group(function () {
        Route::get('/',      [MercantilController::class, 'index'])->name('index');
        Route::get('/admin', [MercantilController::class, 'index'])->name('admin');
        Route::post('/',     [MercantilController::class, 'store'])->name('store');
        Route::put('{id}',   [MercantilController::class, 'update'])->name('update');
        Route::delete('{id}',[MercantilController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/', [SaleController::class, 'index'])->name('index');
        Route::post('/', [SaleController::class, 'store'])->name('store');
        Route::post('excel', [SaleController::class, 'excel'])->name('excel');
        Route::get('by-date', [SaleController::class, 'byDate'])->name('byDate');
        Route::post('visitor', [SaleController::class, 'storeVisitor'])->name('storeVisitor');
        Route::get('search/{word}/{id}', [SaleController::class, 'search'])->name('search');
        Route::get('report/{startDate}/{endDate}', [SaleController::class, 'report'])->name('report');
    });

    // ========================================================================
    // ROPA Y PERFILES
    // ========================================================================
    Route::prefix('clothes')->name('clothes.')->group(function () {
        Route::get('/', [ClothController::class, 'index'])->name('index');
        Route::get('/manage', [ClothController::class, 'manage'])->name('manage');
        Route::post('/', [ClothController::class, 'store'])->name('store');
        Route::delete('/{id}', [ClothController::class, 'destroy'])->name('destroy');
        Route::post('/assign-role', [ClothController::class, 'assignRole'])->name('assign-role');
        Route::put('/quantity/{id}', [ClothController::class, 'updateQuantity'])->name('update-quantity');
        Route::post('/staff-size', [ClothController::class, 'updateStaffSize'])->name('staff-size');
        Route::post('/status', [ClothController::class, 'updateStatus'])->name('status');

        // EPP Manage Routes
        Route::post('/assign-epp-role', [ClothController::class, 'assignEppRole'])->name('assign-epp-role');
        Route::delete('/epps/{id}', [ClothController::class, 'destroyEpp'])->name('epps.destroy');

        // Profile items (tallas de referencia sin cloth_id / epp_id)
        Route::post('/profile', [ClothController::class, 'storeProfileItem'])->name('profile.store');
        Route::put('/profile/{id}', [ClothController::class, 'updateProfileItem'])->name('profile.update');
        Route::delete('/profile/{id}', [ClothController::class, 'destroyProfileItem'])->name('profile.destroy');
    });

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::get('/invoices', [InventoryController::class, 'invoicesIndex'])->name('invoices.index'); // New
        Route::get('/search-items', [InventoryController::class, 'searchItems'])->name('items.search');
        Route::post('/update', [InventoryController::class, 'update'])->name('update');
        Route::post('/colors', [InventoryController::class, 'storeColor'])->name('colors.store');
        Route::post('/items', [InventoryController::class, 'storeItem'])->name('items.store');
        Route::post('/invoice', [InventoryController::class, 'storeClothInvoice'])->name('invoice.store');
        Route::post('/invoice/{id}/image', [InventoryController::class, 'updateInvoiceImage'])->name('invoice.image.update');
        Route::put('/invoice/{invoiceId}/item/{itemId}', [InventoryController::class, 'updateInvoiceItem'])->name('invoice.item.update');

        // Provider CRUD specialized for clothes
        Route::post('/providers', [InventoryController::class, 'storeProvider'])->name('providers.store');
        Route::put('/providers/{id}', [InventoryController::class, 'updateProvider'])->name('providers.update');
        Route::delete('/providers/{id}', [InventoryController::class, 'destroyProvider'])->name('providers.destroy');

        // EPPs
        Route::post('/epps', [InventoryController::class, 'storeEpp'])->name('epps.store');
        Route::post('/epps/categories', [InventoryController::class, 'storeCategoryEpp'])->name('epp-categories.store');
        Route::post('/epps/assign-price', [InventoryController::class, 'assignEppPrice'])->name('epps.assign-price');
        Route::post('/providers/{id}/epps', [InventoryController::class, 'syncProviderEpps'])->name('providers.epps.sync');
        Route::get('/items/{id}/stock', [InventoryController::class, 'getItemStock'])->name('items.stock');

        // EPP Sizes
        Route::post('/epp-sizes', [InventoryController::class, 'storeEppSize'])->name('epp-sizes.store');
        Route::delete('/epp-sizes/{id}', [InventoryController::class, 'destroyEppSize'])->name('epp-sizes.destroy');


        // Stock details
        Route::get('/stock/{id}/sizes', [InventoryController::class, 'getStockSizes'])->name('stock.sizes');

        // Transfers
        Route::post('/transfer', [InventoryController::class, 'storeTransfer'])->name('transfer.store');
        Route::post('/transfer/return', [InventoryController::class, 'returnToPrincipal'])->name('transfer.return');
        Route::post('/assign-clothes', [InventoryController::class, 'assignStaffClothes'])->name('assign-clothes');
        Route::post('/history/{id}/evidence', [InventoryController::class, 'uploadHistoryEvidence'])->name('history.evidence');
        Route::get('/history/{id}/pdf', [InventoryController::class, 'historyPdf'])->name('history.pdf');
        Route::get('/history/staff/{id}/pdf', [InventoryController::class, 'staffHistoryPdf'])->name('history.staff.pdf');
        Route::get('/units', [InventoryController::class, 'unitsStockIndex'])->name('units.index');
    });

    // ========================================================================
    // EQUIPOS
    // ========================================================================
    Route::prefix('equipments')->name('equipments.')->group(function () {
        Route::get('/', [EquipmentController::class, 'index'])->name('index');
        Route::post('/', [EquipmentController::class, 'store'])->name('store');
        Route::post('/invoice', [EquipmentController::class, 'storeInvoice'])->name('invoice.store');
        Route::post('/invoice/{id}/image', [EquipmentController::class, 'updateInvoiceImage'])->name('invoice.image.update');
        Route::post('/providers', [EquipmentController::class, 'storeEquipmentProvider'])->name('providers.store');
        Route::put('/providers/{id}', [EquipmentController::class, 'updateEquipmentProvider'])->name('providers.update');
        Route::delete('/providers/{id}', [EquipmentController::class, 'destroyEquipmentProvider'])->name('providers.destroy');
        Route::put('{type}/{id}', [EquipmentController::class, 'update'])->name('update');
        Route::delete('{type}/{id}', [EquipmentController::class, 'destroy'])->name('destroy');
        Route::get('{type}/{id}/history', [EquipmentController::class, 'history'])->name('history');
        Route::post('{type}/{id}/history', [EquipmentController::class, 'storeHistory'])->name('history.store');
    });

    Route::prefix('equipment-dispatches')->name('equipment-dispatches.')->group(function () {
        Route::get('/', [EquipmentDispatchController::class, 'index'])->name('index');
        Route::get('/receptions', [EquipmentDispatchController::class, 'receptions'])->name('receptions');
        Route::post('/', [EquipmentDispatchController::class, 'store'])->name('store');
        Route::put('{id}/return', [EquipmentDispatchController::class, 'markReturned'])->name('return');
        Route::put('{id}/receive', [EquipmentDispatchController::class, 'markReceived'])->name('receive');
        Route::get('{id}/pdf', [EquipmentDispatchController::class, 'pdf'])->name('pdf');
        Route::get('guide/{guideNumber}/pdf', [EquipmentDispatchController::class, 'guidePdf'])->name('guide-pdf');
        Route::put('guide', [EquipmentDispatchController::class, 'updateGuideNumber'])->name('guide.update');
    });

    // ========================================================================
    // FACTURAS UNIFICADAS
    // ========================================================================
    Route::get('invoices', [InvoicesController::class, 'index'])->name('invoices.index');

    Route::get('generalreport', [GeneralReportController::class, 'index'])->name('generalreport.index');

    // ========================================================================
    // SATISFACCIÓN DE USUARIOS (NPS por comedor)
    // ========================================================================
    Route::prefix('satisfaction')->name('satisfaction.')->group(function () {
        Route::get('/', [App\Http\Controllers\SatisfactionController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\SatisfactionController::class, 'store'])
            ->middleware('throttle:20,1')
            ->name('store');
    });

    Route::prefix('reportsales')->name('reportsales.')->group(function () {
        Route::get('/', [ReportSalesController::class, 'index'])->name('index');
        Route::delete('{id}', [ReportSalesController::class, 'destroy'])->name('destroy');
        Route::delete('ticket-detail/{id}', [ReportSalesController::class, 'destroyTicketDetail'])->name('ticket-detail.destroy');
        Route::get('export',    [ReportSalesController::class, 'export'])->name('export');
        Route::get('export-vlz',    [ReportSalesController::class, 'exportValorizacion'])->name('export-vlz');
        Route::get('export-detail', [ReportSalesController::class, 'exportDetail'])->name('export-detail');
        Route::get('duplicates', [ReportSalesController::class, 'duplicates'])->name('duplicates');
    });


    // ========================================================================
    // PLANIFICACIÓN Y QUEBRADOS
    // ========================================================================
    Route::prefix('planning')->name('planning.')->group(function () {
        Route::get('/', [PlanningController::class, 'index'])->name('index');
        Route::post('/', [PlanningController::class, 'store'])->name('store');
        Route::get('programs', [PlanningController::class, 'programs'])->name('programs');
        Route::get('programs/{id}', [PlanningController::class, 'show'])->whereNumber('id')->name('show');
        // Costo/kcal de los platos de la matriz y límites de la estructura del servicio.
        Route::post('prices', [PlanningController::class, 'prices'])->name('prices');
        Route::put('{id}', [PlanningController::class, 'update'])->whereNumber('id')->name('update');
        Route::delete('{id}', [PlanningController::class, 'destroy'])->whereNumber('id')->name('destroy');
        Route::post('{id}/generate-po', [PlanningController::class, 'generatePurchaseOrder'])->name('generate-po');
        Route::post('generate-po', [PlanningController::class, 'generatePurchaseOrderMultiple'])->name('generate-po-multiple');
        // Todos los reportes operan sobre una o varias programaciones seleccionadas (program_ids[]),
        // igual que menu-excel.
        Route::get('quebrado-pdf', [PlanningController::class, 'quebradoPdf'])->name('quebrado-pdf');
        Route::get('requerimiento-pdf', [PlanningController::class, 'requerimientoPdf'])->name('requerimiento-pdf');
        Route::get('dosificacion-pdf', [PlanningController::class, 'dosificacionPdf'])->name('dosificacion-pdf');
        Route::get('menu-excel', [PlanningController::class, 'menuExcel'])->name('menu-excel');
        Route::get('orden-pedido-excel', [PlanningController::class, 'purchaseOrderExcel'])->name('orden-pedido-excel');
        Route::get('reporte-compras', [PlanningController::class, 'purchaseReport'])->name('reporte-compras');
        // Mismo detalle que cycles.show, pero bajo el segmento 'planning' para que un usuario de
        // Planificación pueda cargar un ciclo en la matriz sin tener el permiso 'cycles'.
        Route::get('cycles', [PlanningController::class, 'cycles'])->name('cycles.index');
        Route::get('cycles/{id}', [MenuCycleController::class, 'show'])->name('cycles.show');
    });

    Route::prefix('purchase-orders')->name('purchase_orders.')->group(function () {
        Route::get('/', [PurchaseOrderController::class, 'index'])->name('index');
        // Buscador propio del módulo: el de `ingredients` exige el permiso de ese segmento
        // también en lectura, así que un usuario de Órdenes de Compra no podría usarlo.
        Route::get('search-ingredients', [PurchaseOrderController::class, 'searchIngredients'])->name('search-ingredients');
        Route::get('{id}', [PurchaseOrderController::class, 'show'])->whereNumber('id')->name('show');
        Route::get('{id}/export', [PurchaseOrderController::class, 'export'])->whereNumber('id')->name('export');
        Route::post('{id}/items', [PurchaseOrderController::class, 'storeItem'])->name('items.store');
        Route::delete('{id}/items/{itemId}', [PurchaseOrderController::class, 'destroyItem'])->name('items.destroy');
        Route::delete('{id}', [PurchaseOrderController::class, 'destroy'])->whereNumber('id')->name('destroy');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [PurchaseOrderController::class, 'ordersIndex'])->name('index');
    });

    // ========================================================================
    // PERÍODOS
    // ========================================================================
    Route::prefix('periods')->name('periods.')->group(function () {
        Route::post('/', [PeriodController::class, 'store'])->name('store');
        Route::delete('{id}', [PeriodController::class, 'destroy'])->name('destroy');
        Route::put('user/{id}', [PeriodController::class, 'periodUser'])->name('user');
    });

    // ========================================================================
    // CICLOS
    // ========================================================================
    Route::prefix('cycles')->name('cycles.')->group(function () {
        Route::get('/', [MenuCycleController::class, 'index'])->name('index');
        Route::post('/', [MenuCycleController::class, 'store'])->name('store');
        Route::get('/export/{serviceable_id}', [MenuCycleController::class, 'export'])->name('export');
        // Listado paginado/filtrado; debe ir antes de /{id}.
        Route::get('/list', [MenuCycleController::class, 'list'])->name('list');
        // Costos actuales de los platos de la grilla en la ciudad de abastecimiento del servicio.
        Route::post('/prices', [MenuCycleController::class, 'prices'])->name('prices');
        // El detalle (cycle_data) se pide bajo demanda; el listado del índice ya no lo trae.
        Route::get('/{id}', [MenuCycleController::class, 'show'])->name('show');
    });

    // ========================================================================
    // SERVICE DESK (ITIL 4)
    // ========================================================================
    // Todo el módulo cuelga del segmento `service-desk`, que es el que tiene fila en
    // `permissions` (migración add_service_desk_permission): CheckRoutePermission filtra por
    // el primer segmento, así que las subrutas heredan el mismo permiso sin configurar nada.
    Route::prefix('service-desk')->name('service-desk.')->group(function () {
        // Bandeja de incidencias
        Route::get('/', [ServiceDeskTicketController::class, 'index'])->name('index');
        Route::get('tickets/{id}', [ServiceDeskTicketController::class, 'show'])->name('tickets.show');
        Route::post('tickets', [ServiceDeskTicketController::class, 'store'])->name('tickets.store');
        Route::put('tickets/{id}', [ServiceDeskTicketController::class, 'update'])->name('tickets.update');
        Route::post('tickets/{id}/assign', [ServiceDeskTicketController::class, 'assign'])->name('tickets.assign');
        Route::post('tickets/{id}/respond', [ServiceDeskTicketController::class, 'respond'])->name('tickets.respond');
        Route::post('tickets/{id}/status', [ServiceDeskTicketController::class, 'changeStatus'])->name('tickets.status');
        Route::post('tickets/{id}/resolve', [ServiceDeskTicketController::class, 'resolve'])->name('tickets.resolve');
        Route::post('tickets/{id}/close', [ServiceDeskTicketController::class, 'close'])->name('tickets.close');
        Route::post('tickets/{id}/reopen', [ServiceDeskTicketController::class, 'reopen'])->name('tickets.reopen');
        Route::delete('tickets/{id}', [ServiceDeskTicketController::class, 'destroy'])->name('tickets.destroy');

        // Base de conocimientos (KEDB)
        Route::get('kedb', [ServiceDeskKedbController::class, 'index'])->name('kedb.index');
        Route::post('kedb', [ServiceDeskKedbController::class, 'store'])->name('kedb.store');
        Route::put('kedb/{id}', [ServiceDeskKedbController::class, 'update'])->name('kedb.update');
        Route::delete('kedb/{id}', [ServiceDeskKedbController::class, 'destroy'])->name('kedb.destroy');

        // Auditoría de clasificación
        Route::get('audits', [ServiceDeskAuditController::class, 'index'])->name('audits.index');
        Route::post('audits/{ticket}', [ServiceDeskAuditController::class, 'store'])->name('audits.store');
        Route::post('audits/{ticket}/apply', [ServiceDeskAuditController::class, 'applyCorrection'])->name('audits.apply');
        Route::delete('audits/{ticket}', [ServiceDeskAuditController::class, 'destroy'])->name('audits.destroy');

        // Cuestionarios (usuarios y personal TI)
        Route::get('surveys', [ServiceDeskSurveyController::class, 'index'])->name('surveys.index');
        Route::post('surveys/satisfaction', [ServiceDeskSurveyController::class, 'storeSatisfaction'])->name('surveys.satisfaction.store');
        Route::delete('surveys/satisfaction/{id}', [ServiceDeskSurveyController::class, 'destroySatisfaction'])->name('surveys.satisfaction.destroy');
        Route::post('surveys/maturity', [ServiceDeskSurveyController::class, 'storeMaturity'])->name('surveys.maturity.store');
        Route::delete('surveys/maturity/{id}', [ServiceDeskSurveyController::class, 'destroyMaturity'])->name('surveys.maturity.destroy');

        // Tablero de indicadores
        Route::get('indicators', [ServiceDeskIndicatorController::class, 'index'])->name('indicators.index');
        Route::get('indicators/export', [ServiceDeskIndicatorController::class, 'export'])->name('indicators.export');

        // Configuración: categorías, SLA y cuestionario de madurez
        Route::get('config', [ServiceDeskConfigController::class, 'index'])->name('config.index');
        Route::post('config/categories', [ServiceDeskConfigController::class, 'storeCategory'])->name('config.categories.store');
        Route::put('config/categories/{id}', [ServiceDeskConfigController::class, 'updateCategory'])->name('config.categories.update');
        Route::delete('config/categories/{id}', [ServiceDeskConfigController::class, 'destroyCategory'])->name('config.categories.destroy');
        Route::put('config/slas/{id}', [ServiceDeskConfigController::class, 'updateSla'])->name('config.slas.update');
        Route::post('config/questions', [ServiceDeskConfigController::class, 'storeQuestion'])->name('config.questions.store');
        Route::put('config/questions/{id}', [ServiceDeskConfigController::class, 'updateQuestion'])->name('config.questions.update');
        Route::delete('config/questions/{id}', [ServiceDeskConfigController::class, 'destroyQuestion'])->name('config.questions.destroy');
    });

    // Canal de entrada de incidencias (portal de autoservicio). Va en un segmento propio,
    // `soporte`, SIN fila en `permissions`: tiene que estar abierto a todo usuario
    // autenticado, mientras que `service-desk` (la bandeja de TI) exige su permiso. No lo
    // muevan bajo `service-desk`. El control por registro (solo tickets propios) lo hace
    // PortalController.
    Route::prefix('soporte')->name('soporte.')->group(function () {
        Route::get('/', [ServiceDeskPortalController::class, 'index'])->name('index');
        Route::post('tickets', [ServiceDeskPortalController::class, 'store'])->middleware('throttle:10,1')->name('tickets.store');
        Route::post('tickets/{id}/comment', [ServiceDeskPortalController::class, 'comment'])->middleware('throttle:30,1')->name('tickets.comment');
        Route::post('tickets/{id}/reopen', [ServiceDeskPortalController::class, 'reopen'])->name('tickets.reopen');
        Route::post('tickets/{id}/rate', [ServiceDeskPortalController::class, 'rate'])->name('tickets.rate');
    });

    // ========================================================================
    // OTRAS PÁGINAS
    // ========================================================================
    Route::get('management', [ManagementController::class, 'index'])->name('management');
    Route::get('logistics', [LogisticController::class, 'index'])->name('logistics');
    Route::get('store', [StoreController::class, 'index'])->name('store');
    Route::get('store/export', [StoreController::class, 'export'])->name('store.export');
    Route::post('store/dispatch', [StoreController::class, 'sendDispatch'])->name('store.dispatch');

});

// ============================================================================
// ARCHIVOS DE RUTAS ADICIONALES
// ============================================================================
require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
