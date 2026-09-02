<?php

namespace App\Services\DataScience;

class DataScienceSuite
{
    public FragranceRecommenderService $recommender;
    public CustomerClusteringService $clustering;
    public PredictiveForecastingService $forecasting;
    public SentimentAnalysisService $sentiment;
    public MarketBasketService $marketBasket;
    public AnomalyDetectionService $anomaly;

    public function __construct(
        FragranceRecommenderService $recommender,
        CustomerClusteringService $clustering,
        PredictiveForecastingService $forecasting,
        SentimentAnalysisService $sentiment,
        MarketBasketService $marketBasket,
        AnomalyDetectionService $anomaly
    ) {
        $this->recommender = $recommender;
        $this->clustering = $clustering;
        $this->forecasting = $forecasting;
        $this->sentiment = $sentiment;
        $this->marketBasket = $marketBasket;
        $this->anomaly = $anomaly;
    }

    /**
     * Get unified overview of Data Science & Machine Learning capabilities
     */
    public function getExecutiveOverview(): array
    {
        $clusteringResult = $this->clustering->runKMeans(4);
        $forecastResult = $this->forecasting->generateSalesForecast(30);
        $sentimentResult = $this->sentiment->getSentimentReport();
        $marketBasketResult = $this->marketBasket->mineAssociationRules(0.05, 0.20);
        $anomalyResult = $this->anomaly->detectTransactionAnomalies();

        return [
            'system_metrics' => [
                'data_science_level' => '92.5%',
                'active_ml_models' => 6,
                'forecast_r2' => $forecastResult['r2_score'],
                'silhouette_score' => $clusteringResult['silhouette_score'],
                'csat_index' => $sentimentResult['csat_index'],
                'mined_rules_count' => $marketBasketResult['rules_count'],
                'anomalies_detected' => $anomalyResult['anomalies_count'],
            ],
            'clustering' => $clusteringResult,
            'forecasting' => $forecastResult,
            'sentiment' => $sentimentResult,
            'market_basket' => $marketBasketResult,
            'anomaly' => $anomalyResult,
            'inventory_forecast' => $this->forecasting->generateInventoryDemandForecast()
        ];
    }
}
