# Accounting App

A simple accounting/expense tracker built with **PHP** and **MySQL**.

Built using a simple MVC pattern in PHP. This app allows users to register, log in, and manage their expenses. Users can view and filter all expenses, and also download reports as PDF files based on the filters applied.

---

## 🚀 Tech Stack

- **Backend:** PHP (PDO)
- **Database:** MySQL
- **PDF Reports:** [mpdf/mpdf](https://github.com/mpdf/mpdf)

---

## 🛠️ Installation

1. **Clone the repository**
   ```sh
   git clone https://github.com/G-eat/accounting.git
   cd accounting
   ```

2. **Install dependencies**
   ```sh
   composer install
   ```

3. **Database Setup**  
   - Default DB connection:  
     - Host: `localhost`  
     - DB Name: `accounting`  
     - User: `root`  
     - Password: `""` (empty)
   - To change, copy `.env.example` to `.env` and edit as needed:
     ```sh
     cp .env.example .env
     ```
   - Example `.env` keys:
     ```
     DB_HOST=localhost
     DB_NAME=accounting
     DB_USER=root
     DB_PASS=
     ```

4. **Import the SQL file**  
   - Download and import the SQL file from: [SQL File](https://github.com/G-eat/accounting/blob/main/DatabaseFiles/accounting.sql)
   - Example (using MySQL CLI):
     ```sh
     mysql -u root -p accounting < path/to/accounting.sql
     ```


5. **Start Server**
    -After completing the installation steps, you can start the PHP built-in server with:
    ```sh
    php -S localhost:8000
    ```

Then open [http://localhost:8000](http://localhost:8000) in your browser.
---

## 📄 Infos

- **SQL File:** [Download Link](https://github.com/G-eat/accounting/raw/main/DatabaseFiles/accounting.sql)  
- **DB Schema:** [View Schema](https://github.com/G-eat/accounting/raw/main/DatabaseFiles/DBSchema.pdf)  
  _(You can find these in the `DatabaseFiles` folder)_

- **App Video:** [App Video](https://github.com/G-eat/accounting/raw/main/Videos/app.mp4)  
- **Code Video:** [Code Video](https://github.com/G-eat/accounting/raw/main/Videos/code.mp4)  
  _(You can find these in the `Videos` folder)_

---

## 📢 Notes

- Make sure PHP, Composer, and MySQL are installed and running.
- For PDF export, [mpdf/mpdf](https://github.com/mpdf/mpdf) is used.

---

**Enjoy