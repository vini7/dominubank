# DominuBank – aplikacion trajnimi (LAMP)

⚠️ Aplikacion **i cenueshëm me qëllim**, vetëm për laboratorin e kursit të sigurisë kibernetike.
Mos e vendosni kurrë në një server të arritshëm nga interneti dhe mos përdorni kredenciale reale.

## Instalimi

```bash
sudo mkdir -p /var/www/myapp
sudo chown -R $USER:$USER /var/www/myapp
git clone https://github.com/vini7/dominubank.git /var/www/myapp/dominubank
```

Apache shërben gjithmonë një version: ndryshohet vetëm `DocumentRoot` te
`/etc/apache2/sites-available/myapp.conf` (shembujt në `apache/`).

## Versionet

| Versioni | Çfarë ka | Çfarë mësojmë |
| --- | --- | --- |
| `v0` | Faqe statike HTML | Apache, VirtualHost, HTTP/HTTPS |
| `v1` | Login me PHP + MySQL, query i ndërtuar me tekst | Lidhja me databazën, **SQL Injection** |
| `v2` | Prepared statements, kredencialet jashtë webroot, gabime pa detaje | Mbrojtja nga SQL Injection |
| `v3` | Fjalëkalime bcrypt, sesion, panel sipas rolit, logout | Hash-imi i fjalëkalimeve, sesionet, autorizimi |

Krahaso versionet me `diff`:

```bash
cd /var/www/myapp/dominubank
diff v1/login.php v2/login.php
```

## Databaza

| Skedari | Kur | Si |
| --- | --- | --- |
| `db/01_databaza.sql` | Para v1 (ose për të rinisur nga e para) | `sudo mysql < db/01_databaza.sql` |
| `db/02_privilegjet.sql` | Para v2 | `sudo mysql < db/02_privilegjet.sql` |
| `db/03_v3_hash.sql` | Para v3 | `sudo mysql < db/03_v3_hash.sql` |
| `db/hash_passwords.php` | Para v3, pas 03 | `php db/hash_passwords.php` |

Kredencialet e databazës për v2 dhe v3 janë te `config/db.php`, jashtë `DocumentRoot`.

## Struktura

```
dominubank/
├── apache/        konfigurimet e Apache (HTTP, HTTPS)
├── config/        kredencialet e databazës (jashtë webroot)
├── db/            skriptet SQL dhe migrimi në hash
├── v0/ v1/ v2/ v3/
```
