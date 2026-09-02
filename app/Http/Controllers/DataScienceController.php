<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DataScience\DataScienceSuite;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\Review;

class DataScienceController extends Controller
{
    protected DataScienceSuite $dsSuite;

    public function __construct(DataScienceSuite $dsSuite)
    {
        $this->dsSuite = $dsSuite;
    }

    /**
     * Main Data Science Executive Studio & Intelligence Dashboard
     */
    public function index()
    {
        $overview = $this->dsSuite->getExecutiveOverview();
        $similarityMatrix = $this->dsSuite->recommender->getSimilarityMatrix();
        $churnData = $this->dsSuite->anomaly->computeChurnRisk();
        $products = Produk::all();

        return view('datascience.index', compact('overview', 'similarityMatrix', 'churnData', 'products'));
    }

    /**
     * API: Get Similar Products for a specific product ID (Cosine Similarity)
     */
    public function getSimilarProductsAjax(Request $request, $id)
    {
        $limit = $request->get('limit', 4);
        $recommendations = $this->dsSuite->recommender->getSimilarProducts((int)$id, (int)$limit);
        return response()->json([
            'status' => 'success',
            'product_id' => $id,
            'recommendations' => $recommendations
        ]);
    }

    /**
     * API: Dynamic Recalculate Forecast
     */
    public function recalculateForecastAjax(Request $request)
    {
        $days = (int) $request->get('days', 30);
        $forecast = $this->dsSuite->forecasting->generateSalesForecast($days);
        return response()->json([
            'status' => 'success',
            'forecast' => $forecast
        ]);
    }

    /**
     * Frontend: Customer-Facing AI Fragrance Consultant / Finder Page
     */
    public function customerAiFinder()
    {
        $categories = Kategori::all();
        return view('frontend.ai.ai_finder', compact('categories'));
    }

    /**
     * API: Customer AI Fragrance Quiz Matcher
     */
    public function matchFragranceQuizAjax(Request $request)
    {
        $preferences = [
            'vibe' => $request->get('vibe', 'casual'),
            'preferred_accords' => $request->get('preferred_accords', ['fresh', 'citrus']),
            'intensity' => $request->get('intensity', 'medium'),
            'gender' => $request->get('gender', 'unisex')
        ];

        $matches = $this->dsSuite->recommender->matchFragranceQuiz($preferences, 6);

        return response()->json([
            'status' => 'success',
            'preferences' => $preferences,
            'total_matches' => count($matches),
            'matches' => $matches
        ]);
    }

    /**
     * Printable Data Science & Machine Learning Comprehensive Report
     */
    public function printReport()
    {
        $overview = $this->dsSuite->getExecutiveOverview();
        $churnData = $this->dsSuite->anomaly->computeChurnRisk();
        return view('datascience.report', compact('overview', 'churnData'));
    }
}
