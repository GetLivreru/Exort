<?php

namespace App\Http\Controllers;


use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        //вытаскиваем последние 10 платежей и юзеров
        $payments = auth()->user()->payments()->latest()->take(10)->get();
        //Статистика
        $totalPayments = auth()->user()->payments()->count();
        $totalAmount = auth()->user()->payments()->sum('amount');

        return view('dashboard', compact('payments', 'totalPayments', 'totalAmount'));
    }   
}
