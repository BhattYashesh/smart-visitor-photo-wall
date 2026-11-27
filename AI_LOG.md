# AI_LOG.md

# Exhibition Smart TV Application

## 1. Introduction

AI tools were used during the development of the Exhibition Smart TV Application to understand requirements, plan the application structure, generate code suggestions, troubleshoot errors and improve functionality.

The following section documents the important prompts used, AI suggestions, mistakes identified and corrections made during development.

## 2. Key AI Prompts and Instructions

### Prompt 1: Application Planning
**Prompt:**
"Help me plan a web-based Exhibition Smart TV Application where visitors can upload photos and an administrator can approve them before displaying them on a Smart TV."

**AI Assistance:**
AI helped identify the main modules, including visitor photo uploads, admin management, photo approval and automatic slideshow display.

**Outcome:**
The basic application structure and workflow were finalized.

### Prompt 2: Technology Stack Selection
**Prompt:**
"Suggest a suitable technology stack for developing this application using simple technologies such as PHP, JavaScript, HTML, CSS and MySQL. Avoid advanced frameworks."

**AI Assistance:**
AI suggested PHP for backend operations, MySQL for database management, JavaScript for slideshow functionality and Bootstrap for the user interface.

**Outcome:**
A simple and manageable technology stack was selected.

### Prompt 3: Database Planning
**Prompt:**
"Help me design a MySQL database to store visitor email addresses, uploaded photo details and photo approval status."

**AI Assistance:**
AI helped plan the database structure and relationships between visitor information and uploaded photos.

**Outcome:**
A database structure was prepared to manage visitor records and photo information.

### Prompt 4: Admin Photo Approval
**Prompt:**
"Create an admin functionality where uploaded visitor photos can be reviewed and approved before appearing on the Smart TV slideshow."

**AI Assistance:**
AI suggested implementing photo approval status so that only approved photos are returned to the slideshow.

**Outcome:**
A photo verification workflow was planned.

### Prompt 5: Automatic Slideshow
**Prompt:**
"Create a JavaScript slideshow that automatically displays approved photos on a Smart TV, with each photo displayed for five seconds."

**AI Assistance:**
AI provided JavaScript logic for automatically changing photos after the specified duration.

**Outcome:**
The automatic slideshow functionality was developed.

### Prompt 6: Welcome Screen
**Prompt:**
"If there are no approved photos available, display a welcome screen instead of showing an empty or broken slideshow."

**AI Assistance:**
AI suggested checking the photo list before starting the slideshow and displaying a welcome screen when the list is empty.

**Outcome:**
A better empty-state experience was planned and implemented.

## 3. AI Mistakes and Corrections

### Case 1: Incorrect Image Path in Slideshow

**AI Mistake:**
AI suggested an incorrect relative image path in the slideshow API, which caused uploaded photos not to load correctly on the Smart TV screen.

**How I Identified It:**
I checked the image URL returned by the slideshow API and tried opening the image directly in the browser. The image path was incorrect.

**How I Fixed It:**
I corrected the relative image path in `api/slideshow-feed.php` and verified that the image URL pointed to the correct uploads directory.

**Learning:**
Always verify image paths and API responses in the browser instead of blindly accepting AI-generated code.

### Case 2: Incorrect Slideshow Data Handling

**AI Mistake:**
An initial AI-generated slideshow implementation did not properly handle the situation where no approved photos were returned by the API.

**How I Identified It:**
I tested the slideshow without approved photos and noticed that the expected welcome screen was not displayed correctly.

**How I Fixed It:**
I updated the JavaScript logic to check whether the API returned an empty photo list. If no photos are available, the application displays the welcome screen instead of starting the slideshow.

**Learning:**
AI-generated code must be tested with different situations, including empty data and normal data.

## 4. Conclusion

AI was used as a development assistant throughout the project for planning, coding suggestions and debugging. However, AI-generated solutions were not accepted without testing. Errors were identified through practical testing and corrected manually.

This helped improve my understanding of PHP, JavaScript, MySQL, API responses and debugging techniques.