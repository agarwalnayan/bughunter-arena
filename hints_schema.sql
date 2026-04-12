-- Add hint system tables to existing database

-- Table to store hints for each challenge
CREATE TABLE IF NOT EXISTS challenge_hints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    challenge_id INT NOT NULL,
    hint_level INT NOT NULL, -- 1, 2, or 3
    hint_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_hint (challenge_id, hint_level)
);

-- Table to track which hints each team has used
CREATE TABLE IF NOT EXISTS hint_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    challenge_id INT NOT NULL,
    hint_level INT NOT NULL,
    points_deducted INT NOT NULL DEFAULT 0,
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_usage (team_id, challenge_id, hint_level)
);

-- Insert hints for Challenge 1 (Inspect)
INSERT INTO challenge_hints (challenge_id, hint_level, hint_text) VALUES
(1, 1, 'Every modern browser has a toolkit that developers use to peek behind the curtain. It starts with a right-click.'),
(1, 2, 'Within that toolkit, there are multiple tabs. The "Elements" tab shows the HTML structure. But there is another tab that captures the whispers of the code.'),
(1, 3, 'Look for comments in the HTML source and messages in the console output. The developer token follows a specific pattern: word_word_numbers')
ON DUPLICATE KEY UPDATE hint_text = VALUES(hint_text);

-- Insert hints for Challenge 2 (Bypass)
INSERT INTO challenge_hints (challenge_id, hint_level, hint_text) VALUES
(2, 1, 'The gateway claims the access code is generated dynamically. Static passwords are not the way here.'),
(2, 2, 'Client-side code holds the secret. The Sources or Debugger tab in developer tools will reveal the generation algorithm.'),
(2, 3, 'Look for how the key is constructed. It combines a word with the current temporal marker. The format is: word + year')
ON DUPLICATE KEY UPDATE hint_text = VALUES(hint_text);

-- Insert hints for Challenge 3 (Decode)
INSERT INTO challenge_hints (challenge_id, hint_level, hint_text) VALUES
(3, 1, 'The engine crashes because of a logic error. Someone made an off-by-one mistake.'),
(3, 2, 'The loop condition is incorrect. It iterates one time too many. Also, the division operation is not using the right divisor.'),
(3, 3, 'Fix: Change i <= length to i < length. Change total / scores to total / scores.length. Expected output: 20')
ON DUPLICATE KEY UPDATE hint_text = VALUES(hint_text);

-- Insert hints for Challenge 4 (Logic)
INSERT INTO challenge_hints (challenge_id, hint_level, hint_text) VALUES
(4, 1, 'Authentication is a process. Data must be validated before it can be processed.'),
(4, 2, 'Think about the flow: First validate runtime, then decode the input, then apply transformations, then compare hashes.'),
(4, 3, 'Correct order: Runtime Validator → Decode Base64 → Apply XOR → Hash Compare')
ON DUPLICATE KEY UPDATE hint_text = VALUES(hint_text);

-- Insert hints for Challenge 5 (Obfuscated)
INSERT INTO challenge_hints (challenge_id, hint_level, hint_text) VALUES
(5, 1, 'The system requires activation of both auxiliary nodes before the core can be accessed.'),
(5, 2, 'Hidden in the code is a secret function. It contains an encoded message in base64 format.'),
(5, 3, 'Use atob() in browser console to decode the base64 string. The decoded value is the patch that unlocks the core.')
ON DUPLICATE KEY UPDATE hint_text = VALUES(hint_text);

-- Insert hints for Challenge 6 (Final)
INSERT INTO challenge_hints (challenge_id, hint_level, hint_text) VALUES
(6, 1, 'There is a critical vulnerability in the access validation function. A single character separates success from failure.'),
(6, 2, 'In C programming, = is assignment and == is comparison. The code assigns instead of comparing, causing the check to always fail.'),
(6, 3, 'Fix: Change user_level = 0 to user_level == 0 or user_level != 0. Then set values: user_level > 0, integrity >= 90, checksum = (level * 42) + integrity')
ON DUPLICATE KEY UPDATE hint_text = VALUES(hint_text);
