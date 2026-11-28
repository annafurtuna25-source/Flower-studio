USE flower_studio;
SET NAMES utf8mb4;

START TRANSACTION;

-- 1. Utilizatori
INSERT INTO users
(id_utilizator, nume, prenume, email, parola_hash, telefon, adresa, rol)
VALUES
(1, 'Popescu', 'Maria', 'maria@example.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
'060000001', 'Cahul, Republica Moldova', 'client'),

(2, 'Rusu', 'Elena', 'elena@example.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
'060000002', 'Cahul, Republica Moldova', 'client'),

(3, 'Studio', 'Administrator', 'admin@example.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.',
'060000003', 'Cahul, Republica Moldova', 'admin')
ON DUPLICATE KEY UPDATE id_utilizator = id_utilizator;


-- 2. Categorii
INSERT INTO categories
(id_categorie, denumire, descriere)
VALUES
(1, 'Trandafiri', 'Buchete elegante din trandafiri'),
(2, 'Lalele', 'Buchete delicate din lalele'),
(3, 'Bujori', 'Buchete romantice din bujori'),
(4, 'Buchete mixte', 'Combinatii de flori')
ON DUPLICATE KEY UPDATE id_categorie = id_categorie;


-- 3. Furnizori
INSERT INTO suppliers
(id_furnizor, denumire, persoana_contact, telefon, email, adresa)
VALUES
(1, 'Floral Garden', 'Ana', '060000010',
'garden@example.com', 'Chisinau'),

(2, 'Fresh Flowers', 'Ion', '060000011',
'fresh@example.com', 'Cahul')
ON DUPLICATE KEY UPDATE id_furnizor = id_furnizor;


-- 4. Flori individuale
INSERT INTO flowers
(id_floare, id_furnizor, denumire, culoare, pret_fir,
stoc, stoc_minim, imagine, descriere, sezon)
VALUES
(1, 1, 'Trandafir', 'Roz', 45, 100, 10,
'https://images.pexels.com/photos/13475845/pexels-photo-13475845.jpeg?w=800',
'Trandafir roz', 'Tot anul'),

(2, 1, 'Lalea', 'Alb', 30, 120, 10,
'https://images.pexels.com/photos/10622326/pexels-photo-10622326.jpeg?w=800',
'Lalea alba', 'Primavara'),

(3, 2, 'Bujor', 'Roz', 80, 60, 5,
'https://images.pexels.com/photos/3392982/pexels-photo-3392982.jpeg?w=800',
'Bujor roz', 'Vara'),

(4, 2, 'Trandafir', 'Alb', 45, 80, 10,
'https://images.pexels.com/photos/13475845/pexels-photo-13475845.jpeg?w=800',
'Trandafir alb', 'Tot anul')
ON DUPLICATE KEY UPDATE id_floare = id_floare;


-- 5. Ambalaje
INSERT INTO wrappings
(id_ambalaj, denumire, material, culoare, cod_culoare, pret, stoc)
VALUES
(1, 'Ambalaj elegant', 'Hartie mata', 'Roz', '#EBCED3', 35, 100),
(2, 'Ambalaj natural', 'Hartie kraft', 'Bej', '#D6C3A5', 25, 100),
(3, 'Ambalaj premium', 'Hartie decorativa', 'Alb', '#FFFFFF', 40, 80)
ON DUPLICATE KEY UPDATE id_ambalaj = id_ambalaj;


-- 6. Panglici
INSERT INTO ribbons
(id_panglica, denumire, material, culoare, cod_culoare, pret, stoc)
VALUES
(1, 'Panglica satinata', 'Satin', 'Roz', '#EBCED3', 15, 100),
(2, 'Panglica clasica', 'Satin', 'Alb', '#FFFFFF', 10, 100),
(3, 'Panglica premium', 'Catifea', 'Verde', '#435640', 20, 80)
ON DUPLICATE KEY UPDATE id_panglica = id_panglica;


