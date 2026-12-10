# DUHIGURE MU MIRYANGO Application

## Project Overview
**DUHIGURE MU MIRYANGO** is a Family-Level Performance Contract (Imihigo) Management System developed for Gatunda Sector. The application enables families to register their information, create performance contracts, assign individual and shared duties, and allows administrators to manage records and generate reports.

## Project Objectives
- Provide a public information portal about the DUHIGURE MU MIRYANGO program
- Enable family registration with head of household and location details
- Manage family members with personal information and relationships
- Create and manage family performance contracts (Imihigo)
- Assign individual performance duties to family members
- Define shared family responsibilities
- Provide administrator dashboard with CRUD operations
- Generate comprehensive family performance reports

## Technologies Used
- **Backend**: PHP 8+ (Procedural)
- **Database**: MySQL 8+ with MySQLi extension
- **Frontend**: HTML5, Vanilla CSS3, Minimal JavaScript (ES6)
- **Server**: Apache (via XAMPP)
- **Font**: Inter (Google Fonts)

## System Requirements
- XAMPP (Apache + MySQL)
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Modern web browser (Chrome, Firefox, Edge, Safari)

## Project Structure
```
Byiringiro_JeanBosco_25rp00721_PhPExam/
├── index.php              # Public homepage
├── register.php           # Family registration (public)
├── login.php              # Admin login
├── logout.php             # Admin logout
├── dashboard.php          # Admin dashboard with statistics
├── families.php           # Manage families (CRUD)
├── members.php            # Manage family members (CRUD)
├── imihigo.php            # Manage contracts & duties (CRUD)
├── reports.php            # Generate family reports
├── get_members.php        # AJAX endpoint for member filtering
├── header.php             # Shared header with navigation
├── footer.php             # Shared footer
├── session.php            # Session management
├── db.php                 # Database connection
├── style.css              # Complete stylesheet
├── 25RP00721_Imihigo_Exam.sql  # Database schema
└── README.md              # This file
```

## Database

### Database Name
`25RP00721_Imihigo_Exam`

### Tables

#### `admins`
Administrator accounts for system access
- `id` (INT, PK, AI)
- `username` (VARCHAR(50), UNIQUE)
- `email` (VARCHAR(100), UNIQUE)
- `password` (VARCHAR(255), hashed)

#### `families`
Family registration records
- `id` (INT, PK, AI)
- `head_name` (VARCHAR(100))
- `contact` (VARCHAR(20))
- `email` (VARCHAR(100), nullable)
- `sector` (VARCHAR(50))
- `cell` (VARCHAR(50))
- `village` (VARCHAR(50))
- `other_details` (TEXT, nullable)
- `created_at` (TIMESTAMP)

#### `family_members`
Individual family members
- `id` (INT, PK, AI)
- `family_id` (INT, FK → families.id, CASCADE DELETE)
- `first_name` (VARCHAR(50))
- `last_name` (VARCHAR(50))
- `gender` (VARCHAR(10))
- `dob` (DATE)
- `relationship` (VARCHAR(50))
- `other_info` (TEXT, nullable)

#### `contracts`
Family performance contracts (Imihigo)
- `id` (INT, PK, AI)
- `family_id` (INT, FK → families.id, UNIQUE, CASCADE DELETE)
- `title` (VARCHAR(150))
- `description` (TEXT, nullable)
- `created_at` (TIMESTAMP)

#### `individual_duties`
Individual performance duties assigned to members
- `id` (INT, PK, AI)
- `contract_id` (INT, FK → contracts.id, CASCADE DELETE)
- `member_id` (INT, FK → family_members.id, CASCADE DELETE)
- `description` (TEXT)
- `target` (VARCHAR(150), nullable)
- `deadline` (DATE, nullable)
- `status` (VARCHAR(30), default 'Pending')

#### `shared_duties`
Shared family responsibilities
- `id` (INT, PK, AI)
- `contract_id` (INT, FK → contracts.id, CASCADE DELETE)
- `description` (TEXT)
- `target` (VARCHAR(150), nullable)
- `deadline` (DATE, nullable)
- `status` (VARCHAR(30), default 'Pending')

### Relationships
- `families` 1:N `family_members`
- `families` 1:1 `contracts`
- `contracts` 1:N `individual_duties`
- `contracts` 1:N `shared_duties`
- `family_members` 1:N `individual_duties`

## Installation Instructions

### 1. Install XAMPP
1. Download XAMPP from https://www.apachefriends.org/
2. Install with default settings (Apache, MySQL, PHP)
3. Start XAMPP Control Panel
4. Start **Apache** and **MySQL** services

### 2. Import Database
**Option A: phpMyAdmin (Recommended)**
1. Open http://localhost/phpmyadmin
2. Click **Import** tab
3. Choose file: `25RP00721_Imihigo_Exam.sql`
4. Click **Go**

**Option B: Command Line**
```bash
cd C:\xampp\mysql\bin
mysql.exe -u root < C:\xampp\htdocs\Byiringiro_JeanBosco_25rp00721_PhPExam\25RP00721_Imihigo_Exam.sql
```

### 3. Deploy Application
1. Copy the project folder to XAMPP htdocs:
   ```
   C:\xampp\htdocs\Byiringiro_JeanBosco_25rp00721_PhPExam\
   ```
2. Verify `db.php` uses correct credentials:
   ```php
   $conn = mysqli_connect("localhost", "root", "", "25RP00721_Imihigo_Exam");
   ```

### 4. Run Application
Open browser and navigate to:
```
http://localhost/Byiringiro_JeanBosco_25rp00721_PhPExam/
```

## Administrator Login

