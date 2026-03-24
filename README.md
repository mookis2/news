# 📰 Laravel News CRUD

Tai paprasta naujienų valdymo sistema, sukurta naudojant **Laravel 11**. Projektas atliktas laikantis švarios kodo struktūros ir Laravel standartų.

## 🚀 Funkcionalumas
- ✅ Naujienų sąrašas su puslapiavimu (Pagination).
- ✅ Naujienų kūrimas ir redagavimas su pilna validacija.
- ✅ Saugus ištrynimas (Soft Deletes).
- ✅ Automatinis bandomųjų duomenų generavimas (Seeding).
- ✅ Modernus UI su Tailwind CSS ir interaktyviais pranešimais.

## 🛠 Techninės specifikacijos
- **Framework:** Laravel 11
- **Duomenų bazė:** SQLite (numatytoji) / MySQL
- **Validacija:** Iškelta į `FormRequest` klases.
- **Frontend:** Blade + Tailwind CSS (CDN).

---

## 💻 Diegimo instrukcija

Sekite šias komandas terminale, kad paleistumėte projektą savo aplinkoje:

### 1. Projekto klonavimas ir priklausomybių diegimas
```bash
# Įdiekite PHP priklausomybes
# 1. Įdiekite PHP priklausomybes
composer install

# 2. Sukurkite SQLite duomenų bazę (jei naudojate sqlite)
touch database/database.sqlite

# 3. Paruoškite lenteles ir bandomuosius duomenis
php artisan migrate:fresh --seed

# 4. Paleiskite serverį
php artisan serve