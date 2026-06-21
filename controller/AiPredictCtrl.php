<?php
/**
 * 【文件名：controller/AiPredictCtrl.php】
 * AI预测全算法控制器 - 核心引擎PHP实现
 */

class AiPredictCtrl {
    private PDO $db;
    private LotteryData $lotteryModel;
    private PredictLog $predictLogModel;
    private User $userModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->lotteryModel     = new LotteryData($db);
        $this->predictLogModel  = new PredictLog($db);
        $this->userModel        = new User($db);
    }

    /**
     * AI预测主接口
     */
    public function predict(): void {
        header('Content-Type: application/json');
        requireLogin();

        $userId      = getCurrentUserId();
        $lotteryType = $_POST['lottery_type'] ?? 'ssq';
        $strategy    = $_POST['strategy']     ?? 'balanced';
        $simCount    = (int)($_POST['sim_count'] ?? 10000);
        $groupCount  = (int)($_POST['group_count'] ?? 1);
        $modelType   = $_POST['model_type']   ?? 'full';

        // 权限校验
        if (!$this->userModel->checkVipValid($userId)) {
            if ($groupCount > 1) {
                echo json_encode(['code' => 403, 'message' => '多组预测需要VIP，请开通VIP']);
                return;
            }
            $freeCount = $this->userModel->getFreePredictCount($userId);
            if ($freeCount <= 0) {
                echo json_encode(['code' => 403, 'message' => '免费预测次数已用完，请开通VIP']);
                return;
            }
            $this->userModel->decrementFreePredict($userId);
        }

        // 获取权重
        $weights = $this->getWeights($strategy);

        // 获取历史数据
        $historyData = $this->lotteryModel->getRecent($lotteryType, 200);

        // 执行AI预测
        $results = [];
        for ($g = 0; $g < $groupCount; $g++) {
            $results[] = $this->runAiPrediction($lotteryType, $historyData, $weights, $simCount, $modelType);
        }

        // 记录预测日志
        $logId = $this->predictLogModel->create(
            $userId, $lotteryType, $strategy, $modelType, $simCount,
            $strategy === 'custom' ? $weights : null,
            ['groups' => $results, 'count' => count($results)]
        );

        $freeCount = $this->userModel->getFreePredictCount($userId);

        echo json_encode([
            'code' => 0,
            'data' => [
                'results'    => $results,
                'log_id'     => $logId,
                'free_count' => $freeCount,
            ],
        ]);
    }

    /**
     * 获取策略权重
     */
    private function getWeights(string $strategy): array {
        $strategyWeights = unserialize(STRATEGY_WEIGHTS);
        return $strategyWeights[$strategy] ?? $strategyWeights['balanced'];
    }

    /**
     * 执行AI预测核心算法
     */
    private function runAiPrediction(string $type, array $history, array $weights, int $simCount, string $modelType): array {
        $frontCount = ($type === 'ssq') ? SSQ_RED_COUNT  : DLT_FRONT_COUNT;
        $frontMax   = ($type === 'ssq') ? SSQ_RED_MAX    : DLT_FRONT_MAX;
        $backCount  = ($type === 'ssq') ? SSQ_BLUE_COUNT : DLT_BACK_COUNT;
        $backMax    = ($type === 'ssq') ? SSQ_BLUE_MAX   : DLT_BACK_MAX;

        // 统计前区频率
        $frontFreq = $this->calcFrequency($history, 'red_balls', $frontMax);

        // 计算冷热号
        $hotScore = $this->calcHotScore($frontFreq);
        $coldScore = $this->calcColdScore($frontFreq);

        // 遗漏分析
        $missingScore = $this->calcMissingScore($frontFreq, $frontMax);

        // 蒙特卡洛模拟
        $monteCarloSet = [];
        if (in_array($modelType, ['full', 'montecarlo'])) {
            $monteCarloSet = $this->monteCarloSimulation($simCount, $frontCount, $frontMax);
        }

        // 马尔可夫链
        $markovScore = [];
        if (in_array($modelType, ['full', 'markov']) && count($history) >= 2) {
            $markovScore = $this->markovChainPredict($history, 'red_balls', $frontMax);
        }

        // 连号分析
        $consecutiveScore = $this->calcConsecutiveScore($history, 'red_balls', $frontMax);

        // 贝叶斯
        $bayesianScore = $this->bayesianProbability($frontFreq, $frontMax);

        // 综合评分
        $frontScore = [];
        for ($i = 1; $i <= $frontMax; $i++) {
            $score = 0;
            $score += ($hotScore[$i] ?? 0) * ($weights['hot'] ?? WEIGHT_HOT);
            $score += ($coldScore[$i] ?? 0) * ($weights['cold'] ?? WEIGHT_COLD);
            $score += ($missingScore[$i] ?? 0) * ($weights['missing'] ?? WEIGHT_MISSING);
            $score += ($consecutiveScore[$i] ?? 0) * ($weights['consecutive'] ?? WEIGHT_CONSECUTIVE);
            $score += ($markovScore[$i] ?? 0) * ($weights['markov'] ?? WEIGHT_MARKOV);
            $score += ($bayesianScore[$i] ?? 0) * ($weights['bayesian'] ?? WEIGHT_BAYESIAN);
            $frontScore[$i] = round($score, 4);
        }

        // 排序取号
        arsort($frontScore);
        $topNumbers = array_slice(array_keys($frontScore), 0, $frontCount, true);
        sort($topNumbers);

        // 后区简单频率加权
        $backFreq = $this->calcFrequency($history, 'blue_balls', $backMax);
        arsort($backFreq);
        $backNumbers = array_slice(array_keys($backFreq), 0, $backCount, true);
        sort($backNumbers);

        // 评级计算
        $avgScore = count($topNumbers) > 0 ? array_sum(array_intersect_key($frontScore, array_flip($topNumbers))) / count($topNumbers) * 100 : 0;
        $rating = $this->calcRating(min($avgScore, 100));

        return [
            'front_numbers'  => $topNumbers,
            'back_numbers'   => $backNumbers,
            'score'          => round(min($avgScore, 100), 2),
            'rating'         => $rating,
            'front_freq'     => $frontFreq,
            'back_freq'      => $backFreq,
            'montecarlo_ref' => $monteCarloSet,
        ];
    }

    /**
     * 统计频率
     */
    private function calcFrequency(array $history, string $field, int $maxNum): array {
        $freq = array_fill(0, $maxNum + 1, 0);
        foreach ($history as $row) {
            $balls = $row[$field] ?? [];
            foreach ($balls as $b) {
                $b = (int)$b;
                if ($b >= 1 && $b <= $maxNum) {
                    $freq[$b]++;
                }
            }
        }
        return $freq;
    }

    /**
     * 热号得分 (归一化)
     */
    private function calcHotScore(array $freq): array {
        $max = max($freq) ?: 1;
        $score = [];
        $total = count($freq) - 1;
        for ($i = 1; $i <= $total; $i++) {
            $score[$i] = round($freq[$i] / $max, 4);
        }
        return $score;
    }

    /**
     * 冷号得分 (反向归一化)
     */
    private function calcColdScore(array $freq): array {
        $max = max($freq) ?: 1;
        $score = [];
        $total = count($freq) - 1;
        for ($i = 1; $i <= $total; $i++) {
            $score[$i] = round(1 - ($freq[$i] / $max), 4);
        }
        return $score;
    }

    /**
     * 遗漏得分
     */
    private function calcMissingScore(array $freq, int $maxNum): array {
        $score = [];
        for ($i = 1; $i <= $maxNum; $i++) {
            $score[$i] = $freq[$i] < 3 ? 1.0 : round(1 / ($freq[$i] + 1), 4);
        }
        return $score;
    }

    /**
     * 连号得分
     */
    private function calcConsecutiveScore(array $history, string $field, int $maxNum): array {
        $consecFreq = array_fill(0, $maxNum + 1, 0);
        foreach ($history as $row) {
            $balls = $row[$field] ?? [];
            sort($balls);
            for ($i = 0; $i < count($balls) - 1; $i++) {
                if ((int)$balls[$i + 1] === (int)$balls[$i] + 1) {
                    $consecFreq[(int)$balls[$i]]++;
                    $consecFreq[(int)$balls[$i + 1]]++;
                }
            }
        }
        $max = max($consecFreq) ?: 1;
        $score = [];
        for ($i = 1; $i <= $maxNum; $i++) {
            $score[$i] = round($consecFreq[$i] / $max, 4);
        }
        return $score;
    }

    /**
     * 蒙特卡洛模拟
     */
    private function monteCarloSimulation(int $simCount, int $pickCount, int $maxNum): array {
        $counter = array_fill(0, $maxNum + 1, 0);
        for ($s = 0; $s < $simCount; $s++) {
            $nums = [];
            while (count($nums) < $pickCount) {
                $r = rand(1, $maxNum);
                $nums[$r] = true;
            }
            foreach (array_keys($nums) as $n) {
                $counter[$n]++;
            }
        }
        $total = $simCount * $pickCount;
        $prob = [];
        for ($i = 1; $i <= $maxNum; $i++) {
            $prob[$i] = round($counter[$i] / max($total, 1), 4);
        }
        return $prob;
    }

    /**
     * 马尔可夫链预测
     */
    private function markovChainPredict(array $history, string $field, int $maxNum): array {
        $transMatrix = [];
        for ($i = 1; $i <= $maxNum; $i++) {
            $transMatrix[$i] = array_fill(0, $maxNum + 1, 0.01);
        }

        for ($h = 1; $h < count($history); $h++) {
            $prev = $history[$h - 1][$field] ?? [];
            $curr = $history[$h][$field] ?? [];
            foreach ($prev as $p) {
                $p = (int)$p;
                foreach ($curr as $c) {
                    $c = (int)$c;
                    if ($p >= 1 && $p <= $maxNum && $c >= 1 && $c <= $maxNum) {
                        $transMatrix[$p][$c] += 1;
                    }
                }
            }
        }

        $lastDraw = $history[0][$field] ?? [];
        $steadyState = array_fill(0, $maxNum + 1, 0);
        foreach ($lastDraw as $p) {
            $p = (int)$p;
            if ($p < 1 || $p > $maxNum) continue;
            $rowSum = array_sum($transMatrix[$p]) ?: 1;
            for ($c = 1; $c <= $maxNum; $c++) {
                $steadyState[$c] += $transMatrix[$p][$c] / $rowSum;
            }
        }

        $total = array_sum(array_slice($steadyState, 1)) ?: 1;
        $score = [];
        for ($i = 1; $i <= $maxNum; $i++) {
            $score[$i] = round($steadyState[$i] / $total, 4);
        }
        return $score;
    }

    /**
     * 贝叶斯概率
     */
    private function bayesianProbability(array $freq, int $maxNum): array {
        $totalDraws = count($freq) > 1 ? max($freq) : 1;
        $score = [];
        for ($i = 1; $i <= $maxNum; $i++) {
            $alpha = 1;
            $beta  = max(1, $totalDraws - $freq[$i]);
            $score[$i] = round(($freq[$i] + $alpha) / ($totalDraws + $alpha + $beta), 4);
        }
        return $score;
    }

    /**
     * 评级
     */
    private function calcRating(float $score): string {
        $thresholds = unserialize(RATING_THRESHOLDS);
        foreach ($thresholds as $rating => $threshold) {
            if ($score >= $threshold) return $rating;
        }
        return 'C';
    }

    /**
     * AI全维度分析
     */
    public function fullAnalysis(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $filter      = $_GET['filter']      ?? 'all';
        $historyData = $this->lotteryModel->getRecent($lotteryType, 200);

        if (empty($historyData)) {
            echo json_encode(['code' => 0, 'data' => ['message' => '暂无开奖数据']]);
            return;
        }

        $frontMax = ($lotteryType === 'ssq') ? SSQ_RED_MAX : DLT_FRONT_MAX;
        $frontFreq = $this->calcFrequency($historyData, 'red_balls', $frontMax);

        // 热号Top
        arsort($frontFreq);
        $hotNumbers = array_slice(array_keys($frontFreq), 0, 10);

        // 冷号Top
        asort($frontFreq);
        $coldNumbers = array_slice(array_keys($frontFreq), 0, 10);

        // 和值统计
        $sumValues = [];
        foreach ($historyData as $row) {
            $sumValues[] = array_sum($row['red_balls'] ?? []);
        }

        // 奇偶统计
        $oddEvenStats = ['odd' => 0, 'even' => 0];
        foreach ($historyData as $row) {
            foreach ($row['red_balls'] ?? [] as $b) {
                if ($b % 2 === 0) $oddEvenStats['even']++;
                else $oddEvenStats['odd']++;
            }
        }

        // AC值
        $acValues = [];
        foreach ($historyData as $row) {
            $balls = $row['red_balls'] ?? [];
            sort($balls);
            $diffs = [];
            for ($i = 0; $i < count($balls); $i++) {
                for ($j = $i + 1; $j < count($balls); $j++) {
                    $diffs[$balls[$j] - $balls[$i]] = true;
                }
            }
            $acValues[] = count($diffs) - (count($balls) - 1);
        }

        // 跨度
        $spans = [];
        foreach ($historyData as $row) {
            $balls = $row['red_balls'] ?? [];
            if (count($balls) >= 2) {
                $spans[] = max($balls) - min($balls);
            }
        }

        echo json_encode([
            'code' => 0,
            'data' => [
                'hot_numbers'    => $hotNumbers,
                'cold_numbers'   => $coldNumbers,
                'front_freq'     => $frontFreq,
                'sum_avg'        => count($sumValues) > 0 ? round(array_sum($sumValues) / count($sumValues), 1) : 0,
                'odd_even_ratio' => $oddEvenStats,
                'ac_avg'         => count($acValues) > 0 ? round(array_sum($acValues) / count($acValues), 2) : 0,
                'span_avg'       => count($spans) > 0 ? round(array_sum($spans) / count($spans), 1) : 0,
                'total_draws'    => count($historyData),
            ],
        ]);
    }

    /**
     * AI评分
     */
    public function scoring(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $historyData = $this->lotteryModel->getRecent($lotteryType, 200);

        if (empty($historyData)) {
            echo json_encode(['code' => 0, 'data' => []]);
            return;
        }

        $frontMax = ($lotteryType === 'ssq') ? SSQ_RED_MAX : DLT_FRONT_MAX;
        $frontFreq = $this->calcFrequency($historyData, 'red_balls', $frontMax);
        $maxFreq = max($frontFreq) ?: 1;

        $scoring = [];
        for ($i = 1; $i <= $frontMax; $i++) {
            $scoring[] = [
                'number' => $i,
                'freq'   => $frontFreq[$i],
                'score'  => round($frontFreq[$i] / $maxFreq * 100, 1),
                'rating' => $this->calcRating($frontFreq[$i] / max($maxFreq, 1) * 100),
            ];
        }

        echo json_encode(['code' => 0, 'data' => $scoring]);
    }
}
