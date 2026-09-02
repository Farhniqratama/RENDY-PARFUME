<?php

namespace App\Services\DataScience;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnomalyDetectionService
{
    /**
     * Detect anomalous / outlier transactions using Z-Score and IQR
     */
    public function detectTransactionAnomalies(): array
    {
        $transactions = Transaksi::join('pelanggan', 'pelanggan.id', '=', 'transaksi.user_id')
            ->select('transaksi.*', 'pelanggan.nama as nama_pelanggan')
            ->orderBy('transaksi.created_at', 'desc')
            ->get();

        $amounts = [];
        foreach ($transactions as $t) {
            $amounts[] = (float) $t->total_pembayaran;
        }

        $n = count($amounts);
        if ($n === 0) {
            return ['anomalies' => [], 'summary' => []];
        }

        // Statistical calculations: Mean & StdDev
        $mean = array_sum($amounts) / $n;
        $variance = 0.0;
        foreach ($amounts as $amt) {
            $variance += pow($amt - $mean, 2);
        }
        $stdDev = sqrt($variance / max(1, $n - 1)) ?: 1.0;

        // IQR Calculation
        sort($amounts);
        $q1 = $amounts[floor($n * 0.25)] ?? $mean;
        $q3 = $amounts[floor($n * 0.75)] ?? $mean;
        $iqr = $q3 - $q1;
        $upperThresholdIQR = $q3 + (1.5 * $iqr);
        $lowerThresholdIQR = max(0, $q1 - (1.5 * $iqr));

        $flagged = [];
        $normalCount = 0;

        foreach ($transactions as $t) {
            $amt = (float) $t->total_pembayaran;
            $zScore = round(($amt - $mean) / $stdDev, 2);

            $isAnomaly = (abs($zScore) >= 2.0 || $amt > $upperThresholdIQR);

            if ($isAnomaly) {
                $flagged[] = [
                    'id' => $t->id,
                    'kode_transaksi' => $t->kode_transaksi,
                    'nama_pelanggan' => $t->nama_pelanggan,
                    'total_pembayaran' => $amt,
                    'tgl_transaksi' => $t->tgl_transaksi ?? Carbon::parse($t->created_at)->format('Y-m-d'),
                    'z_score' => $zScore,
                    'anomaly_type' => $amt > $mean ? 'HIGH_SPEND_BULK' : 'UNUSUAL_LOW',
                    'severity' => abs($zScore) > 3.0 ? 'HIGH' : 'MEDIUM',
                    'reason' => "Nilai transaksi (Rp " . number_format($amt) . ") berdeviasi {$zScore} sigma dari rata-rata (Rp " . number_format($mean) . ")."
                ];
            } else {
                $normalCount++;
            }
        }

        return [
            'total_inspected' => $n,
            'anomalies_count' => count($flagged),
            'normal_count' => $normalCount,
            'mean_spending' => round($mean, 0),
            'std_deviation' => round($stdDev, 0),
            'iqr_bounds' => [
                'q1' => round($q1, 0),
                'q3' => round($q3, 0),
                'upper_bound' => round($upperThresholdIQR, 0),
                'lower_bound' => round($lowerThresholdIQR, 0),
            ],
            'anomalies' => $flagged
        ];
    }

    /**
     * Compute Customer Churn Risk Scores using exponential inactivity decay
     */
    public function computeChurnRisk(): array
    {
        $customers = Pelanggan::all();
        $now = Carbon::now();
        $churnData = [];

        foreach ($customers as $c) {
            $lastTx = Transaksi::where('user_id', $c->id)->whereIn('status', [1, 2, 3, 4])->orderBy('created_at', 'desc')->first();

            if ($lastTx && $lastTx->created_at) {
                $daysInactive = max(1, $now->diffInDays(Carbon::parse($lastTx->created_at)));
                $totalTx = Transaksi::where('user_id', $c->id)->whereIn('status', [1, 2, 3, 4])->count();
            } else {
                $daysInactive = 60;
                $totalTx = 0;
            }

            // Churn probability: P(churn) = 1 / (1 + exp(-k * (days - baseline)))
            $k = 0.05;
            $baseline = 30; // 30 days purchase cycle
            $churnProb = round(1.0 / (1.0 + exp(-$k * ($daysInactive - $baseline))), 3);

            if ($churnProb >= 0.70) {
                $riskLevel = 'TINGGI (HIGH RISK)';
                $badge = 'badge bg-label-danger';
            } elseif ($churnProb >= 0.40) {
                $riskLevel = 'SEDANG (MEDIUM RISK)';
                $badge = 'badge bg-label-warning';
            } else {
                $riskLevel = 'RENDAH (SAFE)';
                $badge = 'badge bg-label-success';
            }

            $churnData[] = [
                'customer_id' => $c->id,
                'nama' => $c->nama,
                'days_inactive' => $daysInactive,
                'total_transactions' => $totalTx,
                'churn_probability' => $churnProb,
                'churn_percentage' => round($churnProb * 100, 1),
                'risk_level' => $riskLevel,
                'badge' => $badge
            ];
        }

        usort($churnData, fn($a, $b) => $b['churn_probability'] <=> $a['churn_probability']);

        return $churnData;
    }
}
