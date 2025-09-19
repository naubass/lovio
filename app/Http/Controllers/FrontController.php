<?php

namespace App\Http\Controllers;

use App\Models\Pacar;
use App\Services\PacarService;
use App\Services\PricingService;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    protected $pacarService;
    protected $pricingService;

    public function __construct(PacarService $pacarService, PricingService $pricingService)
    {
        $this->pacarService = $pacarService;
        $this->pricingService = $pricingService;
    }
    //
    public function index(Pacar $pacar)
    {
        $pacars = Pacar::all();
        $testimonials = $this->pacarService->getTestimonials($pacar);
        
        return view('front.index', compact('pacars', 'testimonials'));
    }

    public function pacars()
    {
        $pacar = $this->pacarService->getAllPacars();

        return view('front.pacar', compact('pacar'));
    }

    public function pricing()
    {
        $pricings = $this->pricingService->getAll();

        return view('front.pricing', compact('pricings'));
    }

    public function showPacar(Pacar $pacar)
{
    $pacar->load('categories');
    $testimonials = $this->pacarService->getTestimonials($pacar);
    $hargaPerJam = $pacar->harga_per_jam;

    return view('front.show', compact('pacar', 'testimonials', 'hargaPerJam'));
}

}
