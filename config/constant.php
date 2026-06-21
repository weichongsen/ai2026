<?php
/**
 * 【文件名：config/constant.php】
 * 全局常量：AI权重、彩种区间、VIP规则、主题色
 */

// ========== 主题配色 ==========
define('COLOR_AI_BLUE',     '#00F5FF');
define('COLOR_TECH_PURPLE', '#6E00FF');
define('COLOR_NEON_GREEN',  '#00FF9D');
define('COLOR_ALERT_RED',   '#FF4D6D');
define('COLOR_DEEP_SPACE',  '#0B1020');
define('COLOR_DARK_CARD',   '#0D1424');
define('COLOR_BORDER',      '#1A2A4A');
define('COLOR_TEXT_PRIMARY','#E0F7FA');
define('COLOR_TEXT_SECONDARY','#8899AA');

// ========== 彩种区间 ==========
define('DLT_FRONT_MIN', 1);
define('DLT_FRONT_MAX', 35);
define('DLT_FRONT_COUNT', 5);
define('DLT_BACK_MIN', 1);
define('DLT_BACK_MAX', 12);
define('DLT_BACK_COUNT', 2);

define('SSQ_RED_MIN', 1);
define('SSQ_RED_MAX', 33);
define('SSQ_RED_COUNT', 6);
define('SSQ_BLUE_MIN', 1);
define('SSQ_BLUE_MAX', 16);
define('SSQ_BLUE_COUNT', 1);

// ========== AI预测默认权重 ==========
define('WEIGHT_HOT',        0.20);
define('WEIGHT_COLD',       0.10);
define('WEIGHT_MISSING',    0.20);
define('WEIGHT_CONSECUTIVE',0.10);
define('WEIGHT_MARKOV',     0.20);
define('WEIGHT_MONTECARLO', 0.15);
define('WEIGHT_BAYESIAN',   0.05);

// ========== VIP规则 ==========
define('FREE_PREDICT_LIMIT', 3);
define('VIP_MONTHLY_PRICE', 29.90);
define('VIP_YEARLY_PRICE', 299.00);

// ========== 策略权重映射 ==========
define('STRATEGY_WEIGHTS', serialize([
    'steady' => [
        'hot' => 0.30, 'cold' => 0.05, 'missing' => 0.15,
        'consecutive' => 0.10, 'markov' => 0.20,
        'montecarlo' => 0.15, 'bayesian' => 0.05,
    ],
    'balanced' => [
        'hot' => 0.20, 'cold' => 0.10, 'missing' => 0.20,
        'consecutive' => 0.10, 'markov' => 0.20,
        'montecarlo' => 0.15, 'bayesian' => 0.05,
    ],
    'aggressive' => [
        'hot' => 0.10, 'cold' => 0.10, 'missing' => 0.25,
        'consecutive' => 0.05, 'markov' => 0.30,
        'montecarlo' => 0.15, 'bayesian' => 0.05,
    ],
    'extreme' => [
        'hot' => 0.05, 'cold' => 0.15, 'missing' => 0.30,
        'consecutive' => 0.00, 'markov' => 0.25,
        'montecarlo' => 0.20, 'bayesian' => 0.05,
    ],
]));

// ========== SSR评级阈值 ==========
define('RATING_THRESHOLDS', serialize([
    'SSS' => 95, 'SS' => 88, 'S' => 80, 'A' => 65, 'B' => 50,
]));
