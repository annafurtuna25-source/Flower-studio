## Laboratorul 7.2 – Baza de date

### Configurarea bazei de date

Proiectul Flower Studio utilizează MariaDB prin XAMPP.
Baza de date se numește flower_studio.
Conexiunea dintre PHP și baza de date se realizează prin PDO.
Configurarea conexiunii este preluată din fișierul .env.

### Rularea migrației

1. Pornește Apache și MySQL din XAMPP.
2. Accesează http://localhost/phpmyadmin/
3. Creează baza de date flower_studio.
4. Selectează baza de date și accesează Importă.
5. Importă fișierul database/migrations/001_create_tables.sql.

Migrația creează 21 de tabele și 34 de chei străine.

### Rularea scriptului seed

1. Selectează baza de date flower_studio.
2. Accesează secțiunea Importă.
3. Importă fișierul database/seeds/001_seed_data.sql.

Scriptul introduce date de test și utilizează
ON DUPLICATE KEY UPDATE pentru a evita duplicarea
înregistrărilor existente.

### Endpoint-uri CRUD

| Metodă | Endpoint | Descriere | Cod HTTP |
|---|---|---|---|
| GET | /health | Verificarea serverului | 200 |
| GET | /produse | Lista produselor | 200 |
| GET | /produse/:id | Produs după ID | 200, 404 |
| POST | /produse | Adăugarea unui produs | 201 |
| PUT | /produse/:id | Modificarea unui produs | 200 |
| DELETE | /produse/:id | Ștergerea unui produs | 200 |

### Testarea API

Operațiile CRUD au fost testate prin Postman și PowerShell.
Rezultatele au fost verificate în phpMyAdmin.

- GET: 200 OK
- POST: 201 Created
- PUT: 200 OK
- DELETE: 200 OK
- Produs inexistent: 404 Not Found

Datele produselor sunt preluate din baza de date reală,
nu dintr-un array cu date mock.
## API REST – Flower Studio

Backend-ul aplicației este dezvoltat în PHP și conectat
la baza de date MySQL flower_studio.

### Adresa API

http://localhost/Flower-studio/backend

### Endpoint-uri principale

| Metoda | Endpoint | Descriere |
|---|---|---|
| GET | /health | Verificarea serverului |
| GET | /produse | Lista produselor |
| GET | /produse/{id} | Detalii produs |
| POST | /produse | Adăugare produs |
| PUT | /produse/{id} | Modificare produs |
| PATCH | /produse/{id} | Actualizare parțială |
| DELETE | /produse/{id} | Ștergere produs |
| GET | /categorii | Lista categoriilor |
| GET | /flori | Lista florilor |
| GET | /categorii/{id}/produse | Produse după categorie |
| GET | /comenzi/{id}/articole | Articolele comenzii |
| GET | /buchete-personalizate/{id}/componente | Componentele buchetului |

### Validarea datelor

- Denumirea produsului este obligatorie.
- Denumirea conține minimum 2 caractere.
- Prețul trebuie să fie numeric și minimum 0.01.
- Stocul trebuie să fie un număr întreg nenegativ.
- Datele invalide sunt respinse cu HTTP 400.

### Gestionarea erorilor

Erorile sunt gestionate printr-un handler global,
utilizând un format JSON uniform.

| Cod HTTP | Descriere |
|---|---|
| 200 | Operație realizată cu succes |
| 201 | Înregistrare creată |
| 400 | Date invalide |
| 404 | Înregistrare inexistentă |
| 409 | Conflict sau încălcarea unei constrângeri |
| 500 | Eroare internă a serverului |

### Filtrare, sortare și paginare

API-ul permite utilizarea următorilor parametri:

- page – numărul paginii;
- limit – numărul produselor pe pagină;
- q – căutare după denumire;
- sort – câmpul utilizat pentru sortare;
- order – ordinea asc sau desc;
- categorie – filtrare după categorie.

Exemple:

GET /produse?page=1&limit=2

GET /produse?q=Rose

GET /produse?sort=denumire&order=asc

GET /produse?sort=pret_lei&order=desc

GET /produse?categorie=1

Răspunsul paginat include lista produselor, pagina
curentă, limita, numărul total de produse și numărul
total de pagini.

### Conectarea frontendului la API

Catalogul utilizează Fetch API pentru preluarea
produselor din baza de date.

Interfața include căutare, filtrare, sortare,
paginare și stări de încărcare și eroare.

### Testarea fluxului complet

1. Adăugarea produsului Royal Rose prin Postman.
2. Primirea răspunsului HTTP 201 Created.
3. Verificarea produsului în phpMyAdmin.
4. Verificarea afișării produsului în catalog.

Produsul adăugat:
- ID: 10
- Denumire: Royal Rose
- Preț: 590 MDL
- Stoc: 20 bucăți

Testarea API-ului a fost realizată utilizând Postman.
## Autentificare, autorizare și securitate

### Funcționalități implementate

- Înregistrarea utilizatorilor în baza de date MySQL.
- Autentificarea prin email și parolă.
- Criptarea parolelor prin hashing bcrypt.
- Gestionarea sesiunilor PHP.
- Deconectarea utilizatorilor.
- Autorizarea pe roluri: client și administrator.
- Protejarea paginilor și operațiunilor administrative.
- Afișarea datelor utilizatorului în pagina de profil.

### Endpoint-uri de autentificare

| Metoda | Endpoint | Descriere |
|---|---|---|
| POST | /backend/auth/register | Înregistrare |
| POST | /backend/auth/login | Autentificare |
| GET | /backend/auth/me | Datele utilizatorului autentificat |
| POST | /backend/auth/logout | Deconectare |

### Măsuri de securitate

- Datele de conectare sunt gestionate prin fișierul .env.
- Fișierul .env este exclus din Git prin .gitignore.
- Configurarea CORS pentru originea permisă.
- Utilizarea cookie-urilor HttpOnly și SameSite.
- Regenerarea identificatorului sesiunii la autentificare.
- Expirarea sesiunii după 30 de minute de inactivitate.
- Limitarea la 5 încercări eșuate de autentificare.
- Blocarea temporară pentru 15 minute.
- Resetarea contorului după autentificarea reușită.
- Eliminarea mesajelor brute ale excepțiilor din logurile ErrorHandler.

### Testarea API în Postman

| Scenariu | Cod HTTP |
|---|---|
| Înregistrare reușită | 201 Created |
| Autentificare reușită | 200 OK |
| Date de autentificare incorecte | 401 Unauthorized |
| Acces administrativ din contul clientului | 403 Forbidden |
| Email deja înregistrat | 409 Conflict |
| Depășirea limitei de autentificare | 429 Too Many Requests |
| Adăugarea produsului de către administrator | 201 Created |
| Modificarea și ștergerea produsului | 200 OK |

### Concluzie

În cadrul laboratorului a fost implementat un sistem de
autentificare și autorizare pentru platforma Flower Studio.
Sistemul diferențiază accesul clienților de cel al
administratorilor și aplică măsuri de securitate de bază
pentru protejarea conturilor și a datelor utilizatorilor.gaa