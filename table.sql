-- Run first, in the SQL tab in phpMyAdmin. Then run joins.sql.
CREATE TABLE exam_movies (
    movieID INT AUTO_INCREMENT PRIMARY KEY,
    title   VARCHAR(100) NOT NULL,
    rating  INT NOT NULL CHECK (rating BETWEEN 1 AND 5)
);

INSERT INTO exam_movies (title, rating) VALUES
('Home Alone', 4), ('Inception', 5), ('Cars', 3);