-- 7. Accesorii
INSERT INTO accessories
(id_accesoriu, denumire, tip, descriere, pret, stoc)
VALUES
(1, 'Felicitare personalizata', 'Felicitare',
'Felicitare cu mesaj personalizat', 25, 100),

(2, 'Decor inima', 'Decor',
'Accesoriu decorativ pentru buchet', 20, 50)
ON DUPLICATE KEY UPDATE id_accesoriu = id_accesoriu;


-- 8. Produse - 5 inregistrari
INSERT INTO products
(id_produs, id_categorie, id_ambalaj, id_panglica,
denumire, descriere, pret_lei, imagine,
culoare, ocazie, stoc, recomandat, activ)
VALUES
(1, 1, 1, 1,
'Rose Elegance',
'Buchet elegant din trandafiri roz.',
650,
'https://images.pexels.com/photos/13475845/pexels-photo-13475845.jpeg?w=800',
'Roz', 'Aniversare', 10, TRUE, TRUE),

(2, 2, 2, 2,
'Tulip Dream',
'Buchet delicat din lalele albe.',
450,
'https://images.pexels.com/photos/10622326/pexels-photo-10622326.jpeg?w=800',
'Alb', 'Zi de nastere', 15, TRUE, TRUE),

(3, 3, 3, 3,
'Peony Love',
'Buchet romantic din bujori roz.',
850,
'https://images.pexels.com/photos/3392982/pexels-photo-3392982.jpeg?w=800',
'Roz', 'Eveniment romantic', 8, TRUE, TRUE),

(4, 4, 3, 2,
'White Harmony',
'Compozitie eleganta din flori albe.',
550,
'https://images.pexels.com/photos/10622326/pexels-photo-10622326.jpeg?w=800',
'Alb', 'Eveniment special', 12, FALSE, TRUE),

(5, 4, 1, 1,
'Pink Romance',
'Buchet delicat din flori roz.',
750,
'https://images.pexels.com/photos/3392982/pexels-photo-3392982.jpeg?w=800',
'Roz', 'Aniversare', 10, TRUE, TRUE)
ON DUPLICATE KEY UPDATE id_produs = id_produs;


-- 9. Componentele produselor
INSERT INTO product_components
(id_componenta, id_produs, id_floare, cantitate)
VALUES
(1, 1, 1, 11),
(2, 2, 2, 11),
(3, 3, 3, 9),
(4, 4, 4, 7),
(5, 4, 2, 5),
(6, 5, 1, 7),
(7, 5, 3, 4)
ON DUPLICATE KEY UPDATE id_componenta = id_componenta;


-- 10. Buchete personalizate
INSERT INTO custom_bouquets
(id_buchet, id_utilizator, id_ambalaj, id_panglica,
denumire, stil, pret_ambalaj, pret_panglica,
pret_manopera, pret_total, mesaj_felicitare,
instructiuni_speciale, statut)
VALUES
(1, 1, 1, 1,
'Buchetul Mariei', 'Romantic',
35, 15, 50, 440,
'La multi ani!', 'Ambalaj elegant', 'comandat'),

(2, 2, 2, 2,
'Buchetul Elenei', 'Minimalist',
25, 10, 40, 365,
'Cu drag!', 'Culori deschise', 'finalizat')
ON DUPLICATE KEY UPDATE id_buchet = id_buchet;


-- 11. Componentele buchetelor personalizate
INSERT INTO bouquet_components
(id_componenta, id_buchet, id_floare, cantitate, pret_unitar)
VALUES
(1, 1, 1, 7, 45),
(2, 2, 2, 9, 30)
ON DUPLICATE KEY UPDATE id_componenta = id_componenta;


-- 12. Accesoriile buchetelor
INSERT INTO bouquet_accessories
(id_buchet_accesoriu, id_buchet, id_accesoriu,
cantitate, pret_unitar)
VALUES
(1, 1, 1, 1, 25),
(2, 2, 2, 1, 20)
ON DUPLICATE KEY UPDATE
id_buchet_accesoriu = id_buchet_accesoriu;


