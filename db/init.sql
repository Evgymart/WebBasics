-- Initialize database schema

CREATE TABLE IF NOT EXISTS students (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    grade INTEGER NOT NULL,
    gpa DECIMAL(3,2) NOT NULL
);

-- Insert sample data
INSERT INTO students (name, grade, gpa) VALUES
    ('Alice Johnson', 9, 3.85),
    ('Bob Smith', 10, 3.20),
    ('Carol Williams', 11, 3.95),
    ('David Brown', 9, 2.80),
    ('Eve Davis', 12, 4.00),
    ('Frank Miller', 10, 3.45),
    ('Grace Wilson', 11, 3.70),
    ('Henry Taylor', 12, 2.90);
