## Clone Project
1. Buat folder baru pada folder htdocs atau di folder lainnya.
2. clone project dengan menggunakan cmd, dengan cara : git clone https://github.com/ndhptmh/filament.git .
3. lalu buka projectnya.

## env
1. copy env.example atau ganti menjadi env
2. sesuaikan variable di bawah ini sesuai dengan setup pada database
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_notes
DB_USERNAME=
DB_PASSWORD=

## install dependencies
1. composer install
2. Buat database terlebih dahulu di posgreSQL
3. lalu php artisan migare --seed atau php artisan migrate:fresh --seed (agar reset dbnya)
4. php artisan key:generate

## run project
1. jalankan perintah berikut di terminal php artisan serve
2. akan muncul http://localhost:8000
3. akses dengan menggunakan user :
email : endah@email.com
password : password

## flow project
1. login atau register
2. masuk ke menu notes
3. lalu buat notes dengan salah satu type (public, private, share)
4. jika tipe public akan bisa diakses semua orang  
5. jika tipe share akan bisa diakses oleh orang yang di assign
6. jika private hanya bisa diakses oleh diri sendiri
7. user lain bisa melakukan comment pada note jika mempunyai hak akses untuk melakukan comment

## library yang digunakan
1. yajratable => untuk datatable server side
2. adminlte => untuk tampilan menggunakan adminlte


