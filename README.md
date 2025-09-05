# 🚗 Symfony Car Page Builder

A powerful drag-and-drop page builder built with Symfony 7+, specifically designed for creating stunning car showcase websites.

## ✨ Features

- **Drag & Drop Builder**: Intuitive visual page builder with real-time preview
- **Car-Themed Components**: Pre-designed blocks optimized for car showcases
- **Form Components**: Contact forms, demo request forms, and newsletter subscriptions
- **Layout Components**: Headers, hero banners, galleries, footers, and more
- **Authentication System**: Role-based access control (ADMIN, EDITOR roles)
- **Version Control**: Keep track of page versions and changes
- **SEO Optimization**: Meta tags and SEO-friendly URLs
- **Responsive Design**: All pages look great on desktop, tablet, and mobile
- **Export/Import**: Export page configurations as JSON for backup or reuse

## 🛠️ Technology Stack

- **Backend**: Symfony 7+, PHP 8.3
- **Database**: MySQL/MariaDB (or SQLite for development)
- **Frontend**: Bootstrap 5, JavaScript, SortableJS
- **Template Engine**: Twig
- **Authentication**: Symfony Security Bundle

## 📋 Requirements

- PHP 8.3 or higher
- Composer
- MySQL/MariaDB (or SQLite)
- Node.js and npm (for frontend assets)

## 🚀 Installation

### 1. Clone the repository
```bash
cd /home/spxlpt171/CascadeProjects/symfony-car-pagebuilder
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Install JavaScript dependencies
```bash
npm install
```

### 4. Configure the database
Edit the `.env` file and update the DATABASE_URL:
```env
# For MySQL
DATABASE_URL="mysql://username:password@127.0.0.1:3306/symfony_car_pagebuilder?serverVersion=8.0.32&charset=utf8mb4"

# For SQLite (development)
# DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
```

### 5. Create the database and schema
```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:create
```

### 6. Build frontend assets
```bash
npm run build
# Or for development with watch mode:
npm run watch
```

### 7. Start the development server
```bash
symfony server:start
# Or use PHP's built-in server:
php -S localhost:8000 -t public
```

### 8. (Optional) Load Sample Data with Fixtures
The application comes with comprehensive sample data including users, pages, and content blocks. To load this data:

```bash
# Install fixtures bundle (if not already installed)
composer require --dev orm-fixtures

# Load sample data into the database
php bin/console doctrine:fixtures:load --no-interaction

# Note: This will purge existing data and load fresh sample data
# To append without purging, use:
php bin/console doctrine:fixtures:load --append
```

#### 🎯 Sample Data Includes:
- **3 User Accounts** (Admin, Editor, Regular User)
- **4 Published Pages** (Homepage, About, Gallery, Contact)
- **1 Draft Page** (Upcoming Models 2025)
- **30+ Content Blocks** demonstrating all block types
- **Page Versions** for each page

#### 📧 Sample User Credentials:
| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| Admin | admin@carpagebuilder.com | admin123 | Full administrative access |
| Editor | editor@carpagebuilder.com | editor123 | Create and edit pages |
| User | user@carpagebuilder.com | user123 | View published pages only |

#### 📄 Sample Pages Created:
- **Homepage** (`/home`) - Hero banner, gallery, newsletter
- **About** (`/about`) - Company story and information
- **Gallery** (`/gallery`) - 9 luxury car images with lightbox
- **Contact** (`/contact`) - Contact form and test drive booking

## 👤 Creating Your First User

### Option 1: Register via the web interface
1. Navigate to `http://localhost:8000/register`
2. Fill in the registration form
3. After registration, you'll need to manually assign admin role

### Option 2: Create an admin user via console
```bash
# Create a custom command or use doctrine fixtures
php bin/console doctrine:query:sql "INSERT INTO user (email, roles, password, first_name, last_name, created_at) VALUES ('admin@example.com', '[\"ROLE_ADMIN\"]', '\$2y\$13\$YourHashedPasswordHere', 'Admin', 'User', NOW())"
```

To assign admin role to existing user:
```bash
php bin/console doctrine:query:sql "UPDATE user SET roles = '[\"ROLE_ADMIN\"]' WHERE email = 'your-email@example.com'"
```

