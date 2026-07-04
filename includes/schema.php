<?php

/**
 * Idempotent schema initializer for local/dev environments.
 * Keeps the database aligned with what the PHP pages expect.
 */

function schema_has_table(PDO $db, string $table): bool
{
    $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?");
    $stmt->execute([$table]);
    return (int) $stmt->fetchColumn() > 0;
}

function schema_has_column(PDO $db, string $table, string $column): bool
{
    $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?");
    $stmt->execute([$table, $column]);
    return (int) $stmt->fetchColumn() > 0;
}

function schema_add_column(PDO $db, string $table, string $column, string $definition): void
{
    if (schema_has_column($db, $table, $column)) {
        return;
    }

    $db->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
}

function ensure_schema(): void
{
    $db = db();

    // Core tables
    $db->exec("CREATE TABLE IF NOT EXISTS members (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        member_class ENUM('Founding Partner','Investor','Entrepreneur','Professional','Researcher','Student/Fellow') NOT NULL,
        phone VARCHAR(50) DEFAULT NULL,
        role ENUM('member','admin') DEFAULT 'member',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    schema_add_column($db, 'members', 'membership_tier', "ENUM('Explorer','Builder','Partner') NOT NULL DEFAULT 'Explorer'");

    $db->exec("CREATE TABLE IF NOT EXISTS member_wallets (
        member_id INT NOT NULL,
        balance DECIMAL(15,2) DEFAULT 0.00,
        last_transaction_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (member_id),
        CONSTRAINT member_wallets_fk_member FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        member_id INT NOT NULL,
        amount DECIMAL(15,2) NOT NULL,
        type ENUM('earn','spend') NOT NULL,
        description VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_transactions_member (member_id),
        CONSTRAINT transactions_fk_member FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS divisions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        slug VARCHAR(50) NOT NULL UNIQUE,
        title VARCHAR(100) NOT NULL,
        hero_tagline VARCHAR(255) DEFAULT NULL,
        description TEXT DEFAULT NULL,
        content_json TEXT DEFAULT NULL,
        icon VARCHAR(50) DEFAULT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS deals (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        division_slug VARCHAR(50) NOT NULL,
        summary TEXT DEFAULT NULL,
        target_raise VARCHAR(100) DEFAULT NULL,
        region VARCHAR(100) DEFAULT NULL,
        status ENUM('active','closed','completed') DEFAULT 'active',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS submissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        member_id INT NOT NULL,
        division_slug VARCHAR(50) NOT NULL,
        project_name VARCHAR(255) NOT NULL,
        summary TEXT DEFAULT NULL,
        region VARCHAR(100) DEFAULT NULL,
        link VARCHAR(500) DEFAULT NULL,
        status ENUM('pending','reviewing','approved','rejected') DEFAULT 'pending',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_submissions_member (member_id),
        CONSTRAINT submissions_fk_member FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS notifications (
        id INT AUTO_INCREMENT PRIMARY KEY,
        member_id INT DEFAULT NULL,
        title VARCHAR(255) NOT NULL,
        message TEXT DEFAULT NULL,
        type ENUM('info','deal','submission','alert') DEFAULT 'info',
        is_read TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_notifications_member (member_id),
        CONSTRAINT notifications_fk_member FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS leads (
        id INT AUTO_INCREMENT PRIMARY KEY,
        full_name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        organization VARCHAR(255) DEFAULT NULL,
        interest VARCHAR(100) DEFAULT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    // Skillswap
    $db->exec("CREATE TABLE IF NOT EXISTS skills (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        category VARCHAR(100) NOT NULL,
        icon VARCHAR(50) DEFAULT 'sparkles',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS member_skills (
        id INT AUTO_INCREMENT PRIMARY KEY,
        member_id INT NOT NULL,
        skill_id INT NOT NULL,
        type ENUM('teach','learn') NOT NULL,
        proficiency ENUM('beginner','intermediate','expert') DEFAULT 'intermediate',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_member_skill_type (member_id, skill_id, type),
        KEY idx_member_skills_skill (skill_id),
        CONSTRAINT member_skills_fk_member FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
        CONSTRAINT member_skills_fk_skill FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS swap_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        requester_id INT NOT NULL,
        receiver_id INT NOT NULL,
        skill_offered_id INT NOT NULL,
        skill_wanted_id INT NOT NULL,
        status ENUM('pending','accepted','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
        message TEXT DEFAULT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_swap_requester (requester_id),
        KEY idx_swap_receiver (receiver_id),
        CONSTRAINT swap_requests_fk_requester FOREIGN KEY (requester_id) REFERENCES members(id) ON DELETE CASCADE,
        CONSTRAINT swap_requests_fk_receiver FOREIGN KEY (receiver_id) REFERENCES members(id) ON DELETE CASCADE,
        CONSTRAINT swap_requests_fk_offered FOREIGN KEY (skill_offered_id) REFERENCES skills(id),
        CONSTRAINT swap_requests_fk_wanted FOREIGN KEY (skill_wanted_id) REFERENCES skills(id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    // Governance
    $db->exec("CREATE TABLE IF NOT EXISTS proposals (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        category ENUM('grant','policy','infrastructure','community') DEFAULT 'community',
        min_credits_to_vote DECIMAL(10,2) DEFAULT 10.00,
        status ENUM('open','passed','rejected','implemented') DEFAULT 'open',
        ends_at TIMESTAMP NULL DEFAULT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS votes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        proposal_id INT NOT NULL,
        member_id INT NOT NULL,
        weight DECIMAL(15,2) NOT NULL,
        voted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_votes_proposal (proposal_id),
        KEY idx_votes_member (member_id),
        CONSTRAINT votes_fk_proposal FOREIGN KEY (proposal_id) REFERENCES proposals(id) ON DELETE CASCADE,
        CONSTRAINT votes_fk_member FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    // Knowledge resources
    $db->exec("CREATE TABLE IF NOT EXISTS resources (
        id INT AUTO_INCREMENT PRIMARY KEY,
        division_slug VARCHAR(50) NOT NULL,
        title VARCHAR(255) NOT NULL,
        summary TEXT DEFAULT NULL,
        file_path VARCHAR(500) DEFAULT NULL,
        credit_cost DECIMAL(10,2) DEFAULT 0.00,
        min_member_class ENUM('Founding Partner','Investor','Entrepreneur','Professional','Researcher','Student/Fellow') DEFAULT 'Professional',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    $db->exec("CREATE TABLE IF NOT EXISTS resource_unlocks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        resource_id INT NOT NULL,
        member_id INT NOT NULL,
        unlocked_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uniq_resource_member (resource_id, member_id),
        KEY idx_unlocks_member (member_id),
        CONSTRAINT resource_unlocks_fk_resource FOREIGN KEY (resource_id) REFERENCES resources(id) ON DELETE CASCADE,
        CONSTRAINT resource_unlocks_fk_member FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    // Recommendations
    $db->exec("CREATE TABLE IF NOT EXISTS recommendations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        member_id INT NOT NULL,
        type ENUM('peer','project','deal') NOT NULL,
        target_id INT NOT NULL,
        reason VARCHAR(255) DEFAULT NULL,
        is_dismissed TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        KEY idx_recommendations_member (member_id),
        CONSTRAINT recommendations_fk_member FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

    // Seed baseline data if empty
    $db->exec("INSERT IGNORE INTO divisions (slug, title, description, icon, hero_tagline) VALUES
        ('capital', 'PearlX Capital', 'Investment vehicles · Startup funding · SME growth capital · Ethical & impact investing', 'gem', 'Capital aligned to outcomes.'),
        ('knowledge', 'PearlX Knowledge', 'Research & analytics · Education programs · Skills-to-income pipelines · Innovation labs', 'book-open', 'Knowledge that compounds.'),
        ('enterprise', 'PearlX Enterprise', 'Entrepreneur incubation · Cooperative business models · Market access · Supply-chain integration', 'factory', 'Build durable enterprises.'),
        ('digital', 'PearlX Digital', 'Fintech tools · Learning platforms · Data & AI systems · Member dashboards', 'binary', 'Systems that scale trust.'),
        ('impact', 'PearlX Impact', 'Youth empowerment · Science & education · Community wealth · Policy alignment', 'sun', 'Impact you can verify.')
    ");

    $db->exec("INSERT IGNORE INTO skills (name, category, icon) VALUES
        ('UI/UX Design', 'Design', 'palette'),
        ('Python Programming', 'Development', 'code-2'),
        ('Digital Marketing', 'Business', 'trending-up'),
        ('Data Analysis', 'Data', 'binary'),
        ('Public Speaking', 'Communication', 'mic'),
        ('Financial Modeling', 'Finance', 'pie-chart'),
        ('Strategic Planning', 'Management', 'target'),
        ('AI & Machine Learning', 'Technology', 'cpu')
    ");
}

function ensure_wallet_row(int $memberId): void
{
    $db = db();
    $stmt = $db->prepare("INSERT IGNORE INTO member_wallets (member_id, balance) VALUES (?, 0.00)");
    $stmt->execute([$memberId]);
}

