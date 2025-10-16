<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use ConsoleTVs\Charts\Classes\Chartjs\Chart;

class DashboardController extends Controller
{
    public function index()
    {
        $totalResidents = Resident::count();

        // Gender chart
        $genderChart = new Chart();
        $genderChart->title('Gender Distribution')
            ->width(250)
            ->height(150)
            ->type('pie')
            ->labels(['Male', 'Female'])
            ->dataset('Gender', 'pie', [
                Resident::where('gender', 'Male')->count(),
                Resident::where('gender', 'Female')->count()
            ])
            ->color(['#FF6384', '#36A2EB']);

        // Age groups chart
        $ageGroups = [
            '0-18' => Resident::whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 0 AND 18')->count(),
            '19-35' => Resident::whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 19 AND 35')->count(),
            '36-50' => Resident::whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 36 AND 50')->count(),
            '51-65' => Resident::whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN 51 AND 65')->count(),
            '66+' => Resident::whereRaw('TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) > 65')->count(),
        ];

        $ageChart = new Chart();
        $ageChart->title('Age Distribution')
            ->width(250)
            ->height(150)
            ->type('bar')
            ->labels(array_keys($ageGroups))
            ->dataset('Age Groups', 'bar', array_values($ageGroups))
            ->color(['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']);

        return view('dashboard', compact('totalResidents', 'genderChart', 'ageChart'));
    }
}
