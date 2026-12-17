# Anthill Silverfields – Real Estate Landing Page

A premium, responsive real estate landing page developed using Core PHP, HTML5, CSS3, and JavaScript as part of the Akriveia technical assessment.

The project focuses on delivering a modern, visually engaging, interactive, and user-friendly experience for a premium plotted residential development.

## 1. Project Overview

The Anthill Silverfields landing page showcases the residential project, its configurations, location advantages, amenities, master plan, sustainability initiatives, and contact information.

The website combines modern UI/UX design, interactive components, smooth animations, responsive layouts, and server-side form validation.

## 2. Technologies Used

| Technology              | Purpose                                         |
| ----------------------- | ----------------------------------------------- |
| PHP                     | Server-side processing and reusable components  |
| HTML5                   | Semantic website structure                      |
| CSS3                    | Styling, responsive layouts and animations      |
| JavaScript (Vanilla JS) | Interactive functionality and dynamic behaviour |
| Lucide Icons            | Lightweight SVG icons                           |
| Font Awesome            | Social media icons                              |
| PHP Sessions            | CSRF protection and form feedback               |
| Apache                  | Local web server                                |

## 3. Development Tools

- Visual Studio Code – Code development and editing
- XAMPP – Local PHP and Apache environment
- Google Chrome – Browser testing
- Chrome Developer Tools – Debugging and responsive inspection
- Git and GitHub – Version control and source code submission

## 4. Key Features

### Header and Navigation

- Responsive navigation menu
- Sticky header with shrink-on-scroll behaviour
- Animated mobile hamburger menu
- Navigation hover effects
- Get Cost Sheet button with shine animation
- Smooth section navigation

### Hero Section

- Premium cinematic background image
- Slow background zoom animation
- Elegant typography and overlay design
- Transparent glass-style enquiry form
- Floating input labels
- Explore Project and Book a Site Visit buttons

### Project Overview

- Project highlights and statistics
- Animated numerical counters
- Brochure download or request functionality
- Interactive image presentation

### Plot Configurations

- Interactive plot selection
- Dynamic plot dimensions and area display
- Get Price enquiry popup
- Interactive hover effects

### Location Advantages

- Responsive two-column layout
- Location reference map
- Map hover zoom animation
- Animated decorative map borders
- Expandable location accordion
- Category-based icons and connectivity information

### Amenities

- SVG outline icons
- Animated icon drawing effects
- Scroll-triggered animations
- Interactive amenity cards
- Responsive grid layout

### Interactive Master Plan

- Zoom in and zoom out controls
- Zoom percentage indicator
- Reset functionality
- Fullscreen viewing
- Drag and pan functionality
- Responsive image viewer

### Clubhouse

- Interactive image gallery
- Automatic gallery transitions
- Navigation controls
- Image hover animations

### Sustainability

- Visual presentation of sustainability initiatives
- Rainwater harvesting information
- Underground utility information
- Responsive content layout

### About Us

- Cinematic parallax background
- Glass-style content panel
- Scroll-triggered animations
- Animated decorative elements

### Frequently Asked Questions

- Numbered accordion design
- Expandable questions and answers
- Smooth transitions

### Contact and Site Visit

- Interactive contact section
- General enquiry form
- Site visit request form
- Tab-based form switching
- Location map
- Server-side form validation
- Submission feedback messages

### Footer

- Responsive four-column layout
- Quick navigation links
- Social media icons
- Office contact information
- Site visit navigation
- Project disclaimer and RERA information

## 5. UI/UX and Animation Features

- Cinematic image zoom
- Parallax scrolling
- Scroll-triggered reveal animations
- Floating form labels
- Button reflection and shine effects
- Glassmorphism
- SVG line drawing animations
- Animated counters
- Interactive hover effects
- Smooth accordion transitions
- Responsive CSS Grid and Flexbox layouts
- Reduced-motion accessibility support

## 6. Project Structure

```text
akriveia-php/
│
├── index.php
├── functions.php
├── contact.php
├── footer.php
├── README.md
│
└── assets/
    ├── css/
    │   └── style.css
    │
    ├── js/
    │   └── script.js
    │
    └── images/
        ├── logo.png
        ├── hero.jpg
        ├── highlights.jpg
        ├── location.jpg
        └── Other project images
```

### File Responsibilities

| File           | Description                                                 |
| -------------- | ----------------------------------------------------------- |
| index.php      | Main landing page and website sections                      |
| functions.php  | Reusable PHP functions, asset rendering and form components |
| contact.php    | Server-side form processing and validation                  |
| footer.php     | Footer layout and supporting JavaScript                     |
| style.css      | Website styling, animations and responsive layouts          |
| script.js      | Client-side interactions and dynamic functionality          |
| assets/images/ | Website images and visual resources                         |

## 7. System Requirements

