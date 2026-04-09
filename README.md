# EV Charging Station Finder & Slot Booking System

A complete final year college project built with PHP, MySQL, Bootstrap, and Leaflet.js (OpenStreetMap).

---

## Tech Stack

| Layer      | Technology                          |
|-----------|--------------------------------------|
| Frontend  | HTML, CSS, JavaScript, Bootstrap 5   |
| Backend   | Core PHP (no frameworks)             |
| Database  | MySQL                                |
| Maps      | Leaflet.js + OpenStreetMap + OSRM    |

---

## Setup Instructions (XAMPP)

### Step 1: Place the Project
Copy this entire `ev_maap` folder to:
```
C:\xampp\htdocs\ev_maap
```

### Step 2: Start XAMPP
- Open XAMPP Control Panel
- Start **Apache** and **MySQL**

### Step 3: Import Database
1. Open browser → go to `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Browse and select `database.sql` from the project folder
4. Click **Go** to import

### Step 4: Access the Project
- **User Panel:** `http://localhost/ev_maap/`
- **Admin Panel:** `http://localhost/ev_maap/admin/login.php`

---

## Default Login Credentials

### Admin Login
| Field    | Value      |
|----------|------------|
| Username | `admin`    |
| Password | `admin123` |

### Sample User Logins
| Name          | Email              | Password   |
|---------------|--------------------|------------|
| Rahul Sharma  | rahul@example.com  | admin123   |
| Priya Patel   | priya@example.com  | admin123   |
| Amit Kumar    | amit@example.com   | admin123   |

---

## Folder Structure

```
ev_maap/
├── admin/
│   ├── login.php           # Admin login
│   ├── logout.php          # Admin logout
│   ├── dashboard.php       # Admin dashboard with stats
│   ├── add_station.php     # Add station with map click
│   ├── edit_station.php    # Edit station with draggable marker
│   ├── delete_station.php  # Delete station
│   ├── manage_slots.php    # Manage time slots per station
│   ├── add_slot.php        # Generate time slots
│   ├── delete_slot.php     # Delete a slot
│   ├── bookings.php        # View all bookings
│   └── delete_booking.php  # Delete a booking
├── api/
│   ├── get_stations.php    # AJAX: returns stations as JSON
│   └── get_slots.php       # AJAX: returns slots as JSON
├── assets/
│   ├── css/
│   │   ├── style.css       # User-facing styles
│   │   └── admin.css       # Admin dark theme
│   └── js/
│       └── map.js          # Leaflet map, routing, geolocation
├── config/
│   └── database.php        # Database connection
├── includes/
│   ├── header.php          # User header with navbar
│   ├── footer.php          # User footer
│   ├── admin_header.php    # Admin header with navbar
│   └── admin_footer.php    # Admin footer
├── index.php               # Landing page
├── login.php               # User login
├── register.php            # User registration
├── logout.php              # User logout
├── dashboard.php           # User dashboard with live map
├── station_details.php     # Station info + slot booking
├── book_slot.php           # Process booking
├── my_bookings.php         # User's bookings
├── cancel_booking.php      # Cancel booking
├── database.sql            # Full SQL schema + sample data
└── README.md               # This file
```

---

## Features

### User Module
- ✅ Register and login with sessions
- ✅ Interactive Leaflet map with charging station markers
- ✅ Browser geolocation (user position on map)
- ✅ Real road routing with distance and travel time (OSRM)
- ✅ Station list cards with details
- ✅ Station details page with date picker
- ✅ Time slot booking with double-booking prevention
- ✅ My Bookings page with cancel functionality

### Admin Module
- ✅ Separate admin login
- ✅ Dashboard with statistics
- ✅ Add station by clicking on map
- ✅ Edit station with draggable marker
- ✅ Delete stations
- ✅ Generate and manage time slots
- ✅ View and delete bookings

---

## Sample Stations

| Station                              | City      | Charger Type        | Price/hr |
|--------------------------------------|-----------|---------------------|----------|
| GreenCharge Hub - Connaught Place    | Delhi     | CCS2 Fast Charger   | ₹150     |
| EV Power Station - Indiranagar      | Bangalore | Type 2 AC Charger   | ₹120     |
| ChargePoint - Bandra West           | Mumbai    | CHAdeMO DC Fast     | ₹180     |
| VoltUp Station - Anna Nagar         | Chennai   | CCS2 + Type 2 Combo | ₹130     |
| ElectroCharge - Salt Lake           | Kolkata   | Type 2 AC Charger   | ₹110     |

---

## Notes
- The routing uses the free OSRM public server (no API key needed)
- Geolocation requires HTTPS or localhost
- All passwords are stored in **plain text** (as per user request for project simplicity)
- The project is fully responsive (Bootstrap 5)
