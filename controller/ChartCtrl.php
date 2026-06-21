<?php
/**
 * 【文件名：controller/ChartCtrl.php】
 * ECharts图表数据接口控制器
 */

class ChartCtrl {
    private PDO $db;
    private LotteryData $lotteryModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->lotteryModel = new LotteryData($db);
    }

    /**
     * 频率热力图数据
     */
    public function frequencyData(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $historyData = $this->lotteryModel->getRecent($lotteryType, 200);

        $frontMax = ($lotteryType === 'ssq') ? SSQ_RED_MAX : DLT_FRONT_MAX;
        $frontFreq = array_fill(0, $frontMax + 1, 0);

        foreach ($historyData as $row) {
            foreach ($row['red_balls'] ?? [] as $b) {
                $frontFreq[(int)$b]++;
            }
        }

        $categories = [];
        $values = [];
        for ($i = 1; $i <= $frontMax; $i++) {
            $categories[] = (string)$i;
            $values[] = $frontFreq[$i];
        }

        echo json_encode([
            'code' => 0,
            'data' => [
                'categories' => $categories,
                'values'     => $values,
                'type'       => $lotteryType,
                'total'      => count($historyData),
            ],
        ]);
    }

    /**
     * 和值走势数据
     */
    public function sumTrend(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $historyData = $this->lotteryModel->getRecent($lotteryType, 100);

        $periods = [];
        $sums = [];
        foreach (array_reverse($historyData) as $row) {
            $periods[] = $row['period'] ?? '';
            $sums[] = array_sum($row['red_balls'] ?? []);
        }

        echo json_encode([
            'code' => 0,
            'data' => [
                'periods' => $periods,
                'sums'    => $sums,
            ],
        ]);
    }

    /**
     * 奇偶比走势
     */
    public function oddEvenTrend(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $historyData = $this->lotteryModel->getRecent($lotteryType, 100);

        $periods = [];
        $oddCounts = [];
        $evenCounts = [];

        foreach (array_reverse($historyData) as $row) {
            $periods[] = $row['period'] ?? '';
            $odd = 0;
            $even = 0;
            foreach ($row['red_balls'] ?? [] as $b) {
                if ($b % 2 === 0) $even++;
                else $odd++;
            }
            $oddCounts[] = $odd;
            $evenCounts[] = $even;
        }

        echo json_encode([
            'code' => 0,
            'data' => [
                'periods'    => $periods,
                'odd_counts' => $oddCounts,
                'even_counts'=> $evenCounts,
            ],
        ]);
    }

    /**
     * 冷热号分布
     */
    public function hotColdDistribution(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $historyData = $this->lotteryModel->getRecent($lotteryType, 200);

        $frontMax = ($lotteryType === 'ssq') ? SSQ_RED_MAX : DLT_FRONT_MAX;
        $freq = array_fill(0, $frontMax + 1, 0);
        foreach ($historyData as $row) {
            foreach ($row['red_balls'] ?? [] as $b) {
                $freq[(int)$b]++;
            }
        }

        $avg = array_sum($freq) / max($frontMax, 1);
        $hot = [];
        $cold = [];
        $warm = [];
        for ($i = 1; $i <= $frontMax; $i++) {
            if ($freq[$i] > $avg * 1.2) {
                $hot[] = ['name' => (string)$i, 'value' => $freq[$i]];
            } elseif ($freq[$i] < $avg * 0.8) {
                $cold[] = ['name' => (string)$i, 'value' => $freq[$i]];
            } else {
                $warm[] = ['name' => (string)$i, 'value' => $freq[$i]];
            }
        }

        echo json_encode([
            'code' => 0,
            'data' => ['hot' => $hot, 'cold' => $cold, 'warm' => $warm, 'avg' => round($avg, 1)],
        ]);
    }

    /**
     * AI评分走势
     */
    public function scoringTrend(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $historyData = $this->lotteryModel->getRecent($lotteryType, 100);

        $trend = [];
        foreach (array_reverse($historyData) as $row) {
            $balls = $row['red_balls'] ?? [];
            if (empty($balls)) continue;
            $frontMax = ($lotteryType === 'ssq') ? SSQ_RED_MAX : DLT_FRONT_MAX;
            $freqSample = array_fill(0, $frontMax + 1, 0);
            foreach ($balls as $b) $freqSample[(int)$b] = 1;
            $score = count($balls) / max($frontMax, 1) * 100;
            $trend[] = [
                'period' => $row['period'],
                'score'  => round($score, 1),
            ];
        }

        echo json_encode(['code' => 0, 'data' => $trend]);
    }
}