To run this project locally, the following software is required:

- PHP 8.0 or later recommended
- Apache web server or PHP built-in development server
- A modern web browser
- Internet connection for externally hosted icon libraries

XAMPP is recommended for easy local setup.

No Node.js, npm, Composer, or database configuration is required for the current implementation.

## 8. Installation and Local Setup

### Method 1: Using XAMPP (Recommended)

#### Step 1: Install XAMPP

Download and install XAMPP from:

[https://www.apachefriends.org/](https://www.apachefriends.org/)

#### Step 2: Download the Project

Download the project from the submitted GitHub repository using the **Code → Download ZIP** option.

Extract the downloaded ZIP file.

Alternatively, clone the repository using Git and the repository URL.

#### Step 3: Move the Project Folder

Rename the extracted project folder to:

```text
akriveia-php
```

Move the folder into the XAMPP `htdocs` directory.

For Windows:

```text
C:\xampp\htdocs\akriveia-php
```

For macOS with a standard XAMPP installation:

```text
/Applications/XAMPP/xamppfiles/htdocs/akriveia-php
```

Ensure that `index.php` is directly inside the project folder.

#### Step 4: Start Apache

1. Open the XAMPP Control Panel.
2. Locate the Apache module.
3. Click Start.
4. Ensure Apache is running successfully.

MySQL is not required for this project.

#### Step 5: Run the Project

Open a web browser and navigate to:

```text
http://localhost/akriveia-php/
```

The Anthill Silverfields landing page should now be displayed.

If Apache is configured to use an alternative port, such as 8080, use:

```text
http://localhost:8080/akriveia-php/
```

### Method 2: Using the PHP Built-in Server

This method can be used if PHP is already installed on the system.

Open a terminal inside the project folder.

Check the PHP installation:

```bash
php -v
```

Start the development server:

```bash
php -S localhost:8000
```

Open the following URL in a browser:

```text
http://localhost:8000/
```

To stop the server, press `Ctrl + C` in the terminal.

PHP does not require a separate compilation or build step for this project.

## 9. Form Handling and Security

The website includes the following forms:

- Get Cost Sheet enquiry
- General contact enquiry
- Site visit request

The forms use PHP-based server-side processing.

Security and validation features include:

- CSRF token protection
- PHP session management
- Required field validation
- Email address validation
- Input length restrictions
- HTML output escaping
- Success and error feedback messages

The current implementation demonstrates form submission and validation functionality. Database storage, email delivery, CRM integration, and automated appointment confirmation are not configured.

## 10. Responsive Design

The website is designed to support:

- Desktop computers
- Laptops
- Tablets
- Mobile devices

Responsive layouts are implemented using CSS media queries, Flexbox, Grid, and flexible image containers.

## 11. External Dependencies

The project uses the following externally hosted icon libraries:

- Lucide Icons – [https://lucide.dev/](https://lucide.dev/)
- Font Awesome – [https://fontawesome.com/](https://fontawesome.com/)

An active internet connection is recommended to ensure these icons load correctly.

The main website assets are stored locally within the project directory.

## 12. Testing Guide

The following functionality can be reviewed after running the project:

- Header navigation and smooth scrolling
- Sticky header behaviour
- Mobile hamburger menu
- Hero section animations
- Enquiry form validation
- Plot configuration selection
- Get Price popup
- Location accordion
- Map hover zoom
- Amenities animations
- Master plan zoom, reset, drag and fullscreen controls
- Clubhouse gallery
- FAQ accordion
- Contact and site visit form switching
- Responsive layouts using browser developer tools

## 13. Troubleshooting

| Issue                          | Solution                                                                 |
| ------------------------------ | ------------------------------------------------------------------------ |
| Localhost is not opening       | Ensure Apache is running                                                 |
| Apache fails to start          | Check for port conflicts                                                 |
| PHP code appears as plain text | Open the project through localhost instead of opening PHP files directly |
| Page not found                 | Verify the project folder name and htdocs location                       |
| Images are not loading         | Verify the assets directory and image filenames                          |
| Icons are not visible          | Check the internet connection                                            |
| CSS changes are not reflected  | Perform a hard refresh using Ctrl + F5                                   |
| Form session errors            | Ensure PHP sessions are enabled                                          |

## 14. Future Enhancements

- Database integration for enquiry management
- Email notifications
- CRM integration
- Automated site visit scheduling
- Verified location and project information
- Production deployment
- Additional accessibility and performance testing

## 15. Developer

**Monisha Sathyanarayanan**

Software Developer



## 16. Disclaimer

This project was developed for technical assessment and demonstration purposes. Project images, branding, and real estate content are used for the assessment.

The current implementation is a custom PHP landing page prototype and is not intended to be treated as an official production real estate website.

---

**Thank you for reviewing this project.**
