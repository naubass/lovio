<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use App\Models\Pacar;
use App\Models\Pricing;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Services\PacarService;
use App\Services\BookingService;
use App\Services\PricingService;
use App\Services\TransactionService;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    //
    protected $pacarService;
    protected $pricingService;
    protected $bookingService;
    protected $transactionService;
    protected $paymentService;

    public function __construct(
        PacarService $pacarService,
        PricingService $pricingService,
        BookingService $bookingService,
        TransactionService $transactionService,)
    {
        $this->pacarService = $pacarService;
        $this->pricingService = $pricingService;
        $this->bookingService = $bookingService;
        $this->transactionService = $transactionService;
    }



    public function index(Request $request, int $groupPacarCategory)
    {
        $categorySlug = $request->query('categories');

        $groupCategory = $this->pacarService->getAllWithCategories($categorySlug);

        $groupPacarCategory = $this->pacarService->getPacarWithCategories($groupPacarCategory);

        return view('post.index', compact('categorySlug', 'groupCategory', 'groupPacarCategory'));
    }

    public function show(Pacar $pacar, int $tagPacar)
    {
        $pacar->load('categories');
        $testimonials = $this->pacarService->getTestimonials($pacar);
        $hargaPerJam = $pacar->harga_per_jam;

        $tags = $this->pacarService->getAllWithTags();
        $tagPacar = $this->pacarService->getPacarWithTags($tagPacar);

        return view('post.show', compact('pacar', 'testimonials', 'hargaPerJam', 'tags', 'tagPacar'));

    }

    public function booking(Pacar $pacar)
    {
        // Ambil data pacar
        $pacar = $this->pacarService->getAllPacars();
        $user = Auth::user();

        return view('post.booking', compact('pacar', 'user'));
    }
 
    public function choosePackage(Pricing $pricing)
    {
        // Ambil data pricing
        $pricing = $this->pricingService->getAll();
        $user = Auth::user();

        return view('post.pricing', compact('pricing', 'user'));
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'pacar_id' => 'required|exists:pacars,id',
            'pricing_id' => 'required|exists:pricings,id',
            'duration_in_hours' => 'required|integer|min:1',
            'customer_name' => 'required|string|max:255', 
            'customer_email' => 'required|email',
            'started_at' => 'required|date',
        ]);

        // validasi waktu durasi booking
        $duration = $validated['duration_in_hours'];
        $validated['ended_at'] = Carbon::parse($validated['started_at'])->addHours($duration)->format('Y-m-d H:i:s');

        // validasi untuk Total Amount
        $pacar = Pacar::findOrFail($validated['pacar_id']);
        $pricing = Pricing::findOrFail($validated['pricing_id']);
        $validated['total_amount'] = $pacar->harga_per_jam + ($pricing->price * $duration);

        // persiapan CheckOut
        $checkoutData = $this->bookingService->prepareCheckout($validated);

        return view('post.checkout', $checkoutData);
    } 

    public function search_keyword(Request $request)
    {
        $request->validate([ 
            'search' => 'required|string'
        ]);

        $keyword = $request->input('search');
        $pacars = $this->pacarService->searchPacars($keyword);

        return view('post.search', compact('keyword', 'pacars'));
    }

}