## 📚 Usage

### 1. Admin Dashboard
- Login at `/login` with admin credentials
- Access dashboard at `/admin/dashboard`
- Create new pages from the dashboard

### 2. Creating a Page
1. Click "Create New Page" in admin dashboard
2. Enter page details (title, slug, meta info)
3. Click "Create Page & Open Builder"

### 3. Using the Page Builder
1. **Drag & Drop**: Drag blocks from the sidebar to the canvas
2. **Configure Blocks**: Click the gear icon on any block to edit its settings
3. **Reorder**: Drag blocks within the canvas to reorder
4. **Save**: Click "Save Changes" to save your progress
5. **Publish**: Click "Publish" to make the page live

### 4. Available Block Types

#### Form Components:
- **Contact Form**: Name, email, phone, message with validation
- **Demo Request Form**: Schedule test drives with date/time selection
- **Newsletter Form**: Simple email subscription

#### Layout Components:
- **Header**: Navigation bar with logo and menu
- **Hero Banner**: Large image with text overlay and CTA
- **Gallery**: Grid of car images with lightbox support
- **Text Block**: Rich text content areas
- **Image**: Single image with caption
- **Button**: Call-to-action buttons
- **Footer**: Company info, links, and social media

## 🎨 Default Car Images

The application comes with default car images from Unsplash. You can replace these with your own images by:
1. Editing block settings in the page builder
2. Providing your own image URLs
3. Uploading images to the public directory

## 🔒 Security Roles

- **ROLE_USER**: Basic user, can view published pages
- **ROLE_EDITOR**: Can create and edit pages
- **ROLE_ADMIN**: Full access to all features

## 📦 Project Structure

```
symfony-car-pagebuilder/
├── src/
│   ├── Controller/       # Controllers for admin, frontend, and security
│   ├── Entity/           # Doctrine entities (User, Page, PageBlock, etc.)
│   ├── Form/            # Symfony forms
│   ├── Repository/      # Entity repositories
│   └── Security/        # Authentication components
├── templates/
│   ├── admin/           # Admin dashboard templates
│   ├── frontend/        # Public page templates
│   │   └── blocks/      # Individual block templates
│   └── security/        # Login/register templates
├── public/
│   ├── js/             # JavaScript files including page-builder.js
│   └── css/            # Stylesheets
├── config/             # Symfony configuration
└── var/               # Cache, logs, and database (if using SQLite)
```

## 🚧 Troubleshooting

### Database Connection Issues
- Ensure MySQL/MariaDB is running
- Check database credentials in `.env`
- For SQLite, ensure PHP SQLite extension is installed

### Assets Not Loading
- Run `npm install` to install dependencies
- Build assets with `npm run build`
- Clear cache: `php bin/console cache:clear`

### Permission Issues
- Ensure var/ directory is writable: `chmod -R 777 var/`
- Clear cache: `php bin/console cache:clear`

## 🔄 Version Control

Each page maintains a version history. When you save changes in the page builder:
- A new version is created automatically
- Previous versions are preserved
- Future feature: Restore from previous versions

## 📤 Export/Import Pages

### Export a page:
1. Go to page edit screen
2. Click "Export Page JSON"
3. Save the JSON file

### Import a page:
1. Create a new page
2. Open the page builder
3. Use the import feature (coming soon)

## 🎯 Roadmap

- [ ] Image upload functionality
- [ ] More block types (video, maps, testimonials)
- [ ] A/B testing capabilities
- [ ] Advanced SEO tools
- [ ] Multi-language support
- [ ] Page templates library
- [ ] Analytics integration

## 📝 License

This project is built for demonstration purposes.

## 💡 Tips

1. **Performance**: Use page caching for production
2. **SEO**: Always fill in meta descriptions and keywords
3. **Images**: Optimize images before using them
4. **Mobile**: Always preview pages on mobile devices
5. **Backup**: Regularly export your pages as JSON

## 🤝 Support

For issues, questions, or contributions, please refer to the project documentation or contact the development team.

---

**Built with ❤️ using Symfony 7+ and Bootstrap 5**
