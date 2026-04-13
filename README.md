# IoT Health Monitoring System

A full-stack PHP/MySQL Web Application designed to act as a central dashboard for IoT clinical monitoring. The system simulates tracking vitals (Heart Rate, SpO2, Temperature, Blood Pressure, Respiration, Blood Glucose) and contains an AI Logic Engine to generate medical reports with actionable precautions.

## Features
- **Role-based Authentication**: Secure `Admin` and `Patient` views.
- **AI Diagnostic Engine**: Real-time evaluation of 6 different IoT vital metrics to flag critical warnings like Hypoxia, Hypertension, and Hypoglycemia.
- **Glassmorphism UI**: High-end dark theme dashboard with real-time waveform graph simulation.
- **Admin Control Center**: Admins can issue Global Broadcasts, toggle Maintenance Modes, and view micro-targeted patient histories.
- **Printable Medical Reports**: Generates automated, clinical white-paper reports for database records.

## Setup Instructions
1. Move this folder into your XAMPP `htdocs` directory.
2. Ensure your XAMPP Apache and MySQL modules are running.
3. Open your browser and navigate to `http://localhost/Health Monitering System/install.php` to securely build your database tables and default Admin account.
4. Log in! Default Admin is `admin` / `admin123`.
