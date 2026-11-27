# ASSUMPTIONS.md

# Exhibition Smart TV Application

## 1. Project Overview

The Exhibition Smart TV Application is a web-based application designed to display visitor-uploaded photos on a large Smart TV screen during exhibitions and events.

Visitors can upload their photos using the application. The administrator reviews and approves uploaded photos, and only approved photos are displayed in an automatic slideshow on the Smart TV.

## 2. Assumptions and Gap Filling

The following assumptions and decisions were made to fill the gaps in the project requirements.

| No. | Gap / Requirement | Selected Option | Reason for Selection |

| 1 | Backend Technology | PHP | PHP is easy to integrate with MySQL and suitable for server-side operations. |
| 2 | Database | MySQL | It efficiently stores visitor details, email addresses and photo information. |
| 3 | Frontend Technology | HTML5, CSS3, Bootstrap | These technologies help create a clean, attractive and user-friendly interface. |
| 4 | Interactive Functionality | JavaScript | It handles slideshow transitions and dynamic photo display. |
| 5 | Local Server | XAMPP | It provides Apache, PHP and MySQL in one environment. |
| 6 | Visitor Identification | Email Address | Email helps identify visitors and associate their uploaded photos with them. |
| 7 | Photo Verification | Admin Approval | It ensures that inappropriate or unwanted photos are not displayed publicly. |
| 8 | Photo Display | Automatic Slideshow | It continuously displays approved photos without requiring manual intervention. |
| 9 | Photo Display Duration | 5 Seconds | It provides sufficient viewing time while keeping the slideshow engaging. |
| 10 | Empty Screen Handling | Welcome Screen | It maintains a professional appearance when no approved photos are available. |
| 11 | Admin Management | Single Admin Account | It keeps photo approval and application management simple and controlled. |
| 12 | Deployment | Localhost (XAMPP) | It allows development and testing without requiring paid hosting. |

## 3. Additional Features Considered

The following additional features were considered to improve the application's functionality and user experience.

### 3.1 Automatic Photo Refresh
Newly approved photos can be reflected in the slideshow without manually restarting the TV display.

### 3.2 Email-Based Photo History
Returning visitors can use their email address to identify themselves and access their previously uploaded photos.

### 3.3 Full-Screen TV Display
The slideshow can run in full-screen mode to provide a better viewing experience on large exhibition screens.

## 4. Technology Stack

- **Frontend:** HTML5, CSS3, Bootstrap
- **Backend:** PHP
- **Database:** MySQL
- **Scripting:** JavaScript
- **Local Development Environment:** XAMPP
- **Database Management:** phpMyAdmin

## 5. Setup and Execution Assumptions

1. XAMPP must be installed on the local computer.
2. Apache and MySQL services must be running.
3. The project folder must be placed inside the `htdocs` directory.
4. The required MySQL database must be imported through phpMyAdmin.
5. Database credentials must be configured correctly in the PHP configuration file.
6. The application must be accessed through the local server using `http://localhost/`.
7. A web browser must be available to run the visitor and admin interfaces.
8. The Smart TV or display device must be able to access the application through a browser.

## 6. Deployment Status

The application is currently intended to run on a local XAMPP server.

Public deployment is not yet available. Deployment to a live hosting server can be considered as a future enhancement.

## 7. Conclusion

These assumptions and decisions were made to keep the Exhibition Smart TV Application simple, affordable, easy to maintain and suitable for real-world exhibition environments. The selected technologies and additional features aim to provide a smooth experience for visitors and administrators.