### Default Credentials
- **Username**: `25rp00721`
- **Password**: `12345`

### Login Process
1. Click "Admin Login" in navigation or go to `/login.php`
2. Enter username and password
3. On success, redirected to dashboard
4. Session persists until logout

### Security Notes
- Passwords stored using `password_hash()` (bcrypt)
- Verified using `password_verify()`
- Session-based authentication
- Protected pages redirect to login if not authenticated

## Application Navigation

### User Categories and Privileges

| User | Role and Access |
|------|-----------------|
| Visitors | Read program information and the user guide on the public homepage. No login; cannot view or modify records. |
| Families / Population | Submit the public family registration form (`register.php`). Members are added through `add_member.php`, and the family creates its own performance contract and duties through `create_contract.php`. |
| Intore mu Ikoranabuhanga | Assists families with entering information into the system (in person, using the forms together with the family). Has no separate login, account, dashboard, or administrator privileges; the family remains responsible for its information and commitments. |
| Administrator / Administrative Authority | Full access after login: dashboard statistics, CRUD on families, members, contracts and duties, and reports. All administration pages are protected by `require_login()`. |

### Public Pages (No Login Required)
| Page | URL | Description |
|------|-----|-------------|
| Home | `/index.php` | Program info, purpose, how it works, features |
| Register Family | `/register.php` | Public family registration form |

### Admin Pages (Login Required)
| Page | URL | Description |
|------|-----|-------------|
| Dashboard | `/dashboard.php` | Statistics, recent families/contracts, quick links |
| Families | `/families.php` | CRUD: List, add, edit, delete families |
| Members | `/members.php` | CRUD: List, add, edit, delete family members |
| Imihigo | `/imihigo.php` | Manage contracts, individual duties, shared duties (sidebar links: `?tab=contracts`, `?tab=individual`, `?tab=shared`) |
| Reports | `/reports.php` | Select family, view complete performance report |
| Logout | `/logout.php` | Destroy session, redirect to login |

## CRUD Functionality

### Create
- **Families**: Public registration form + Admin form
- **Members**: Admin form with family selection
- **Contracts**: Admin form with family selection
- **Individual Duties**: Admin form with contract & member selection
- **Shared Duties**: Admin form with contract selection

### Read
- **Dashboard**: Summary statistics + recent records
- **Families**: Table with all family records
- **Members**: Table with member details + family name
- **Imihigo**: Tabbed interface for contracts, individual duties, shared duties
- **Reports**: Comprehensive family report with all related data

### Update
- **Families**: Edit button on each row → pre-filled form → Update
- **Members**: Edit button on each row → pre-filled form → Update
- **Contracts/Duties**: Delete and recreate (simplified for exam)

### Delete
- **All entities**: Delete button with JavaScript confirmation
- **Cascading**: Deleting family removes members, contracts, duties
- **Confirmation**: `onclick="return confirm('Delete?')"`

## Design System

### Color Palette
| Color | Hex | Usage |
|-------|-----|-------|
| Primary Blue | `#1D4ED8` | Headers, primary buttons, links |
| Dark Navy | `#172554` | Footer, active states |
| Background | `#F4F7FC` | Page background |
| White | `#FFFFFF` | Cards, inputs |
| Text | `#1E293B` | Primary text |
| Text Secondary | `#64748B` | Labels, hints |
| Success | `#16A34A` | Success messages, completed status |
| Warning | `#D97706` | Warning messages, in-progress status |
| Danger | `#DC2626` | Error messages, delete actions |

### Typography
- **Font**: Inter (Google Fonts)
- **Headings**: 700 weight
- **Body**: 400/500 weight
- **Responsive**: Scales on mobile

### Layout
- **Sticky Footer**: Flexbox-based, stays at bottom on short pages
- **Responsive**: Mobile-first, breakpoints at 768px, 480px
- **Cards**: White background, subtle shadow, rounded corners
- **Tables**: Horizontal scroll on mobile

## Troubleshooting

### Database Connection Failed
```
Database connection failed: ...
```
**Solutions:**
1. Ensure MySQL is running in XAMPP Control Panel
2. Check `db.php` credentials (default: root, empty password)
3. Verify database name: `25RP00721_Imihigo_Exam`
4. Check port 3306 not blocked

### Login Not Working
**Solutions:**
1. Verify admin exists: `SELECT * FROM admins WHERE username='25rp00721'`
2. Re-create password hash:
   ```php
   $hash = password_hash('12345', PASSWORD_DEFAULT);
   UPDATE admins SET password='$hash' WHERE username='25rp00721';
   ```
3. Check session configuration in `php.ini`

### Page Not Found (404)
**Solutions:**
1. Verify project folder in `C:\xampp\htdocs\`
2. Check Apache is running
3. URL: `http://localhost/Byiringiro_JeanBosco_25rp00721_PhPExam/`

### CSS Not Loading
**Solutions:**
1. Check `style.css` exists in project root
2. Verify `<link rel="stylesheet" href="style.css">` in header
3. Hard refresh browser (Ctrl+F5)

### AJAX Member Filtering Not Working
**Solutions:**
1. Ensure `get_members.php` exists
2. Check browser console for JavaScript errors
3. Verify MySQL query returns data

## Developer Information

**Registration Number**: 25RP00721  
**Project**: DUHIGURE MU MIRYANGO Application  
**Module**: BACK END DEVELOPMENT USING PHP (ITLDP601)  
**Academic Year**: 2026-2027  
**Level**: RTQF Level 6, Year 2, Semester I

## License
Educational project for practical examination purposes.

---

*Last Updated: December 2026*
*Designed by_ 25RP00721*
