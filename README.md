# نظام إدارة المواد الغذائية (إمداد، استهلاك، تخزين)
==========================

### Overview & Project Purpose

نظام إدارة المواد الغذائية (إمداد، استهلاك، تخزين) هو تطبيق إلكتروني مصمم لتحسين إدارة المواد الغذائية في المنشآت المختلفة. يهدف هذا النظام إلى تسهيل إدارة الإمدادات، والاستهلاك، والتخزين، مما يؤدي إلى تحسين كفاءة العمليات وتقليل التكاليف.

### Project Structure Mapping


.
├── app
│   ├── __init__.py
│   ├── models
│   │   ├── __init__.py
│   │   ├── material.py
│   │   └── ...
│   ├── routes
│   │   ├── __init__.py
│   │   ├── material_routes.py
│   │   └── ...
│   ├── services
│   │   ├── __init__.py
│   │   ├── material_services.py
│   │   └── ...
│   └── ...
├── config
│   ├── __init__.py
│   ├── database.py
│   └── ...
├── docker-compose.yml
├── Dockerfile
├── requirements.txt
└── ...


### Running the Environment using Docker-compose up

1. **Install Docker and Docker Compose**: Ensure you have Docker and Docker Compose installed on your system.
2. **Clone the Repository**: Clone this repository to your local machine using `git clone`.
3. **Navigate to the Project Directory**: Navigate to the project directory using `cd`.
4. **Build and Run the Containers**: Run the following command to build and run the containers:
   bash
docker-compose up --build

5. **Access the Application**: Once the containers are up and running, access the application using your web browser at `http://localhost:5000`.

### Modules, Tables, and Roles

#### Modules

* إمداد (Supply)
* استهلاك (Consumption)
* تخزين (Storage)

#### Tables

* **إمداد**:
 + `material_id` (primary key)
 + `name`
 + `quantity`
 + `supplier`
* **استهلاك**:
 + `consumption_id` (primary key)
 + `material_id` (foreign key referencing إمداد)
 + `quantity`
 + `date`
* **تخزين**:
 + `storage_id` (primary key)
 + `material_id` (foreign key referencing إمداد)
 + `quantity`
 + `location`

#### Roles

* **admin**: يمكن للعاملين في هذا الدور إدارة جميع الأجزاء من النظام.
* **supervisor**: يمكن للعاملين في هذا الدور إدارة الإمدادات والاستهلاك.
* **user**: يمكن للعاملين في هذا الدور إدارة تخزين المواد الغذائية.

### Contact Developer Details

* **Developer Name**: [Your Name]
* **Email**: [your email]
* **Phone**: [your phone number]
* **GitHub**: [your GitHub profile URL]

Note: Please replace the placeholders with your actual details.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
