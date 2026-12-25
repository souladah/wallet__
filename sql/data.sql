-- Active: 1798102975748@@127.0.0.1@3306@money_tracker
USE money_tracker;


INSERT INTO users (full_name, email, password) VALUES 
('Salma Bennani', 'salma@test.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Youssef Alami', 'youssef@test.ma', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO categories (name, description, type, user_id) VALUES 
('Salaire', 'Revenus mensuels fixes et primes', 'income', 1),
('Logement', 'Loyer, facture d''eau et d''électricité', 'expense', 1),
('Alimentation', 'Courses au supermarché et au marché', 'expense', 1),
('Transport', 'Déplacements en taxi, bus et carburant', 'expense', 1),
('Divers', 'Remboursements et imprévus', 'both', 1),
('Bourse', 'Allocation financière étudiante', 'income', 2),
('Études', 'Livres, fournitures et frais d''impression', 'expense', 2),
('Loisirs', 'Cafés, sorties et abonnement sport', 'expense', 2);

INSERT INTO transactions (amount, description, transaction_date, type, user_id, category_id) VALUES 
(6500.00, 'Salaire mois de novembre', '2026-11-30', 'income', 1, 1),
(2200.00, 'Paiement du loyer', '2026-12-02', 'expense', 1, 2),
(450.50, 'Courses de la semaine', '2026-12-05', 'expense', 1, 3),
(120.00, 'Trajets taxi', '2026-12-10', 'expense', 1, 4),
(300.00, 'Remboursement d''un prêt ami', '2026-12-14', 'income', 1, 5),
(280.00, 'Facture électricité et eau', '2026-12-18', 'expense', 1, 2),
(1500.00, 'Versement bourse trimestre', '2026-12-01', 'income', 2, 6),
(180.00, 'Achat livres techniques', '2026-12-04', 'expense', 2, 7),
(95.00, 'Sortie café avec amis', '2026-12-09', 'expense', 2, 8),
(200.00, 'Abonnement salle de sport', '2026-12-15', 'expense', 2, 8);
