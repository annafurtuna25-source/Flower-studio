USE flower_studio;

SET NAMES utf8mb4;

-- 1. Utilizatori
CREATE TABLE users (
    id_utilizator INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(100) NOT NULL,
    prenume VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    parola_hash VARCHAR(255) NOT NULL,
    telefon VARCHAR(20),
    adresa VARCHAR(255),
    rol ENUM('client','admin') NOT NULL DEFAULT 'client',
    data_inregistrare DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    activ BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

-- 2. Categorii
CREATE TABLE categories (
    id_categorie INT AUTO_INCREMENT PRIMARY KEY,
    denumire VARCHAR(100) NOT NULL,
    descriere TEXT,
    imagine VARCHAR(255),
    activa BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

-- 3. Furnizori
CREATE TABLE suppliers (
    id_furnizor INT AUTO_INCREMENT PRIMARY KEY,
    denumire VARCHAR(150) NOT NULL,
    persoana_contact VARCHAR(100),
    telefon VARCHAR(20) NOT NULL,
    email VARCHAR(150),
    adresa VARCHAR(255),
    activ BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

-- 4. Flori
CREATE TABLE flowers (
    id_floare INT AUTO_INCREMENT PRIMARY KEY,
    id_furnizor INT,
    denumire VARCHAR(100) NOT NULL,
    culoare VARCHAR(50) NOT NULL,
    pret_fir DECIMAL(10,2) NOT NULL CHECK (pret_fir >= 0),
    stoc INT NOT NULL DEFAULT 0 CHECK (stoc >= 0),
    stoc_minim INT NOT NULL DEFAULT 5 CHECK (stoc_minim >= 0),
    imagine VARCHAR(255) NOT NULL,
    descriere TEXT,
    sezon VARCHAR(50),
    activa BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (id_furnizor)
        REFERENCES suppliers(id_furnizor)
) ENGINE=InnoDB;

-- 5. Ambalaje
CREATE TABLE wrappings (
    id_ambalaj INT AUTO_INCREMENT PRIMARY KEY,
    denumire VARCHAR(100) NOT NULL,
    material VARCHAR(100) NOT NULL,
    culoare VARCHAR(50) NOT NULL,
    cod_culoare VARCHAR(7),
    pret DECIMAL(10,2) NOT NULL CHECK (pret >= 0),
    stoc INT NOT NULL DEFAULT 0 CHECK (stoc >= 0),
    imagine VARCHAR(255),
    activ BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

-- 6. Panglici
CREATE TABLE ribbons (
    id_panglica INT AUTO_INCREMENT PRIMARY KEY,
    denumire VARCHAR(100) NOT NULL,
    material VARCHAR(100) NOT NULL,
    culoare VARCHAR(50) NOT NULL,
    cod_culoare VARCHAR(7),
    pret DECIMAL(10,2) NOT NULL CHECK (pret >= 0),
    stoc INT NOT NULL DEFAULT 0 CHECK (stoc >= 0),
    imagine VARCHAR(255),
    activa BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

-- 7. Accesorii
CREATE TABLE accessories (
    id_accesoriu INT AUTO_INCREMENT PRIMARY KEY,
    denumire VARCHAR(100) NOT NULL,
    tip VARCHAR(50) NOT NULL,
    descriere TEXT,
    pret DECIMAL(10,2) NOT NULL CHECK (pret >= 0),
    stoc INT NOT NULL DEFAULT 0 CHECK (stoc >= 0),
    imagine VARCHAR(255),
    activ BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

-- 8. Produse
CREATE TABLE products (
    id_produs INT AUTO_INCREMENT PRIMARY KEY,
    id_categorie INT NOT NULL,
    id_ambalaj INT,
    id_panglica INT,
    denumire VARCHAR(150) NOT NULL,
    descriere TEXT NOT NULL,
    pret_lei DECIMAL(10,2) NOT NULL CHECK (pret_lei >= 0),
    imagine VARCHAR(255) NOT NULL,
    culoare VARCHAR(50),
    ocazie VARCHAR(100),
    stoc INT NOT NULL DEFAULT 0 CHECK (stoc >= 0),
    recomandat BOOLEAN NOT NULL DEFAULT FALSE,
    activ BOOLEAN NOT NULL DEFAULT TRUE,
    data_adaugare DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categorie)
        REFERENCES categories(id_categorie),
    FOREIGN KEY (id_ambalaj)
        REFERENCES wrappings(id_ambalaj),
    FOREIGN KEY (id_panglica)
        REFERENCES ribbons(id_panglica)
) ENGINE=InnoDB;

-- 9. Componentele produselor
CREATE TABLE product_components (
    id_componenta INT AUTO_INCREMENT PRIMARY KEY,
    id_produs INT NOT NULL,
    id_floare INT NOT NULL,
    cantitate INT NOT NULL CHECK (cantitate > 0),
    FOREIGN KEY (id_produs)
        REFERENCES products(id_produs),
    FOREIGN KEY (id_floare)
        REFERENCES flowers(id_floare)
) ENGINE=InnoDB;

-- 10. Buchete personalizate
CREATE TABLE custom_bouquets (
    id_buchet INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT NOT NULL,
    id_ambalaj INT,
    id_panglica INT,
    denumire VARCHAR(150) NOT NULL,
    stil VARCHAR(50) NOT NULL,
    pret_ambalaj DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (pret_ambalaj >= 0),
    pret_panglica DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (pret_panglica >= 0),
    pret_manopera DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (pret_manopera >= 0),
    pret_total DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (pret_total >= 0),
    mesaj_felicitare TEXT,
    instructiuni_speciale TEXT,
    imagine_previzualizare VARCHAR(255),
    data_creare DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut ENUM('ciorna','finalizat','comandat')
        NOT NULL DEFAULT 'ciorna',
    FOREIGN KEY (id_utilizator)
        REFERENCES users(id_utilizator),
    FOREIGN KEY (id_ambalaj)
        REFERENCES wrappings(id_ambalaj),
    FOREIGN KEY (id_panglica)
        REFERENCES ribbons(id_panglica)
) ENGINE=InnoDB;

-- 11. Componentele buchetelor personalizate
CREATE TABLE bouquet_components (
    id_componenta INT AUTO_INCREMENT PRIMARY KEY,
    id_buchet INT NOT NULL,
    id_floare INT NOT NULL,
    cantitate INT NOT NULL CHECK (cantitate > 0),
    pret_unitar DECIMAL(10,2) NOT NULL CHECK (pret_unitar >= 0),
    FOREIGN KEY (id_buchet)
        REFERENCES custom_bouquets(id_buchet),
    FOREIGN KEY (id_floare)
        REFERENCES flowers(id_floare)
) ENGINE=InnoDB;

-- 12. Accesoriile buchetelor
CREATE TABLE bouquet_accessories (
    id_buchet_accesoriu INT AUTO_INCREMENT PRIMARY KEY,
    id_buchet INT NOT NULL,
    id_accesoriu INT NOT NULL,
    cantitate INT NOT NULL CHECK (cantitate > 0),
    pret_unitar DECIMAL(10,2) NOT NULL CHECK (pret_unitar >= 0),
    FOREIGN KEY (id_buchet)
        REFERENCES custom_bouquets(id_buchet),
    FOREIGN KEY (id_accesoriu)
        REFERENCES accessories(id_accesoriu)
) ENGINE=InnoDB;

-- 13. Cosuri de cumparaturi
CREATE TABLE carts (
    id_cos INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT NOT NULL,
    data_creare DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    data_actualizare DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    statut ENUM('activ','finalizat','abandonat')
        NOT NULL DEFAULT 'activ',
    FOREIGN KEY (id_utilizator)
        REFERENCES users(id_utilizator)
) ENGINE=InnoDB;

-- 14. Articolele din cos
CREATE TABLE cart_items (
    id_articol_cos INT AUTO_INCREMENT PRIMARY KEY,
    id_cos INT NOT NULL,
    id_produs INT,
    id_buchet INT,
    cantitate INT NOT NULL CHECK (cantitate > 0),
    pret_unitar DECIMAL(10,2) NOT NULL CHECK (pret_unitar >= 0),
    data_adaugare DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cos)
        REFERENCES carts(id_cos),
    FOREIGN KEY (id_produs)
        REFERENCES products(id_produs),
    FOREIGN KEY (id_buchet)
        REFERENCES custom_bouquets(id_buchet),
    CHECK (
        (id_produs IS NOT NULL AND id_buchet IS NULL)
        OR
        (id_produs IS NULL AND id_buchet IS NOT NULL)
    )
) ENGINE=InnoDB;

-- 15. Comenzi
CREATE TABLE orders (
    id_comanda INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT NOT NULL,
    data_comanda DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(10,2) NOT NULL CHECK (subtotal >= 0),
    cost_livrare DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (cost_livrare >= 0),
    reducere DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (reducere >= 0),
    pret_total DECIMAL(10,2) NOT NULL CHECK (pret_total >= 0),
    metoda_plata VARCHAR(50) NOT NULL,
    statut_plata VARCHAR(50) NOT NULL DEFAULT 'neachitata',
    statut_comanda VARCHAR(50) NOT NULL DEFAULT 'noua',
    observatii TEXT,
    FOREIGN KEY (id_utilizator)
        REFERENCES users(id_utilizator)
) ENGINE=InnoDB;

-- 16. Articolele comenzilor
CREATE TABLE order_items (
    id_articol_comanda INT AUTO_INCREMENT PRIMARY KEY,
    id_comanda INT NOT NULL,
    id_produs INT,
    id_buchet INT,
    denumire_articol VARCHAR(150) NOT NULL,
    cantitate INT NOT NULL CHECK (cantitate > 0),
    pret_unitar DECIMAL(10,2) NOT NULL CHECK (pret_unitar >= 0),
    subtotal DECIMAL(10,2) NOT NULL CHECK (subtotal >= 0),
    FOREIGN KEY (id_comanda)
        REFERENCES orders(id_comanda),
    FOREIGN KEY (id_produs)
        REFERENCES products(id_produs),
    FOREIGN KEY (id_buchet)
        REFERENCES custom_bouquets(id_buchet),
    CHECK (
        (id_produs IS NOT NULL AND id_buchet IS NULL)
        OR
        (id_produs IS NULL AND id_buchet IS NOT NULL)
    )
) ENGINE=InnoDB;

-- 17. Livrari
CREATE TABLE deliveries (
    id_livrare INT AUTO_INCREMENT PRIMARY KEY,
    id_comanda INT NOT NULL UNIQUE,
    nume_destinatar VARCHAR(150) NOT NULL,
    telefon_destinatar VARCHAR(20) NOT NULL,
    localitate VARCHAR(100) NOT NULL,
    adresa_livrare VARCHAR(255) NOT NULL,
    data_livrare DATE NOT NULL,
    ora_inceput TIME NOT NULL,
    ora_sfarsit TIME NOT NULL,
    instructiuni_livrare TEXT,
    statut_livrare VARCHAR(50) NOT NULL DEFAULT 'in_asteptare',
    data_livrare_efectiva DATETIME,
    FOREIGN KEY (id_comanda)
        REFERENCES orders(id_comanda)
) ENGINE=InnoDB;

-- 18. Favorite
CREATE TABLE favorites (
    id_favorit INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT NOT NULL,
    id_produs INT NOT NULL,
    data_adaugare DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (id_utilizator, id_produs),
    FOREIGN KEY (id_utilizator)
        REFERENCES users(id_utilizator),
    FOREIGN KEY (id_produs)
        REFERENCES products(id_produs)
) ENGINE=InnoDB;

-- 19. Recenzii
CREATE TABLE reviews (
    id_recenzie INT AUTO_INCREMENT PRIMARY KEY,
    id_utilizator INT NOT NULL,
    id_produs INT NOT NULL,
    evaluare INT NOT NULL CHECK (evaluare BETWEEN 1 AND 5),
    comentariu TEXT,
    data_recenzie DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    aprobata BOOLEAN NOT NULL DEFAULT FALSE,
    FOREIGN KEY (id_utilizator)
        REFERENCES users(id_utilizator),
    FOREIGN KEY (id_produs)
        REFERENCES products(id_produs)
) ENGINE=InnoDB;

-- 20. Miscari de stoc
CREATE TABLE stock_movements (
    id_miscare INT AUTO_INCREMENT PRIMARY KEY,
    id_floare INT,
    id_ambalaj INT,
    id_panglica INT,
    id_accesoriu INT,
    id_produs INT,
    id_furnizor INT,
    id_comanda INT,
    tip_miscare ENUM(
        'intrare','iesire','deteriorare','corectie'
    ) NOT NULL,
    cantitate INT NOT NULL CHECK (cantitate > 0),
    data_miscare DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    motiv TEXT,
    FOREIGN KEY (id_floare)
        REFERENCES flowers(id_floare),
    FOREIGN KEY (id_ambalaj)
        REFERENCES wrappings(id_ambalaj),
    FOREIGN KEY (id_panglica)
        REFERENCES ribbons(id_panglica),
    FOREIGN KEY (id_accesoriu)
        REFERENCES accessories(id_accesoriu),
    FOREIGN KEY (id_produs)
        REFERENCES products(id_produs),
    FOREIGN KEY (id_furnizor)
        REFERENCES suppliers(id_furnizor),
    FOREIGN KEY (id_comanda)
        REFERENCES orders(id_comanda),
    CHECK (
        (id_floare IS NOT NULL) +
        (id_ambalaj IS NOT NULL) +
        (id_panglica IS NOT NULL) +
        (id_accesoriu IS NOT NULL) +
        (id_produs IS NOT NULL) = 1
    )
) ENGINE=InnoDB;

-- 21. Promotii
CREATE TABLE promotions (
    id_promotie INT AUTO_INCREMENT PRIMARY KEY,
    id_produs INT NOT NULL,
    denumire VARCHAR(100) NOT NULL,
    reducere_procent DECIMAL(5,2) NOT NULL
        CHECK (reducere_procent BETWEEN 0 AND 100),
    data_inceput DATETIME NOT NULL,
    data_sfarsit DATETIME NOT NULL,
    activa BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (id_produs)
        REFERENCES products(id_produs),
    CHECK (data_sfarsit >= data_inceput)
) ENGINE=InnoDB;