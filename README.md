\# FurReal – Pet Adoption Management System



FurReal is a web-based Pet Adoption Management System developed using Laravel, PHP, SQLite, and Tailwind CSS. It helps users browse available pets and submit adoption applications while allowing administrators to manage pets, shelters, adopters, and adoption requests.



\## Technologies Used



\- \*\*Framework:\*\* Laravel

\- \*\*Backend:\*\* PHP

\- \*\*Database:\*\* SQLite

\- \*\*Frontend:\*\* Blade Templates and Tailwind CSS

\- \*\*Authentication:\*\* Laravel Authentication

\- \*\*Development Environment:\*\* Laravel Herd



\## Main Features



\### Public Features

\- Browse available pets.

\- Search pets by name.

\- Filter pets by species.

\- View pet details and shelter information.

\- Read pet care information.

\- View information about FurReal.

\- Register and log in to an account.



\### Adopter Features

\- Submit adoption applications.

\- Provide contact information and address.

\- View adoption application status through the system.



\### Administrator Features

\- Access a protected admin dashboard.

\- View pet, shelter, and adopter statistics.

\- Add, view, edit, and delete pet records.

\- Manage shelter information.

\- View shelter medical records.

\- Review adoption applications.

\- Approve or reject adoption applications.



\## Database Relationships



FurReal uses the following relationships:



1\. \*\*Shelter – Pets:\*\* One-to-Many

2\. \*\*Pets – Adopters:\*\* Many-to-Many through the `pet\_adopter` pivot table.

3\. \*\*Shelter – Medical Records:\*\* Has-Many-Through through Pets.



The adoption pivot table also stores the application status and application date.



\## Installation and Setup



\### Requirements

\- PHP

\- Composer

\- Laravel Herd or another PHP development environment

\- Node.js and npm



\### 1. Clone the Repository



```bash

git clone https://github.com/lakenmaigalano/furreal.git

cd furreal

```



\### 2. Install Dependencies



```bash

composer install

npm install

```



\### 3. Configure Environment



```bash

copy .env.example .env

php artisan key:generate

```



Make sure the database configuration in `.env` uses SQLite.



\### 4. Create the SQLite Database



Create an empty file named `database.sqlite` inside the `database` folder if it does not already exist.



\### 5. Run Migrations and Seeders



```bash

php artisan migrate:fresh --seed

```



This creates the database tables and inserts the sample data.



\### 6. Run the Application



```bash

composer run dev

```



Open the local URL provided by Laravel.



\## Sample Administrator Account



The following account is provided for administrator testing:



\- \*\*Email:\*\* admin@furreal.com

\- \*\*Password:\*\* password123



For demonstration purposes, change the default password before deploying the application.



\## Project Structure



```text

furreal/

├── app/

│   ├── Http/

│   │   ├── Controllers/

│   │   ├── Middleware/

│   │   └── Requests/

│   ├── Models/

│   └── Rules/

├── database/

│   ├── migrations/

│   └── seeders/

├── resources/

│   └── views/

│       ├── admin/

│       ├── adoptions/

│       ├── auth/

│       ├── components/

│       ├── pages/

│       └── pets/

├── routes/

│   └── web.php

└── README.md

```



\## Project Purpose



FurReal aims to provide a simple and organized platform for pet adoption management. It connects people interested in adopting pets with shelters while providing administrators with tools to manage pet information and adoption applications.

