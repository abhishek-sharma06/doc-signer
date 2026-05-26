# Document Signing Platform

A secure, responsive web-based document signing system built with Core PHP (MVC), MySQL, and Bootstrap 5.

## Features

### Admin Panel
- **Secure Login**: Access the portal securely (Default user: `admin`, pass: `admin123`).
- **Dashboard Overview**: View counts of assigned, completed, and pending documents.
- **Upload & Assign**: Upload PDF documents and assign them to registered users.
- **Audit Logging**: All signatures are logged.

### User Panel
- **Registration & Authentication**: Secure sign-up and login using `bcrypt`.
- **Mandatory Profile Completion**: Users must provide phone, address, and location before accessing documents.
- **Assigned Documents**: Dashboard showing pending and signed documents.
- **Interactive Document Viewer**: Renders PDFs directly in the browser using Mozilla's `PDF.js`.
- **Digital Signing**:
  - **Signature Pad**: Draw signature using HTML5 Canvas.
  - **Live Photo Capture**: WebRTC camera integration to take a selfie during signing.
  - **Geolocation**: Auto-captures user coordinates.
  - **Timestamping**: Records exact time of signature.

## Technology Stack
- **Backend**: Core PHP (Custom MVC Architecture)
- **Database**: MySQL (PDO, Prepared Statements)
- **Frontend**: HTML5, Vanilla CSS3, JavaScript (WebRTC, Canvas API)
- **UI Framework**: Bootstrap 5 (Glassmorphism design, FontAwesome icons)
- **PDF Rendering**: PDF.js (CDN)

## Installation & Setup

1. **Database Setup**:
   - Create a MySQL database (e.g., `doc_signer`).
   - Import the `database.sql` file provided in the root directory.
   - The SQL file contains a default admin account (`admin` / `admin123`).

2. **Configuration**:
   - Open `app/Config/database.php`.
   - Update the database credentials (`dbname`, `user`, `password`) to match your local setup.

3. **Running the Application**:
   - Serve the application using a local web server (XAMPP, WAMP, or PHP Built-in server).
   - If using PHP's built-in server:
     ```bash
     cd doc_signer
     php -S localhost:8000 -t public
     ```
   - Access the application at `http://localhost:8000/`.

4. **Directory Permissions**:
   - Ensure `public/uploads/documents` and `public/uploads/photos` are writable by the web server.

## Next Steps (PDF Embedding)
Currently, signature metadata (canvas data, photo, location, timestamp) is securely stored in the database linked to the document assignment. 
To physically embed these elements into the original PDF file (for downloading a finalized PDF), you can integrate a library like **FPDI/TCPDF** via Composer.
