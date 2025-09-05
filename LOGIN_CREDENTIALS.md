# 🔐 Login Credentials for Symfony Car Page Builder

## 👤 User Accounts

### 1. Admin Account (Full Access)
- **Email:** `admin@carpagebuilder.com`
- **Password:** `admin123`
- **Role:** ROLE_ADMIN
- **Access:** Full administrative access to all features

### 2. Editor Account (Limited Admin)
- **Email:** `editor@carpagebuilder.com`
- **Password:** `editor123`
- **Role:** ROLE_EDITOR
- **Access:** Can create and edit pages

### 3. Regular User Account
- **Email:** `user@carpagebuilder.com`
- **Password:** `user123`
- **Role:** ROLE_USER
- **Access:** Can view published pages only

## 📄 Sample Pages Created

### Published Pages:
1. **Homepage** (`/home`)
   - Title: Luxury Car Showroom
   - Blocks: Header, Hero Banner, Gallery, Newsletter, Footer
   - Status: Published

2. **About Page** (`/about`)
   - Title: About Our Car Dealership
   - Blocks: Header, Hero Banner, Text Content, Footer
   - Status: Published

3. **Gallery Page** (`/gallery`)
   - Title: Car Gallery
   - Blocks: Header, Gallery (9 images), Call-to-Action Button, Footer
   - Status: Published

4. **Contact Page** (`/contact`)
   - Title: Contact Us
   - Blocks: Header, Contact Form, Demo Request Form, Footer
   - Status: Published

### Draft Pages:
1. **Upcoming Models 2025** (`/upcoming-models-2025`)
   - Title: Upcoming Models 2025
   - Status: Draft (not publicly visible)

## 🚀 Quick Start Guide

### Login as Admin:
1. Go to: http://localhost:8000/login
2. Enter email: `admin@carpagebuilder.com`
3. Enter password: `admin123`
4. You'll be redirected to the Admin Dashboard

### What You Can Do:
- **As Admin:** Create, edit, delete pages, manage users, access all features
- **As Editor:** Create and edit pages, use page builder
- **As User:** View published pages only

### Test the Page Builder:
1. Login as admin
2. Click "Create New Page" or edit existing pages
3. Use drag-and-drop to add blocks
4. Save and publish your changes

## 🎨 Sample Content Details

### Forms Available on Contact Page:
- **Contact Form:** Standard contact form with name, email, phone, subject, message
- **Demo Request Form:** Test drive booking with date/time selection and car model choice

### Car Images:
All pages use high-quality car images from Unsplash, including:
- Luxury sports cars
- Premium sedans
- Electric vehicles
- Classic automobiles

### Newsletter Subscription:
Available on the homepage for collecting user emails

## 📝 Notes

- All passwords are for demonstration purposes only
- In production, use strong, unique passwords
- The admin account has full control over the application
- Sample pages showcase different block types and layouts
- All forms are functional but currently show success messages only (no email sending)

## 🔒 Security Reminder

**IMPORTANT:** These are development credentials. For production:
1. Change all passwords immediately
2. Use strong password policies
3. Enable two-factor authentication if possible
4. Never commit credentials to version control
