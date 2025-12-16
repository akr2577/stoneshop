# Sacred Stone Inventory Management System

A comprehensive, user-friendly inventory management system for sacred stones (talismans/amulets) with optimized image storage and comprehensive data cataloging.

## Features

### Core Functionality
- **Image Upload & Optimization**: Automatically resize and compress images to 800x800px for efficient storage
- **Auto-Enrichment**: Automatically retrieve origin, metaphysical properties, and chakra information based on stone name
- **Stone Management**: Add, view, and manage up to 3,000 sacred stones
- **Sales Tracking**: Mark stones as sold with one click and maintain complete transaction history
- **Comprehensive Reporting**: View sales statistics, profit margins, and inventory summaries

### Key Pages
1. **Dashboard** (`index.php`) - Overview of inventory and quick stats
2. **Add Stone** (`add_stone.php`) - Form to add new stones with auto-enrichment
3. **Presentation Mode** (`presentation.php`) - Search and display stone details for customer presentation
4. **Sales Reports** (`reports.php`) - Comprehensive sales analytics and transaction history
5. **Full Inventory** (`inventory.php`) - Browse all stones with filtering options

## Installation

### Prerequisites
- XAMPP (or any PHP/MySQL environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- GD Library enabled in PHP

### Setup Instructions

1. **Database Setup**
   ```bash
   # Start MySQL in XAMPP Control Panel
   # Open phpMyAdmin (http://localhost/phpmyadmin)
   # Click "Import" tab
   # Select database/schema.sql file
   # Click "Go" to execute
   ```

   Alternatively, run the SQL file via command line:
   ```bash
   mysql -u root -p < database/schema.sql
   ```

2. **Configuration**
   - The system is pre-configured for XAMPP defaults
   - If needed, edit `config/database.php` to update database credentials:
     - DB_HOST: localhost
     - DB_USER: root
     - DB_PASS: (empty by default)
     - DB_NAME: stoneshop_db

3. **File Permissions**
   - Ensure `uploads/stones/` directory has write permissions
   - The system will auto-create this directory if it doesn't exist

4. **Access the Application**
   - Open your browser and navigate to: `http://localhost/stoneshop/`
   - You should see the dashboard

## Usage Guide

### Adding a New Stone

1. Navigate to "Add Stone" from the dashboard
2. Fill in the required fields:
   - **Stone Code**: Unique alphanumeric ID (e.g., AMETH001)
   - **Stone Name**: Common name (e.g., Amethyst)
   - **Cost Price**: Your purchase price
   - **Selling Price**: Your desired selling price
   - **Image**: Upload a photo (JPG, PNG, or WEBP)
3. Click "Add Stone to Inventory"
4. The system automatically:
   - Optimizes and saves the image with the Stone Code as filename
   - Searches for and adds origin, metaphysical, and chakra information
   - Creates a complete database record

### Presenting Stones to Customers

1. Go to "Search & Present"
2. Enter the Stone Code (e.g., AMETH001)
3. View the complete presentation including:
   - Optimized image
   - Pricing information
   - Origin and source details
   - Metaphysical properties
   - Chakra connections
4. Use "Mark as Sold" button to complete the sale
5. Search for another stone to continue presentations

### Viewing Sales Reports

1. Navigate to "Sales Reports"
2. View comprehensive statistics:
   - Total revenue and profit
   - Number of stones sold
   - Average sale price
   - Profit margins
   - Inventory value
3. Review recent transactions table
4. Print reports using the Print button

## Database Structure

### Main Tables

**stones**
- id (Primary Key)
- stone_code (Unique identifier)
- stone_name
- cost_price
- selling_price
- sale_status (Not Sold/Sold)
- image_filename
- origin_info
- metaphysical_info
- chakra_info
- created_at, updated_at, sold_at

**sales_transactions**
- id (Primary Key)
- stone_id (Foreign Key)
- stone_code
- stone_name
- cost_price
- selling_price
- profit
- sale_date

### Views
- `v_sales_statistics` - Aggregated sales data
- `v_inventory_summary` - Current inventory status

## Technical Specifications

### Image Processing
- Max upload size: 10MB
- Accepted formats: JPG, JPEG, PNG, WEBP
- Auto-resize to: 800x800px (maintains aspect ratio)
- Compression quality: 85%
- Filenames: Set to Stone Code for easy retrieval

### Auto-Enrichment Database
The system includes a comprehensive database of 20+ common sacred stones with detailed information:
- Amethyst, Rose Quartz, Clear Quartz, Citrine
- Black Tourmaline, Lapis Lazuli, Carnelian, Moonstone
- Tiger's Eye, Jade, Labradorite, Aventurine
- Obsidian, Selenite, Hematite, Turquoise
- Malachite, Fluorite, Pyrite, Aquamarine

### System Limits
- Maximum inventory: 3,000 items
- Auto-tracks capacity usage
- Alerts when approaching limit

## File Structure

```
stoneshop/
├── assets/
│   └── css/
│       └── style.css
├── config/
│   ├── config.php
│   └── database.php
├── database/
│   └── schema.sql
├── includes/
│   ├── ImageProcessor.php
│   ├── Stone.php
│   └── StoneEnrichment.php
├── uploads/
│   └── stones/
├── add_stone.php
├── index.php
├── inventory.php
├── presentation.php
└── reports.php
```

## Security Features

- SQL injection protection via prepared statements
- File upload validation (type, size, content)
- Session security settings
- XSS protection with htmlspecialchars()
- CSRF protection recommended for production

## Troubleshooting

### Images not uploading
- Check PHP upload_max_filesize in php.ini
- Verify uploads/stones/ directory exists and is writable
- Ensure GD library is enabled

### Database connection errors
- Verify MySQL is running in XAMPP
- Check database credentials in config/database.php
- Ensure stoneshop_db database exists

### Stone enrichment not working
- This is expected for stones not in the database
- Manually edit stone information if needed
- Add custom stones to StoneEnrichment.php

## Future Enhancements

- User authentication system
- Barcode/QR code generation for stones
- Advanced search and filtering
- Export reports to PDF/Excel
- Multi-user support with roles
- API integration for external stone databases
- Email notifications for low inventory
- Customer management system

## Support

For issues or questions:
1. Check the troubleshooting section
2. Verify all installation steps were completed
3. Check PHP error logs in xampp/php/logs/
4. Review MySQL error logs

## License

This system is provided as-is for inventory management purposes.

---

**Version**: 1.0  
**Last Updated**: December 16, 2025  
**Compatible with**: PHP 7.4+, MySQL 5.7+
