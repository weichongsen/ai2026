-- ============================================================
-- AI彩票预测专家 Pro Max - Supabase PostgreSQL 完整建表SQL
-- ============================================================

-- 用户表
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_vip BOOLEAN DEFAULT FALSE,
    vip_expire_at TIMESTAMPTZ DEFAULT NULL,
    free_predict_count INTEGER DEFAULT 3,
    role VARCHAR(20) DEFAULT 'user',
    avatar_url VARCHAR(500) DEFAULT '',
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 开奖数据表
CREATE TABLE IF NOT EXISTS lottery_data (
    id SERIAL PRIMARY KEY,
    lottery_type VARCHAR(10) NOT NULL,
    period VARCHAR(20) NOT NULL,
    draw_date DATE NOT NULL,
    red_balls JSONB NOT NULL,
    blue_balls JSONB NOT NULL,
    pool_amount DECIMAL(16,2) DEFAULT 0,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE(lottery_type, period)
);

CREATE INDEX idx_lottery_data_type ON lottery_data(lottery_type);
CREATE INDEX idx_lottery_data_date ON lottery_data(draw_date);
CREATE INDEX idx_lottery_data_period ON lottery_data(period);

-- 收藏表
CREATE TABLE IF NOT EXISTS collects (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    lottery_type VARCHAR(10) NOT NULL,
    numbers JSONB NOT NULL,
    source VARCHAR(20) DEFAULT 'ai_predict',
    predict_id INTEGER DEFAULT NULL,
    notes TEXT DEFAULT '',
    created_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX idx_collects_user ON collects(user_id);
CREATE INDEX idx_collects_type ON collects(lottery_type);

-- 预测日志表
CREATE TABLE IF NOT EXISTS predict_logs (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    lottery_type VARCHAR(10) NOT NULL,
    strategy VARCHAR(20) DEFAULT 'balanced',
    model_type VARCHAR(30) DEFAULT 'full',
    sim_count INTEGER DEFAULT 10000,
    custom_weights JSONB DEFAULT NULL,
    predict_result JSONB NOT NULL,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX idx_predict_logs_user ON predict_logs(user_id);
CREATE INDEX idx_predict_logs_type ON predict_logs(lottery_type);

-- VIP记录表
CREATE TABLE IF NOT EXISTS vip_records (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    action VARCHAR(20) NOT NULL,
    plan_days INTEGER DEFAULT 0,
    amount DECIMAL(10,2) DEFAULT 0,
    remark TEXT DEFAULT '',
    created_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX idx_vip_records_user ON vip_records(user_id);

-- 系统配置表
CREATE TABLE IF NOT EXISTS system_configs (
    id SERIAL PRIMARY KEY,
    config_key VARCHAR(100) UNIQUE NOT NULL,
    config_value TEXT NOT NULL,
    config_type VARCHAR(20) DEFAULT 'string',
    description TEXT DEFAULT '',
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 管理员操作日志表
CREATE TABLE IF NOT EXISTS admin_logs (
    id SERIAL PRIMARY KEY,
    admin_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    action VARCHAR(50) NOT NULL,
    target_type VARCHAR(30) DEFAULT '',
    target_id INTEGER DEFAULT 0,
    detail TEXT DEFAULT '',
    created_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX idx_admin_logs_admin ON admin_logs(admin_id);

-- 插入默认系统配置
INSERT INTO system_configs (config_key, config_value, config_type, description) VALUES
('theme_color', '#0B1020', 'string', '默认主题色'),
('animation_enabled', 'true', 'boolean', '动画开关'),
('sound_enabled', 'true', 'boolean', '音效开关'),
('free_predict_limit', '3', 'integer', '免费预测次数上限'),
('vip_monthly_price', '29.90', 'string', 'VIP月卡价格'),
('vip_yearly_price', '299.00', 'string', 'VIP年卡价格'),
('site_title', 'AI彩票模拟预测系统', 'string', '网站标题'),
('disclaimer', '本系统仅用于历史开奖数据统计分析、数据可视化、模拟摇奖娱乐，不宣传、不暗示、不保证能够精准预测未来彩票开奖结果，仅作技术研究演示。', 'string', '免责声明')
ON CONFLICT (config_key) DO NOTHING;
