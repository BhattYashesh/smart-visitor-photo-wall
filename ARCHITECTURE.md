# ARCHITECTURE.md

# Exhibition Smart TV Application

## 1. Project Overview

The Exhibition Smart TV Application is a web-based system designed to collect visitor photos during exhibitions and display approved photos on a large Smart TV screen.

The application has two main users:

- **Visitor:** Uploads photos using their email address.
- **Administrator:** Reviews uploaded photos and approves or rejects them.

Only approved photos are displayed in the automatic Smart TV slideshow.

---

## 2. Technology Stack Selection

The following technologies were selected for developing this application.

| Technology | Purpose | Reason for Selection |

| HTML5 | Frontend structure | Provides the basic structure of web pages. |
| CSS3 | Styling | Helps create an attractive and user-friendly interface. |
| Bootstrap | Responsive UI | Provides ready-made components and responsive layouts. |
| JavaScript | Client-side functionality | Handles slideshow transitions and dynamic content updates. |
| PHP | Backend development | Handles photo uploads, admin operations and API requests. |
| MySQL | Database | Stores visitor information and photo records. |
| XAMPP | Local server | Provides Apache, PHP and MySQL in one environment. |
| phpMyAdmin | Database management | Makes database creation and management easier. |

### Why This Stack Was Chosen

The project uses simple and commonly available web technologies. PHP and MySQL provide an easy way to handle backend operations and database records, while JavaScript manages the dynamic slideshow.

XAMPP makes local development and testing convenient without requiring paid hosting.

---

## 3. System Architecture

The application follows a simple client-server architecture.

### Main Components

**1. Visitor Interface**
- Accepts visitor email addresses.
- Allows visitors to upload photos.
- Provides upload feedback.

**2. Admin Panel**
- Allows the administrator to view uploaded photos.
- Provides photo approval and rejection functionality.
- Controls which photos are eligible for public display.

**3. PHP Backend**
- Processes visitor requests.
- Handles photo uploads.
- Communicates with the MySQL database.
- Provides approved photo information to the slideshow.

**4. MySQL Database**
- Stores visitor information.
- Stores photo records.
- Maintains photo approval status.

**5. Smart TV Slideshow**
- Retrieves approved photo information.
- Displays photos automatically.
- Changes photos after every five seconds.
- Displays a welcome screen when no approved photos are available.

---

## 4. Architecture Diagram

The following diagram represents the overall application workflow.

```mermaid
flowchart TD
    A[Visitor] --> B[Visitor Interface]
    B --> C[PHP Backend]
    C --> D[(MySQL Database)]
    C --> E[Photo Upload Directory]

    F[Administrator] --> G[Admin Panel]
    G --> C

    D --> H[Photo Approval Status]
    H --> I[Approved Photos API]
    E --> I

    I --> J[JavaScript Slideshow]
    J --> K[Smart TV Display]
    J --> L[Welcome Screen]
```

### Workflow Explanation

1. A visitor enters their email address and uploads a photo.
2. PHP processes the upload and stores the photo in the uploads directory.
3. Visitor and photo information is stored in MySQL.
4. The administrator reviews uploaded photos.
5. The administrator approves or rejects the photos.
6. The slideshow API retrieves approved photo information.
7. JavaScript displays approved photos on the Smart TV.
8. If no approved photos are available, the welcome screen is displayed.

---

## 5. Data Model

The application uses MySQL to maintain visitor and photo information.

### 5.1 Visitors Table

| Field Name | Data Type | Description |

| id | INT (Primary Key) | Unique visitor ID |
| email | VARCHAR(255) | Visitor email address |
| created_at | TIMESTAMP | Visitor registration date |

### 5.2 Photos Table

| Field Name | Data Type | Description |

| id | INT (Primary Key) | Unique photo ID |
| visitor_id | INT (Foreign Key) | References the visitor |
| filename | VARCHAR(255) | Uploaded photo filename |
| status | VARCHAR(20) | Pending, approved or rejected |
| created_at | TIMESTAMP | Photo upload date |

### 5.3 Relationship Between Tables

- One visitor can upload multiple photos.
- Each photo belongs to one visitor.
- The visitor ID connects the Visitors table with the Photos table.
- The photo status determines whether a photo can appear on the Smart TV.

### Data Model Diagram

```mermaid
erDiagram
    VISITORS ||--o{ PHOTOS : uploads

    VISITORS {
        INT id PK
        VARCHAR email
        TIMESTAMP created_at
    }

    PHOTOS {
        INT id PK
        INT visitor_id FK
        VARCHAR filename
        VARCHAR status
        TIMESTAMP created_at
    }
```

**Note:** The above is the logical data model. Actual column names and data types should match the SQL database implementation.

---

## 6. Manual Testing Plan

The following test cases are used to verify the main functionalities of the application.

| Test ID | Test Scenario | Expected Result | Actual Result |
|---|---|---|---|
| TC01 | Open visitor application | Visitor interface should load successfully. | Pass |
| TC02 | Enter visitor email | Email should be accepted and processed. | Pass |
| TC03 | Upload a valid photo | Photo should be uploaded successfully. | Pass |
| TC04 | Open admin panel | Administrator should be able to access photo management. | Pass |
| TC05 | Approve an uploaded photo | Photo status should change to approved. | Pass |
| TC06 | Open Smart TV slideshow | Approved photos should appear automatically. | Pass |
| TC07 | Check slideshow duration | Each photo should display for five seconds. | Pass |
| TC08 | No approved photos available | Welcome screen should appear. | Pass |
| TC09 | Reject an uploaded photo | Rejected photo should not appear on the TV. | Pass |
| TC10 | Refresh slideshow data | Updated approved photo list should be reflected. | Pass |

### Testing Notes

- Testing should be performed using the local XAMPP server.
- The database connection must be active.
- Photos should be tested with valid image formats.
- Both approved and rejected photo scenarios should be checked.
- The slideshow should be tested in a browser's full-screen mode.

**Note:** The actual result column above is a sample test record. Keep the Pass results only for test cases you have personally executed and verified. Otherwise, mark them as Not Tested or Pending.

---

## 7. Security and Validation Considerations

The following security measures should be considered:

1. Validate uploaded files using their actual file type.
2. Allow only supported image formats.
3. Limit the maximum photo upload size.
4. Use prepared statements for database operations.
5. Restrict admin functionality to authorized users.
6. Prevent visitors from directly accessing administrative operations.
7. Store uploaded files using unique filenames.

---

## 8. Future Enhancements

The application can be improved with the following features:

- QR code-based visitor photo uploads.
- Multiple administrator accounts.
- Cloud-based photo storage.
- Live deployment on a hosting server.
- Advanced photo filtering and management.
- Display customization for different exhibitions.

---

## 9. Conclusion

The Exhibition Smart TV Application uses a simple client-server architecture with PHP and MySQL. It provides an organized process for collecting visitor photos, reviewing them through an administrator and displaying approved photos automatically on a Smart TV.

The selected technology stack keeps the application easy to develop, maintain and extend in the future.