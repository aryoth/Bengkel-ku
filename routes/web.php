<?php

use App\Http\Controllers\FinancialReportExportController;
use App\Http\Controllers\InvoicePrintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin');
});

Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

Route::get('/invoices/{invoice}/print', [InvoicePrintController::class, 'show'])
    ->name('invoices.print')
    ->middleware('auth');

Route::get('/financial-report/export/excel', [FinancialReportExportController::class, 'excel'])
    ->name('financial-report.export.excel')
    ->middleware('auth');

Route::get('/financial-report/export/pdf', [FinancialReportExportController::class, 'pdf'])
    ->name('financial-report.export.pdf')
    ->middleware('auth');
