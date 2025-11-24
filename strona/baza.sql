CREATE DATABASE trener;

USE trener;

CREATE TABLE treningi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nazwa VARCHAR(120),
    opis TEXT
);

INSERT INTO treningi (nazwa, opis) VALUES
('FBW (Full Body Workout)', 'Trening całego ciała dla początkujących i średniozaawansowanych.'),
('Split', 'Podział na partie mięśniowe, idealny dla zaawansowanych.'),
('Trening funkcjonalny', 'Poprawa mobilności, stabilizacji i siły.');