-- 13. Cosuri de cumparaturi
INSERT INTO carts
(id_cos, id_utilizator, statut)
VALUES
(1, 1, 'activ'),
(2, 2, 'activ')
ON DUPLICATE KEY UPDATE id_cos = id_cos;


-- 14. Articolele din cos
INSERT INTO cart_items
(id_articol_cos, id_cos, id_produs, id_buchet,
cantitate, pret_unitar)
VALUES
(1, 1, 1, NULL, 1, 650),
(2, 2, NULL, 2, 1, 365)
ON DUPLICATE KEY UPDATE id_articol_cos = id_articol_cos;


-- 15. Comenzi
INSERT INTO orders
(id_comanda, id_utilizator, subtotal, cost_livrare,
reducere, pret_total, metoda_plata,
statut_plata, statut_comanda, observatii)
VALUES
(1, 1, 440, 50, 0, 490,
'Numerar', 'neachitata', 'noua',
'Comanda buchet personalizat'),

(2, 2, 450, 50, 0, 500,
'Numerar', 'achitata', 'livrata',
'Comanda buchet din catalog')
ON DUPLICATE KEY UPDATE id_comanda = id_comanda;


-- 16. Articolele comenzilor
INSERT INTO order_items
(id_articol_comanda, id_comanda, id_produs,
id_buchet, denumire_articol, cantitate,
pret_unitar, subtotal)
VALUES
(1, 1, NULL, 1, 'Buchetul Mariei', 1, 440, 440),
(2, 2, 2, NULL, 'Tulip Dream', 1, 450, 450)
ON DUPLICATE KEY UPDATE
id_articol_comanda = id_articol_comanda;


-- 17. Livrari
INSERT INTO deliveries
(id_livrare, id_comanda, nume_destinatar,
telefon_destinatar, localitate, adresa_livrare,
data_livrare, ora_inceput, ora_sfarsit,
statut_livrare, data_livrare_efectiva)
VALUES
(1, 1, 'Maria Popescu', '060000001',
'Cahul', 'Adresa demonstrativa 1',
'2026-12-01', '10:00:00', '12:00:00',
'in_asteptare', NULL),

(2, 2, 'Elena Rusu', '060000002',
'Cahul', 'Adresa demonstrativa 2',
'2026-11-26', '14:00:00', '16:00:00',
'livrata', '2026-11-26 15:00:00')
ON DUPLICATE KEY UPDATE id_livrare = id_livrare;


-- 18. Favorite
INSERT INTO favorites
(id_favorit, id_utilizator, id_produs)
VALUES
(1, 1, 1),
(2, 2, 3)
ON DUPLICATE KEY UPDATE id_favorit = id_favorit;


-- 19. Recenzii
INSERT INTO reviews
(id_recenzie, id_utilizator, id_produs,
evaluare, comentariu, aprobata)
VALUES
(1, 1, 1, 5,
'Buchetul este superb!', TRUE),

(2, 2, 2, 5,
'Flori frumoase si proaspete!', TRUE)
ON DUPLICATE KEY UPDATE id_recenzie = id_recenzie;


-- 20. Miscari de stoc
INSERT INTO stock_movements
(id_miscare, id_floare, id_furnizor,
tip_miscare, cantitate, motiv)
VALUES
(1, 1, 1, 'intrare', 100,
'Aprovizionare initiala'),

(2, 2, 1, 'intrare', 120,
'Aprovizionare initiala')
ON DUPLICATE KEY UPDATE id_miscare = id_miscare;


-- 21. Promotii
INSERT INTO promotions
(id_promotie, id_produs, denumire,
reducere_procent, data_inceput, data_sfarsit, activa)
VALUES
(1, 1, 'Oferta Rose Elegance', 10,
'2026-11-27 00:00:00',
'2026-12-31 23:59:59', TRUE),

(2, 3, 'Oferta Peony Love', 15,
'2026-11-27 00:00:00',
'2026-12-31 23:59:59', TRUE)
ON DUPLICATE KEY UPDATE id_promotie = id_promotie;

COMMIT;