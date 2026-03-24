# 📰 Laravel News CRUD

Tai pilnavertė naujienų valdymo sistema, sukurta naudojant **Laravel 11**. Projektas demonstruoja švarią architektūrą, REST API principus ir modernius Laravel sprendimus.

## ✨ Funkcionalumas
- **Pilnas CRUD:** Naujienų kūrimas, skaitymas, redagavimas ir trynimas.
- **Soft Deletes:** Saugus trynimas su galimybe atstatyti įrašus iš šiukšliadėžės.
- **Hibridinis Kontroleris:** Tas pats kodas aptarnauja ir Web (Blade), ir API (JSON) užklausas.
- **Validacija:** Duomenų tikrinimas iškeltas į dedikuotas `FormRequest` klases.
- **Pagination:** Efektyvus sąrašo atvaizdavimas naudojant puslapiavimą.
- **UI/UX:** Modernus dizainas su **Tailwind CSS** ir interaktyviais pranešimais.

## 🛠 Techninė stekas
- **Framework:** Laravel 11 (PHP 8.2+)
- **Frontend:** Blade Templates + Tailwind CSS
- **Database:** SQLite (numatytoji greitam testavimui)
- **API:** RESTful API endpointai

---

## 💻 Diegimo instrukcija

Sekite šiuos žingsnius, kad paleistumėte projektą savo aplinkoje:

### 1. Paruošimas
```bash
# Įdiekite PHP priklausomybes
composer install

# Sukurkite aplinkos failą
cp .env.example .env

# Sukurkite SQLite duomenų bazę
touch database/database.sqlite

# Sugeneruokite aplikacijos raktą
php artisan key:generate


# Paruoškite lenteles ir bandomuosius duomenis (Seeding)
php artisan migrate:fresh --seed

# Aktyvuokite API maršrutus (jei dar nepadaryta)
php artisan install:api

# Paleiskite serverį
php artisan serve

Veiksmas,Metodas,URL (Endpoint),Aprašymas
Sąrašas,GET,/api/news,Grąžina visas naujienas (su puslapiavimu).
Sukurti,POST,/api/news,Sukuria naują įrašą. Reikalingi title ir content.
Rodyti,GET,/api/news/{id},Grąžina vienos konkrečios naujienos duomenis.
Atnaujinti,PUT/PATCH,/api/news/{id},Atnaujina esamos naujienos duomenis.
Ištrinti,DELETE,/api/news/{id},Perkelia naujieną į šiukšliadėžę (Soft Delete).


curl -H "Accept: application/json" http://127.0.0.1:8000/api/news

curl -X POST -H "Content-Type: application/json" -H "Accept: application/json" \
-d '{"title":"Naujiena per API", "content":"Šis turinys sukurtas naudojant cURL"}' \
http://127.0.0.1:8000/api/news

curl -X PUT -H "Content-Type: application/json" -H "Accept: application/json" \
-d '{"title":"Atnaujintas pavadinimas", "content":"Atnaujintas API turinis"}' \
http://127.0.0.1:8000/api/news/1

curl -X DELETE -H "Accept: application/json" http://127.0.0.1:8000/api/news/1