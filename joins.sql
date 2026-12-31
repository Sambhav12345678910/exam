-- Run after table.sql

CREATE TABLE exam_reviews (
    reviewID INT AUTO_INCREMENT PRIMARY KEY,
    movieID  INT,
    comment  VARCHAR(200),
    FOREIGN KEY (movieID) REFERENCES exam_movies (movieID) ON DELETE CASCADE
);

INSERT INTO exam_reviews (movieID, comment) VALUES
(1, 'Very funny'),
(2, 'Great story');

-- INNER JOIN: only movies that have a review
SELECT exam_movies.title, exam_reviews.comment
FROM exam_movies
INNER JOIN exam_reviews ON exam_movies.movieID = exam_reviews.movieID;

-- LEFT JOIN: every movie, NULL if it has no review
SELECT exam_movies.title, exam_reviews.comment
FROM exam_movies
LEFT JOIN exam_reviews ON exam_movies.movieID = exam_reviews.movieID;
