CREATE DATABASE IF NOT EXISTS meridian_exchange;
USE meridian_exchange;

-- Members table for the Member Access section
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    member_class ENUM('Founding Partner', 'Investor', 'Entrepreneur', 'Professional', 'Researcher', 'Student/Fellow') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Content/Divisions table (optional, but good for dynamic landing pages)
CREATE TABLE IF NOT EXISTS divisions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) UNIQUE NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed divisions
INSERT IGNORE INTO divisions (slug, title, description, icon) VALUES
('capital', 'Meridian Capital', 'Investment vehicles · Startup funding · SME growth capital · Ethical & impact investing', 'gem'),
('knowledge', 'Meridian Knowledge', 'Research & analytics · Education programs · Skills-to-income pipelines · Innovation labs', 'book-open'),
('enterprise', 'Meridian Enterprise', 'Entrepreneur incubation · Cooperative business models · Market access · Supply-chain integration', 'factory'),
('digital', 'Meridian Digital', 'Fintech tools · Learning platforms · Data & AI systems · Member dashboards', 'binary'),
('impact', 'Meridian Impact', 'Youth empowerment · Science & education · Community wealth · Policy alignment', 'sun');

-- Add role column to members (if not exists)
ALTER TABLE members ADD COLUMN IF NOT EXISTS role ENUM('member', 'admin') NOT NULL DEFAULT 'member';

-- Deals table
CREATE TABLE IF NOT EXISTS deals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    division_slug VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    summary TEXT,
    target_raise VARCHAR(100),
    region VARCHAR(100),
    status ENUM('active', 'closed') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Submissions table
CREATE TABLE IF NOT EXISTS submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    division_slug VARCHAR(50) NOT NULL,
    project_name VARCHAR(255) NOT NULL,
    summary TEXT,
    region VARCHAR(100),
    link VARCHAR(500),
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id)
);

-- Notifications table
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT DEFAULT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT,
    type ENUM('info', 'deal', 'alert', 'submission') NOT NULL DEFAULT 'info',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Leads table for prospectus requests
CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    organization VARCHAR(255) DEFAULT NULL,
    interest VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Skills table for Skillswap module
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(100) NOT NULL,
    icon VARCHAR(50) DEFAULT 'sparkles',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed some skills
INSERT IGNORE INTO skills (name, category, icon) VALUES
('UI/UX Design', 'Design', 'palette'),
('Python Programming', 'Development', 'code-2'),
('Digital Marketing', 'Business', 'trending-up'),
('Data Analysis', 'Data', 'binary'),
('Public Speaking', 'Communication', 'mic'),
('Financial Modeling', 'Finance', 'pie-chart'),
('Strategic Planning', 'Management', 'target'),
('AI & Machine Learning', 'Technology', 'cpu');

-- Add missing columns to divisions
ALTER TABLE divisions ADD COLUMN IF NOT EXISTS hero_tagline VARCHAR(255) DEFAULT NULL;
ALTER TABLE divisions ADD COLUMN IF NOT EXISTS content_json TEXT DEFAULT NULL;
