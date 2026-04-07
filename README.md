# **🧪 Dockerized Frontend \+ MySQL Project**

## **📌 Project Overview**

This project demonstrates how to build a simple containerized web application where:

* A static HTML form collects user data  
* PHP processes the data  
* MySQL stores the data  
* Everything runs using Docker 🐳

---

## **🏗️ Architecture**

Browser → PHP (Apache) → MySQL

---

## **🛠️ Technologies Used**

* HTML  
* PHP  
* MySQL  
* Docker  
* Docker Compose

---

## **📁 Project Structure**

.  
├── Dockerfile  
├── docker-compose.yml  
├── index.html  
├── submit.php

---

## **⚙️ Prerequisites**

Make sure you have installed:

* Docker  
* Docker Compose

Check:

docker \--version  
docker-compose \--version

---

## **🚀 Step-by-Step Setup Guide**

### **1️⃣ Clone Repository**

```
git clone https://github.com/SACHIN-ST3/docker-frontend-mysql-project.git
```
```
cd docker-frontend-mysql-project
```
---

### **2️⃣ Start Containers**
```
docker-compose up -d --build
```

Copy MySQL container ID:
```
docker ps
```
```
docker exec -it <container_id> mysql -u root -p
```
Password:  root


## **✅ Step 2: Select Database**
```
USE testdb;
```
---

## **✅ Step 3: Create Table (IMPORTANT)**
```
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100)
);
```
---

### **3️⃣ Open Application**

Go to browser:

http://localhost:8080

---

### **4️⃣ Insert Data**

* Enter Name & Email  
* Click Submit  
* Data will be stored in MySQL ✅

---

### **5️⃣ Verify Data in MySQL**
```
docker ps
```
Copy MySQL container ID:
```
docker exec -it <container_id\> mysql -u root -p
```
Password:  root



Then run:
```
USE testdb;
```
``` 
SELECT * FROM users;
```
---

## **🔄 Stop Project**

docker-compose down

---

---

## **🧠 How This Project Works**

1. User fills HTML form  
2. Data is sent to `submit.php`  
3. PHP connects to MySQL container  
4. Data is inserted into `users` table  
5. Page redirects back to form

---

---

