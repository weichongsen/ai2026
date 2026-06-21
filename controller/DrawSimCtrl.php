<?php
/**
 * 【文件名：controller/DrawSimCtrl.php】
 * 摇奖模拟控制器
 */

class DrawSimCtrl {
    private PDO $db;
    private LotteryData $lotteryModel;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->lotteryModel = new LotteryData($db);
    }

    /**
     * 随机生成模拟摇奖号码
     */
    public function generate(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';

        if ($lotteryType === 'dlt') {
            $frontNumbers = $this->generateUniqueNumbers(DLT_FRONT_MIN, DLT_FRONT_MAX, DLT_FRONT_COUNT);
            $backNumbers  = $this->generateUniqueNumbers(DLT_BACK_MIN, DLT_BACK_MAX, DLT_BACK_COUNT);
        } else {
            $frontNumbers = $this->generateUniqueNumbers(SSQ_RED_MIN, SSQ_RED_MAX, SSQ_RED_COUNT);
            $backNumbers  = $this->generateUniqueNumbers(SSQ_BLUE_MIN, SSQ_BLUE_MAX, SSQ_BLUE_COUNT);
        }

        echo json_encode([
            'code' => 0,
            'data' => [
                'front_numbers' => $frontNumbers,
                'back_numbers'  => $backNumbers,
                'lottery_type'  => $lotteryType,
            ],
        ]);
    }

    /**
     * 按频率加权模拟
     */
    public function weightedGenerate(): void {
        header('Content-Type: application/json');

        $lotteryType = $_GET['lottery_type'] ?? 'ssq';
        $historyData = $this->lotteryModel->getRecent($lotteryType, 100);

        if ($lotteryType === 'dlt') {
            $frontMax = DLT_FRONT_MAX;
            $frontCount = DLT_FRONT_COUNT;
            $backMax = DLT_BACK_MAX;
            $backCount = DLT_BACK_COUNT;
        } else {
            $frontMax = SSQ_RED_MAX;
            $frontCount = SSQ_RED_COUNT;
            $backMax = SSQ_BLUE_MAX;
            $backCount = SSQ_BLUE_COUNT;
        }

        // 加权前区
        $frontFreq = array_fill(0, $frontMax + 1, 1);
        foreach ($historyData as $row) {
            foreach ($row['red_balls'] ?? [] as $b) {
                $frontFreq[(int)$b]++;
            }
        }

        $frontNumbers = $this->weightedRandomPick($frontFreq, $frontCount, $frontMax);

        // 加权后区
        $backFreq = array_fill(0, $backMax + 1, 1);
        foreach ($historyData as $row) {
            foreach ($row['blue_balls'] ?? [] as $b) {
                $backFreq[(int)$b]++;
            }
        }
        $backNumbers = $this->weightedRandomPick($backFreq, $backCount, $backMax);

        echo json_encode([
            'code' => 0,
            'data' => [
                'front_numbers' => $frontNumbers,
                'back_numbers'  => $backNumbers,
                'lottery_type'  => $lotteryType,
            ],
        ]);
    }

    private function generateUniqueNumbers(int $min, int $max, int $count): array {
        $nums = range($min, $max);
        shuffle($nums);
        $result = array_slice($nums, 0, $count);
        sort($result);
        return $result;
    }

    private function weightedRandomPick(array $weights, int $count, int $maxNum): array {
        $result = [];
        $used = [];
        while (count($result) < $count) {
            $total = 0;
            for ($i = 1; $i <= $maxNum; $i++) {
                if (isset($used[$i])) continue;
                $total += $weights[$i];
            }
            if ($total <= 0) break;
            $r = rand(1, max($total, 1));
            $cum = 0;
            for ($i = 1; $i <= $maxNum; $i++) {
                if (isset($used[$i])) continue;
                $cum += $weights[$i];
                if ($cum >= $r) {
                    $result[] = $i;
                    $used[$i] = true;
                    break;
                }
            }
        }
        sort($result);
        return $result;
    }
}
