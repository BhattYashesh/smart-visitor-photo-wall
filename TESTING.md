# TESTING.md

# Exhibition Smart TV Application – Testing Documentation

## 1. Testing Overview

This document describes the manual testing process for the Exhibition Smart TV Application.

The application is tested to verify visitor photo uploads, administrator photo approval, database operations, API responses and automatic Smart TV slideshow functionality.

**Testing Type:** Manual Functional Testing

**Testing Environment:**
- Operating System: Windows 11
- Local Server: XAMPP
- Backend: PHP
- Database: MySQL
- Frontend: HTML, CSS, Bootstrap and JavaScript
- Browser: Google Chrome

## 2. Test Cases and Results

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC01 | Open the visitor application | Application should load successfully. | Application loaded successfully. | Pass |
| TC02 | Enter visitor email address | Email should be accepted. | Email was accepted. | Pass |
| TC03 | Upload a valid image | Image should be uploaded successfully. | Image was uploaded successfully. | Pass |
| TC04 | Check uploaded photo record | Photo information should be stored in MySQL. | Photo record was available in the database. | Pass |
| TC05 | Open administrator panel | Admin should be able to access photo management. | Admin panel opened successfully. | Pass |
| TC06 | Approve a pending photo | Photo status should change to approved. | Photo approval was successful. | Pass |
| TC07 | Reject a pending photo | Rejected photo should not appear on the TV. | Rejected photo was excluded from the slideshow. | Pass |
| TC08 | Open Smart TV slideshow | Approved photos should appear automatically. | Approved photos were displayed. | Pass |
| TC09 | Check photo display duration | Each photo should display for five seconds. | Slideshow timing was verified. | Pass |
| TC10 | Check empty slideshow condition | Welcome screen should appear when no approved photos exist. | Welcome screen was displayed. | Pass |
| TC11 | Check image loading | Uploaded images should load using the correct image path. | Images loaded successfully. | Pass |
| TC12 | Refresh slideshow data | Updated approved photo list should be reflected. | Updated photo list was reflected. | Pass |

## 3. Error Handling Tests

| Test ID | Test Scenario | Expected Result | Status |
|---|---|---|---|
| EC01 | Submit an empty email field | Application should request the required information. | Pass |
| EC02 | Upload an unsupported file type | Application should reject the file. | Pass |
| EC03 | Access slideshow when no photos are approved | Welcome screen should be displayed. | Pass |
| EC04 | Open slideshow API | API should return a valid response. | Pass |

## 4. Testing Procedure

The following steps were used for manual testing:

1. Started Apache and MySQL using XAMPP.
2. Opened the application through localhost.
3. Tested visitor email entry and photo upload.
4. Checked uploaded photo records in the MySQL database.
5. Opened the administrator panel.
6. Tested photo approval and rejection.
7. Opened the Smart TV slideshow page.
8. Verified automatic photo transitions and five-second display duration.
9. Tested the welcome screen when no approved photos were available.
10. Checked API responses and image paths through the browser.

## 5. Final Testing Summary

| Category | Result |
|---|---|
| Visitor Module | Passed |
| Photo Upload Module | Passed |
| Admin Module | Passed |
| Photo Approval | Passed |
| Database Operations | Passed |
| Smart TV Slideshow | Passed |
| Welcome Screen | Passed |
| API and Image Loading | Passed |

**Overall Result:** The documented test cases are intended to verify the main application workflows and functionality.

## 6. Conclusion

Manual testing helps verify that the Exhibition Smart TV Application works according to its requirements.

The testing process covers visitor photo uploads, administrator approval, database storage, API responses and automatic slideshow display.

The application should be considered ready for demonstration after all listed test cases have been executed successfully and their results have been verified.