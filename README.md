## ETF Portfolio Management Database System 

### Overview

This project is a full-stack web application designed for managing ETF (Exchange Traded Fund) portfolios. It features a hybrid database architecture, utilizing MySQL for structured financial data and MongoDB for unstructured communication data (Support Ticket System).

Developed as the Phase 3 Term Project for CS306: Database Systems at Sabancı University.

### Key Features

1. Hybrid Database Architecture

MySQL (Relational): Handles core financial data, relationships between Providers, ETFs, and Portfolios.

MongoDB (NoSQL): Powers the "Support Ticket System," allowing flexible document storage for user tickets and nested conversation threads without complex joins.

2. Advanced SQL Implementation

Triggers:

Before_ETF_Purchase_Check: Enforces data consistency by preventing the addition of investments dated earlier than the portfolio's creation date.

Stored Procedures:

Add_New_Investment: Encapsulates logic for adding holdings, simplifying the application layer.

Get_Portfolio_Valuation: Performs complex joins and aggregations to calculate real-time portfolio value.

3. User & Admin Interfaces

User Dashboard: View portfolio valuation, buy ETFs, and submit support tickets.

Admin Dashboard: Manage support tickets (reply/resolve) and perform system maintenance.

Danger Zone: Admin-only feature to reset MySQL and MongoDB databases to their initial seed state.

### Technical Stack

Backend: PHP (XAMPP Environment)

Databases:

MySQL: For structured data (Tables: Providers, ETFs, Portfolio, Has_ETF, etc.)

MongoDB: For document-based data (Collection: tickets)

Dependency Management: Composer (for mongodb/mongodb library)

Frontend: HTML5, CSS3, Bootstrap

### Database Schema (MySQL)

The relational part of the system is normalized to ensure data integrity:

Providers: Stores ETF provider details (Vanguard, BlackRock, etc.).

ETFs: Contains financial metrics (Expense Ratio, Dividend Rate, P/E Ratio).

Portfolio: Stores investor profiles and creation dates.

Has_ETF: Junction table linking Portfolios to ETFs with transaction details (Amount, Date).

Top_100_ETFs: Analytical table for ranking performance.

### Installation & Setup

Environment: Ensure XAMPP (or similar) is installed with Apache and MySQL.

MySQL Setup:

Import the CS306_GROUP_17_PHASE3_SQLDUMP.sql file into your MySQL server via phpMyAdmin or CLI.

MongoDB Setup:

Ensure MongoDB is running locally on default port 27017.

Install the PHP MongoDB driver via Composer:

composer require mongodb/mongodb


Configuration:

Update user/db_connect.php and user/mongo_connect.php with your local credentials if necessary.

Run:

Place project files in htdocs and access via localhost/cs306_project/user/index.php.

### License

This project is open-source and available under the MIT License.

Developed by Yusufcan Demirkapı
