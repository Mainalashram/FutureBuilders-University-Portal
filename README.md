# FutureBuilders - University Information Portal 🎓

## 📌 Project Overview
**FutureBuilders** is a strategic web-based platform designed to assist international students in Turkey. It serves as a centralized hub for university data, registration requirements, and academic examinations (YÖS/SAT).

Developed as a **Computer Engineering Graduation Project**, this repository represents the **Enhanced Version (V2)**. It marks the transition from static concepts to a structured **MVC (Model-View-Controller)** architecture, showcasing a significant evolution in software design and professional development.

## 🚀 Evolution: From Concept (2020) to Architecture (2023)
This version is a complete refactor of the initial 2020 prototype, focusing on scalability and engineering best practices:
* **Modern Framework:** Migrated to **Laravel 10** for robust backend management and security.
* **Database Engineering:** Designed a relational MySQL schema to handle complex data entities.
* **Mobile-First UI:** Integrated Bootstrap 5 to ensure a fully responsive experience for students on the move.
* **Architecture:** Implementation of the MVC pattern to separate concerns and improve maintainability.

## 🛠 Tech Stack
* **Backend:** PHP 8.x (Laravel Framework)
* **Frontend:** HTML5, CSS3 (Custom Styles), JavaScript, Bootstrap 5
* **Database:** MySQL (Relational Schema Design)
* **Environment:** XAMPP, Composer, Git

## 🔑 Key Engineering Features
* **University Portal:** Structured directory for public and private institutions.
* **Comprehensive Guides:** Step-by-step registration workflows and documentation requirements.
* **Relational Data Mapping:** Database tables designed for Admins, Categories, Items, Articles, and Universities.
* **Multilingual Foundation:** The UI is pre-structured to support **English and Arabic** for a global user base.
* **Clean Routing:** Utilization of named routes and group prefixing for professional URL management.

## 🗺 Future Roadmap (The Vision)
As a Computer Engineer, this project is designed for continuous growth:
* **Dynamic Data Migration:** Transitioning static university content to the existing relational MySQL database.
* **Accreditation Filtering:** Adding features to filter universities recognized in specific Arab countries (Kuwait, UAE, etc.).
* **Interactive Admin Dashboard:** Developing a secure backend for real-time content management.
* **Tuition Tracker:** Implementing a dynamic system to track and update private university fees and discounts.

## 📸 Project Preview
### Fully Responsive Home Page
Below is a comparison of how the FutureBuilders Home Page adapts to different screen sizes:

| **Desktop** | **Tablet** | **Mobile** |
|:---:|:---:|:---:|
| <img src="screenshots/desktop.png" width="350"> | <img src="screenshots/tablet.png" width="200"> | <img src="screenshots/mobile.png" width="120"> |
| [desktop.png] | [tablet.png] | [mobile.png] |


## ⚙️ Installation & Setup
1.  **Clone the repository:**
    ```bash
    git clone [https://github.com/Mainalashram/FutureBuilders-University-Portal.git](https://github.com/Mainalashram/FutureBuilders-University-Portal.git)
    ```
2.  **Install dependencies:**
    ```bash
    composer install
    ```
3.  **Environment Setup:**
    -   Rename `.env.example` to `.env`.
    -   Set your database credentials in the `.env` file.
4.  **Finalize Laravel Setup:**
    ```bash
    php artisan key:generate
    php artisan migrate
    php artisan serve
    ```

---
**Main Alashram** *Computer Engineer & Laravel Developer*