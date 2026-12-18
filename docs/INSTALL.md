## Розгортання на чистому сервері / Deployment on a Clean Server

### 1. Встановлення системних пакетів / Install System Packages

```bash
# Оновити список пакетів та встановити Apache, MySQL, PHP, Composer
# Update package list and install Apache, MySQL, PHP, Composer
sudo apt update
sudo apt install -y git curl unzip apache2 libapache2-mod-php mysql-server php-cli php-mysql php-mbstring php-xml php-curl php-gd composer
sudo a2enmod rewrite
sudo systemctl enable --now apache2 mysql
```

### 2. Клонування репозиторію / Clone the Repository

```bash
# Перейти у робочу директорію вебсервера та клонувати проєкт
# Navigate to the web server directory and clone the project
cd /var/www
git clone https://github.com/ruslan-savvin/greatapart
cd /var/www/greatapart
```

### 3. Налаштування бази даних MySQL / MySQL Database Setup

```bash
# Створити базу даних, користувача та імпортувати структуру і початкові дані з deploy/dump.sql
# Create the database, user, and import dump and initial data from deploy/dump.sql
sudo mysql -e "CREATE DATABASE greatapart CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
sudo mysql -e "CREATE USER 'greatapart_user'@'localhost' IDENTIFIED BY 'your_password_here';"
sudo mysql -e "GRANT ALL PRIVILEGES ON greatapart.* TO 'greatapart_user'@'localhost'; FLUSH PRIVILEGES;"
sudo mysql greatapart < /var/www/greatapart/deploy/dump.sql
```

### 4. Налаштування конфігурації / Configuration Setup

```bash
# Скопіювати шаблон конфігурації та заповнити власні налаштування (БД, reCAPTCHA)
# Copy the configuration template and fill in your credentials (DB, reCAPTCHA)
cp .env.example .env
nano .env
```

### 5. Встановлення PHP-залежностей / Install PHP Dependencies (Composer)

```bash
# Встановити продакшн-пакети PHP з оптимізацією автозавантаження
# Install production PHP packages with autoloader optimization
composer install --no-dev --optimize-autoloader
```

### 6. Налаштування прав доступу / Set File Permissions

```bash
# Надати вебсерверу (www-data) права власника на папку проєкту
# Grant the web server user (www-data) ownership of the project directory
sudo chown -R www-data:www-data /var/www/greatapart
```

### 7. Встановлення Headless Google Chrome для генерації PDF / Installing Headless Google Chrome for PDF Generation

This step configures PDF receipt and invoice rendering via **Headless Google Chrome** to ensure accurate rendering of modern CSS layouts, tables, and Cyrillic characters on a headless Linux server.

На цьому етапі налаштовується генерація PDF-квитанцій та рахунків через **Headless Google Chrome**. Це гарантує коректне відображення сучасних CSS-стилів, таблиць, символів валют і кирилиці на сервері без графічної оболонки.

```bash
# 1. Install download utility & Cyrillic-compatible fonts / Встановлення утиліти завантаження та шрифтів із підтримкою кирилиці
sudo apt-get update && sudo apt-get install -y wget fonts-dejavu-core fonts-liberation

# 2. Download, install Google Chrome & clean up / Завантаження, встановлення Google Chrome та видалення інсталятора
wget -O chrome.deb "https://dl.google.com/linux/direct/google-chrome-stable_current_amd64.deb"
sudo apt-get install -y ./chrome.deb
rm -f chrome.deb
```

### 8. Налаштування вебсервера Apache / Configure Apache Web Server

```bash
# Створити та відкрити файл конфігурації віртуального хоста
# Create and open the virtual host configuration file
sudo nano /etc/apache2/sites-available/greatapart.conf
```

```apache
# Вставити конфігурацію віртуального хоста у файл
# Paste the virtual host configuration into the file
<VirtualHost *:80>
    ServerName _
    DocumentRoot /var/www/greatapart

    <Directory /var/www/greatapart>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/greatapart_error.log
    CustomLog ${APACHE_LOG_DIR}/greatapart_access.log combined
</VirtualHost>
```

```bash
# Увімкнути сайт, вимкнути стандартну заглушку та перезапустити Apache
# Enable the site, disable the default page, and restart Apache
sudo a2dissite 000-default.conf
sudo a2ensite greatapart.conf
sudo systemctl restart apache2
```

### 9. Налаштування SSL-сертифіката (HTTPS) / Configure SSL Certificate (HTTPS)

```bash
# Варіант А: Швидкий самопідписаний сертифікат (для роботи по IP-адресі)
# Примітка: Браузер покаже попередження безпеки — натисніть "Додатково" -> "Прийняти ризик і продовжити"
# Option A: Quick self-signed certificate (for IP address access)
# Note: Browser will show a security warning — click "Advanced" -> "Accept the Risk and Continue"
sudo a2enmod ssl
sudo a2ensite default-ssl
sudo sed -i 's|/var/www/html|/var/www/greatapart|g' /etc/apache2/sites-available/default-ssl.conf
sudo systemctl restart apache2

# Варіант Б: Безкоштовний SSL-сертифікат Let's Encrypt (якщо є домен)
# Option B: Free Let's Encrypt SSL certificate (if a domain name is used)
sudo apt install -y certbot python3-certbot-apache
sudo certbot --apache -d your-domain.com
```

### 10. Налаштування фаєрволу (UFW) / Configure Firewall (UFW)

```bash
# Дозволити SSH, вебсервер (HTTP/HTTPS)
# Allow SSH, web server (HTTP/HTTPS)
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Увімкнути фаєрвол та перевірити активні правила
# Enable firewall and check active rules
sudo ufw --force enable
sudo ufw status
```

### 11. Первинне налаштування в адмін-панелі / Initial Admin Panel Configuration

> **Дані для першого входу / Default First Login:**
>
> - **Login:** `1234567891`
> - **Динамічний пароль / Dynamic Code:** `1111` _(працює, коли в `.env` встановлено `AUTH_2FA_ENABLED=false` / works when `AUTH_2FA_ENABLED=false` is set in `.env`)_.
> - Після першого входу змініть дані в профілі, налаштуйте сповіщення (Email / Telegram) та увімкніть `AUTH_2FA_ENABLED=true` у файлі `.env`.
> - After the first login, update your profile details, configure notifications (Email / Telegram), and set `AUTH_2FA_ENABLED=true` in `.env`.

1. Відкрийте у браузері адмін-панель: `https://your-domain.com/admin.php` _(або замініть `your-domain.com` на IP-адресу сервера)_ та увійдіть, використовуючи дані для першого входу. / Open the admin panel in your browser: `https://your-domain.com/admin.php` _(or replace `your-domain.com` with your server's IP address)_ and log in using the default first login.

2. Перейдіть до меню **Дія** та заповніть усі порожні поля відповідно до параметрів вашого сервера у чотирьох розділах налаштувань:

- **Дія -> Налаштування апартаментів -> Налаштування бронювання**
- **Дія -> Налаштування апартаментів -> Канал менеджер**
- **Дія -> Загальні налаштування -> Налаштування**
- **Дія -> Загальні налаштування -> Довідники**

Go to the **Action** menu and fill in all empty input fields according to your server configuration across four settings sections:

- **Action -> Apartment settings -> Booking settings**
- **Action -> Apartment settings -> Channel manager**
- **Action -> General settings -> Settings**
- **Action -> General settings -> Reference**
