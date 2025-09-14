// SELECT
SELECT username, email FROM users WHERE id = 1;

// SELECT INNER JOIN
SELECT * FROM users INNER JOIN comments ON users.id = comments.users_id;

// SELECT JOIN
SELECT users.username, comments.comment_text, comments.created_at FROM users INNER JOIN comments ON users.id = comments.users_id;

// SELECT LEFT JOIN
SELECT * FROM users LEFT JOIN comments ON users.id = comments.users_id;