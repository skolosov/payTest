# инструкция по запуску 
### 1. Зависимости
```bash
composer install
```
### 2. Миграции
```bash
php artisan migrate:fresh --seed
```

### 3. Генерация ключа 
```bash
php artisan key:generate
```   

# Тест приложения

### Пополнение 
```bash
php artisan balance:credit
```
### Вывод
```bash
php artisan balance:debit
```
### Баланс
```bash
php artisan balance:get
```
