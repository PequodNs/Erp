<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\JobPositionController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\LiquidationController;
use App\Http\Controllers\SettlementController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TrainingMaterialController;
use App\Http\Controllers\EmployeeTrainingController;
use App\Http\Controllers\BenefitController;
use App\Http\Controllers\EmployeeBenefitController;
use App\Http\Controllers\IncomeInformationController;
use App\Http\Controllers\CommunicationController;
use App\Http\Controllers\AnnexController;

Route::resource('job_positions', JobPositionController::class);
Route::resource('contracts', ContractController::class);
Route::resource('employees', EmployeeController::class);
Route::resource('liquidations', LiquidationController::class);
Route::resource('settlements', SettlementController::class);
Route::resource('trainings', TrainingController::class);
Route::resource('training_materials', TrainingMaterialController::class);
Route::resource('employee_trainings', EmployeeTrainingController::class);
Route::resource('benefits', BenefitController::class);
Route::resource('employee_benefits', EmployeeBenefitController::class);
Route::resource('income_informations', IncomeInformationController::class);
Route::resource('communications', CommunicationController::class);
Route::resource('annexes', AnnexController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
Route::get('/indexHR', [EmployeeController::class, 'indexHR'])->name('indexHR');
Route::delete('/indexHR', [EmployeeController::class, 'destroy'])->name('indexHR');
Route::get('/create_employee', [EmployeeController::class, 'create'])->name('create_employee');
Route::get('/edit_employee', [EmployeeController::class, 'edit'])->name('edit_employee');

Route::get('/index_benefits', [BenefitController::class, 'index'])->name('index_benefits');
Route::get('/create_benefit', [BenefitController::class, 'create'])->name('create_benefit');
Route::get('/edit_benefit/{benefit}', [BenefitController::class, 'edit'])->name('edit_benefit');
Route::delete('/benefits/{id}', [BenefitController::class, 'destroy'])->name('benefit_destroy');
Route::post('/benefits', [BenefitController::class, 'store'])->name('benefits.store');
Route::put('/benefits/{benefit}', [BenefitController::class, 'update'])->name('benefits.update');

Route::get('/create_job_positions', [JobPositionController::class, 'create'])->name('create_job_positions');
Route::get('/edit_job_positions/{job_position}', [JobPositionController::class, 'edit'])->name('edit_job_positions');
Route::put('/edit_job_positions/{job_position}', [JobPositionController::class, 'update'])->name('job_positions.update');

Route::get('/create_training', [TrainingController::class, 'create'])->name('index_trainings');
Route::get('/edit_training', [TrainingController::class, 'edit'])->name('index_trainings');
Route::get('/index_trainings', [TrainingController::class, 'index'])->name('index_trainings');

Route::post('/trainings/{id}/assign-employees', [TrainingController::class, 'storeAssignedEmployees'])->name('trainings.assign_employees.store');
Route::get('/trainings/{id}/assign-employees', [TrainingController::class, 'assignEmployees'])->name('trainings.assign_employees');
Route::get('/trainings/{id}/materials/create', [TrainingMaterialController::class, 'create'])->name('trainings.materials.create');

Route::get('/index_liquidations', [LiquidationController::class, 'index'])->name('index_liquidations');
Route::get('/create_liquidation', [LiquidationController::class, 'create'])->name('create_liquidation');
Route::post('/liquidations', [LiquidationController::class, 'store'])->name('liquidations.store');
Route::get('/edit_liquidation/{liquidation}', [LiquidationController::class, 'edit'])->name('edit_liquidation');
Route::put('/liquidations/{liquidation}', [LiquidationController::class, 'update'])->name('liquidations.update');
Route::delete('/liquidations/{liquidation}', [LiquidationController::class, 'destroy'])->name('liquidations.destroy');

Route::get('/index_settlements', [SettlementController::class, 'index'])->name('index_settlements');
Route::get('/create_settlement', [SettlementController::class, 'create'])->name('create_settlement');
Route::get('/edit_settlements/{id}', [SettlementController::class, 'edit'])->name('edit_settlements');

Route::get('/contracts', [ContractController::class, 'index'])->name('contracts.index');
//Route::get('/contracts/create', [ContractController::class, 'create'])->name('create_contract');
Route::post('/contracts', [ContractController::class, 'store'])->name('store_contract');
Route::get('/contracts/{contract}/edit', [ContractController::class, 'edit'])->name('edit_contract');
Route::put('/contracts/{contract}', [ContractController::class, 'update'])->name('update_contract');
Route::delete('/contracts/{contract}', [ContractController::class, 'destroy'])->name('delete_contract');


Route::get('index_communications', [CommunicationController::class,'index'])->name('index_communications');
Route::get('/communications/create', [CommunicationController::class, 'create'])->name('communications.create');
Route::post('/communications', [CommunicationController::class, 'store'])->name('communications.store');

Route::get('/index_annexes', [AnnexController::class, 'index'])->name('index_annexes');
Route::get('/create_annexe', [AnnexController::class, 'create'])->name('create_annex');
Route::post('/store_annexe', [AnnexController::class, 'store'])->name('store_annex');
Route::get('/edit_annexe/{annex}', [AnnexController::class, 'edit'])->name('edit_annex');
Route::put('/update_annexe/{annex}', [AnnexController::class, 'update'])->name('update_annex');
Route::delete('/delete_annexe/{annex}', [AnnexController::class, 'destroy'])->name('delete_annex');

Route::get('/employee_benefits', [EmployeeBenefitController::class, 'index'])->name('employee_benefits.index');
Route::post('/employee_benefits/store', [EmployeeBenefitController::class, 'store'])->name('employee_benefits.store');
Route::delete('/employee_benefits', [EmployeeBenefitController::class, 'destroy'])->name('employee_benefits.destroy');

/*Route::get('/income_informations', [IncomeInformationController::class, 'index'])->name('income_informations.index');
Route::get('/income-informations/create', [IncomeInformationController::class, 'create'])->name('create_income_informations');
Route::post('/income-informations', [IncomeInformationController::class, 'store'])->name('income_informations.store');
Route::get('/income-informations/{id}/edit', [IncomeInformationController::class, 'edit'])->name('edit_income_informations');
Route::put('/income-informations/{incomeInformation}', [IncomeInformationController::class, 'update'])->name('income_informations.update');*/





