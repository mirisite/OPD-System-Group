
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <link href="https://fonts.googleapis.com/css?family=Montserrat:200,300,400,500,600,700,800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">


   <!--=============== REMIXICONS ===============-->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.2.0/remixicon.css">

   <!--=============== CSS ===============-->
   <link rel="stylesheet" href="assets/css/styles.css">
   <style>

.mnl87 i, .xyz88 i, .abc42 i {
    font-size: 1.6rem;     text-decoration: none; /* Prevents underline from affecting icons */
 /* Change size as needed */
}

      @import url("https://fonts.googleapis.com/css2?family=Montserrat+Alternates:wght@400;600;700&display=swap");

      :root {
         --first-color: #1928b0;
         --black-color: hsl(225, 12%, 12%);
         --white-color: hsl(0, 0%, 100%);
         --text-color: hsl(225, 8%, 65%);
         --body-color: hsl(225, 100%, 99%);
         --body-font: "Montserrat Alternates", sans-serif;
         --biggest-font-size: 2.5rem;
         --tiny-font-size: .625rem;
         --font-regular: 400;
         --font-semi-bold: 600;
         --font-bold: 700;
         --z-tooltip: 10;
         --z-fixed: 100;
      }

      @media screen and (min-width: 1150px) {
         :root { --biggest-font-size: 3.5rem; }
      }

      * { box-sizing: border-box; padding: 0; margin: 0; }
      html { scroll-behavior: smooth; }
      body { font-family: var(--body-font); background-color: var(--body-color); color: var(--text-color); }
      ul { list-style: none; }
      a { text-decoration: none; }

      /* Modified class names */
      .zbxs12 { max-width: 1120px; margin-inline: 1.5rem; }
      .frt91 { height: 100vh; padding-block: 2.5rem; }
      .frt91 h1 { font-size: var(--biggest-font-size); color: var(--black-color); text-align: center; }

      /* Navbar */
      .xya99 {
         position: fixed;
         bottom: 0;
         text-decoration: none; /* Ensures no underline */
         height: 80px; /* Set a consistent height */
         left: 0;
         right: 0;
         margin: 0;
         background-color: #1928b0;
         width: 100%;
         margin-inline: auto;
         box-shadow: 0 2px 16px hsla(228, 95%, 4%, .1);
         padding: 1rem 1.75rem;
         border-radius: 4rem;
         z-index: var(--z-fixed);
      }
      .wqt45 { display: flex; justify-content: space-between; align-items: center; }
      .mnl87 { color: var(--text-color); font-size: 1.5rem; transition: color .4s;    text-decoration: none;  /* Ensures no underline */
 }
      .mnl87:hover { color: var(--white-color); }
      .abc42 {
         border: none;
         outline: none;
         width: 40px;
         height: 40px;
         background-color: var(--first-color);
         border-radius: 50%;
         cursor: pointer;
      }
      .abc42 i { display: inline-block; color: var(--white-color); font-size: 1.5rem; transition: transform .4s; }
      .bcd55 {
         position: absolute;
         top: -4.5rem;
         left: 0;
         right: 0;
         background-color: var(--black-color);
         box-shadow: 0 2px 16px hsla(228, 95%, 4%, .1);
         width: max-content;
         margin-inline: auto;
         padding: .5rem 1.5rem;
         border-radius: 4rem;
         display: flex;
         column-gap: 2rem;
         z-index: -1;
         overflow: hidden;
         transform: translateY(5rem) scale(.1);
         transition: transform .5s cubic-bezier(.5, 1.8, .4, .8);
      }
      .bcd55 li { transform: translateY(-3rem); transition: transform .4s; }
      .bcd55 li:nth-child(1) { transition-delay: .2s; }
      .bcd55 li:nth-child(2) { transition-delay: .3s; }
      .bcd55 li:nth-child(3) { transition-delay: .4s; }

      .xyz88 {
         color: var(--text-color);
         display: flex;
         flex-direction: column;
         align-items: center;
         transition: color .4s;
         text-decoration: none; /* Ensures no underline */

      }
      .xyz88 i { font-size: 1.5rem;    text-decoration: none; /* Ensures no underline */
 }
      .xyz88 span { font-size: var(--tiny-font-size); font-weight: var(--font-semi-bold); }
      .xyz88:hover { color: var(--white-color); }

      .show-list, .show-list li { transform: translateY(0); }
      .rotate-icon { transform: rotate(135deg); }
      .active-link { color: var(--white-color); }

      @media screen and (min-width: 450px) { .xya99 { width: 350px; } }
      @media screen and (min-width: 1150px) { .zbxs12 { margin-inline: auto; } }
      .xyz88:hover span {
    /* border-bottom: 2px solid var(--white-color); */
    /* padding-bottom: 2px; */
}

      /* Remove underline and box-shadow from navbar icons and links */
      .xya99 a,
      .xya99 i,
      .xya99 button,
      .xya99 span {
          text-decoration: none !important;
          box-shadow: none !important;
      }

      /* Mobile optimizations */
      @media (max-width: 768px) {
          .xya99 {
              height: 70px;
              padding: 0.75rem 1rem;
              border-radius: 2rem 2rem 0 0;
          }
          
          .mnl87 i, .xyz88 i, .abc42 i {
              font-size: 1.4rem;
          }
          
          .abc42 {
              width: 45px;
              height: 45px;
          }
          
          .bcd55 {
              padding: 0.5rem 1rem;
              column-gap: 1.5rem;
          }
          
          .xyz88 {
              padding: 6px 10px;
          }
          
          .xyz88 span {
              font-size: 0.6rem;
          }
      }

      @media (max-width: 480px) {
          .xya99 {
              height: 65px;
              padding: 0.5rem 0.75rem;
          }
          
          .mnl87 i, .xyz88 i, .abc42 i {
              font-size: 1.3rem;
          }
          
          .abc42 {
              width: 40px;
              height: 40px;
          }
          
          .bcd55 {
              padding: 0.4rem 0.8rem;
              column-gap: 1rem;
          }
          
          .xyz88 {
              padding: 5px 8px;
          }
          
          .xyz88 span {
              font-size: 0.55rem;
          }
      }

      
   </style>

<style>
/* Randomized class names for profile modal */
.pqr12x {
    max-width: 100%;
    margin: 0 auto;
    padding: 20px;
}

.mno56y .modal-content {
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    border: none;
    overflow: hidden;
}

.mno56y .modal-header {
    background-color: #1928b0;
    color: white;
    border-radius: 15px 15px 0 0;
    padding: 15px 20px;
    border-bottom: none;
}

.mno56y .modal-header .close {
    color: white;
    opacity: 0.8;
    text-shadow: none;
    font-size: 1.5rem;
}

.mno56y .modal-body {
    padding: 25px;
    background-color: #f8f9fa;
}

.mno56y .profile-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid #e9ecef;
    margin-bottom: 15px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.mno56y .file-upload {
    margin-bottom: 20px;
    text-align: center;
}

.mno56y .file-upload label {
    cursor: pointer;
    margin-right: 10px;
    margin-bottom: 10px;
    transition: all 0.3s;
}

.mno56y .file-upload label:hover {
    background-color: #0f1a6b;
}

.mno56y .form-group {
    margin-bottom: 1.5rem;
}

.mno56y .form-control {
    border-radius: 8px;
    padding: 12px 15px;
    border: 1px solid #ced4da;
    transition: all 0.3s;
    background-color: white;
}

.mno56y .form-control:focus {
    border-color: #1928b0;
    box-shadow: 0 0 0 0.2rem rgba(25, 40, 176, 0.25);
}

.mno56y .form-check-inline {
    margin-right: 15px;
}

.mno56y .btn-primary {
    background-color: #1928b0;
    border-color: #1928b0;
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s;
    margin-right: 10px;
}

.mno56y .btn-primary:hover {
    background-color: #0f1a6b;
    border-color: #0f1a6b;
    transform: translateY(-2px);
}

.mno56y .btn-secondary {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s;
    margin-top: 10px;
    margin-right: 10px;
}

.mno56y .btn-info {
    border-radius: 8px;
    padding: 10px 20px;
    font-weight: 600;
    transition: all 0.3s;
    margin-top: 10px;
    margin-bottom: 15px;
}

.mno56y a[href="logout.php"] {
    color: #dc3545;
    text-decoration: none;
    display: inline-block;
    margin-top: 15px;
    transition: all 0.3s;
    font-weight: 500;
}

.mno56y a[href="logout.php"]:hover {
    color: #c82333;
    text-decoration: underline;
}

.mno56y a[href="logout.php"] i {
    margin-right: 5px;
}

/* PIN section styling */
.mno56y #pin {
    letter-spacing: 2px;
    font-family: monospace;
}

.mno56y .form-check {
    margin-top: 15px;
    margin-bottom: 20px;
}

.mno56y .form-check-label {
    margin-left: 5px;
}

/* Responsive adjustments */
@media (max-width: 576px) {
    .mno56y .modal-dialog {
        margin: 10px;
    }
    
    .mno56y .modal-body {
        padding: 20px 15px;
    }
    
    .mno56y .profile-img {
        width: 100px;
        height: 100px;
    }
    
    .mno56y .form-group {
        margin-bottom: 1.2rem;
    }
    
    .mno56y .btn {
        width: 100%;
        margin-bottom: 10px;
        margin-right: 0;
    }
    
    .mno56y .file-upload label,
    .mno56y .btn-info {
        width: 100%;
        margin-right: 0;
    }
    
    .mno56y .form-check-inline {
        display: block;
        margin-right: 0;
        margin-bottom: 10px;
    }
    
    .mno56y .modal-header {
        padding: 12px 15px;
    }
    
    .mno56y .modal-title {
        font-size: 1.2rem;
    }
}
</style>
   <title>Petcare</title>
</head>
<body>

  
   <nav class="xya99">
      <ul class="wqt45">
         <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'doctor'): ?>
             <li><a href="dashboard-doctor.php" class="mnl87 active-link"><i class="ri-home-smile-2-line"></i></a></li>
             <li><a href="doctor-appointments.php" class="mnl87"><i class="ri-briefcase-line"></i></a></li>
         <?php else: ?>
             <li><a href="dashboard-patient.php" class="mnl87 active-link"><i class="ri-home-smile-2-line"></i></a></li>
             <li><a href="book-appointment.php" class="mnl87"><i class="ri-briefcase-line"></i></a></li>
         <?php endif; ?>

    
         <li>
            <button class="abc42" id="nav-expand">
               <i class="fas fa-heartbeat" id="nav-expand-icon"></i>
            </button>
            <ul class="bcd55" id="nav-expand-list">
               <li>
               </li>
               <li><a href="patient-medical-records.php" class="xyz88"><i class="ri-wallet-3-line"></i><span>Records</span></a></li>
               <li><a href="reviews.php" class="xyz88"><i class="ri-bookmark-3-line"></i><span>Reviews</span></a></li>
            </ul>
         </li>

         <li><a href="appointment-status.php" class="mnl87"><i class="ri-send-plane-line"></i></a></li>

         <li>
    <?php if (isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'doctor'): ?>
        <a href="doctor-profile.php" class="mnl87">
            <i class="fas fa-user-md"></i>
        </a>
    <?php else: ?>
        <a href="profile.php" class="mnl87">
            <i class="fas fa-user"></i>
        </a>
    <?php endif; ?>
</li>

      </ul>
   </nav>

<!-- Profile Modal with randomized classes -->
<div class="modal fade mno56y" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog pqr12x" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="profileModalLabel">User Profile</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="profileForm" action="pet_owner.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="username" value="username">
                    <div class="form-group text-center">
                        <img src="default.jpg" class="profile-img" id="profilePreview" alt="Profile Picture">
                    </div>
                    <div class="file-upload">
                        <label class="btn btn-primary">Upload New Picture
                            <input type="file" name="profile_picture" id="profilePictureInput" accept="image/*" style="display: none;" onchange="previewImage(this);">
                        </label>
                        <button type="button" class="btn btn-secondary" id="cancelUpload" style="display: none;" onclick="cancelUpload()">Cancel</button>
                    </div>
                    
                    <div class="form-group">
                        <label for="firstName">First Name</label>
                        <input type="text" class="form-control" id="firstName" name="firstName" 
                               value="John" readonly>
                    </div>
                    <div class="form-group">
                        <label for="lastName">Last Name</label>
                        <input type="text" class="form-control" id="lastName" name="lastName" 
                               value="Doe" readonly>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" 
                        value="john.doe@example.com" readonly>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="+1234567890" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" class="form-control" id="address" name="address" 
                               value="123 Main Street, City, State" readonly>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender</label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="male" value="Male" checked>
                            <label class="form-check-label" for="male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                            <label class="form-check-label" for="female">Female</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="other" value="Other">
                            <label class="form-check-label" for="other">Other</label>
                        </div>
                    </div>
                    
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='set_location.php'">View/Edit Location</button>
                        <button type="button" class="btn btn-secondary" onclick="window.location.href='update_account.php'">Change Account Settings</button>                    </div>
                    
                    <div class="logout-link">
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i>Log Out</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




<a href="customer_service.php" class="floating-support">
    <i class="fas fa-headset"></i>
</a>

<?php
// Get unread notification count for the current patient
if (isset($_SESSION['user_id']) && $_SESSION['user_type'] === 'patient') {
    require_once 'notification_helper.php';
    $unread_count = getUnreadNotificationCount($_SESSION['user_id']);
} else {
    $unread_count = 0;
}
?>
<a href="notifications.php" class="floating-bell">
    <i class="fas fa-bell"></i>
    <?php if ($unread_count > 0): ?>
        <div class="notification-dot"></div>
        <div class="message-count"><?php echo $unread_count > 99 ? '99+' : $unread_count; ?></div>
    <?php endif; ?>
</a>

<style>
    .floating-bell {
        position: fixed;
        bottom: 170px;
        right: 20px;
        background-color: #1928b0;
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        z-index: 999;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .floating-bell:hover {
        background-color: #0f1a6b;
        transform: scale(1.1);
    }
    
    .floating-bell i {
        font-size: 24px;
    }

    .notification-dot {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 12px;
        height: 12px;
        background-color: #ff4444;
        border-radius: 50%;
        border: 2px solid #1928b0;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(255, 68, 68, 0.7);
        }
        70% {
            transform: scale(1.1);
            box-shadow: 0 0 0 6px rgba(255, 68, 68, 0);
        }
        100% {
            transform: scale(1);
            box-shadow: 0 0 0 0 rgba(255, 68, 68, 0);
        }
    }

    @media (max-width: 768px) {
        .floating-bell {
            width: 55px;
            height: 55px;
            bottom: 150px;
            right: 15px;
        }
        
        .floating-bell i {
            font-size: 22px;
        }
    }

    @media (max-width: 480px) {
        .floating-bell {
            width: 50px;
            height: 50px;
            bottom: 140px;
            right: 12px;
        }
        
        .floating-bell i {
            font-size: 20px;
        }
    }
</style>


<style>
    .floating-support {
        position: fixed;
        bottom: 100px;
        right: 20px;
        background-color: #1928b0;
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        z-index: 999;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .floating-support:hover {
        background-color: #0f1a6b;
        transform: scale(1.1);
    }
    
    .floating-support i {
        font-size: 24px;
    }

    @media (max-width: 768px) {
        .floating-support {
            width: 55px;
            height: 55px;
            bottom: 90px;
            right: 15px;
        }
        
        .floating-support i {
            font-size: 22px;
        }
    }

    @media (max-width: 480px) {
        .floating-support {
            width: 50px;
            height: 50px;
            bottom: 80px;
            right: 12px;
        }
        
        .floating-support i {
            font-size: 20px;
        }
    }
</style>



<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script></script>
   <script src="assets/js/main.js"></script>
   <script>
      const navExpand = document.getElementById('nav-expand'),
            navExpandList = document.getElementById('nav-expand-list'),
            navExpandIcon = document.getElementById('nav-expand-icon');

      navExpand.addEventListener('click', () => {
         navExpandList.classList.toggle('show-list');
         navExpandIcon.classList.toggle('rotate-icon');
      });
   </script>

<script>
function previewImage(input) {
    const preview = document.getElementById('profilePreview');
    const cancelBtn = document.getElementById('cancelUpload');
    const file = input.files[0];
    
    if (file) {
        // Check file size (2MB limit)
        if (file.size > 2000000) {
            alert('File size must be less than 2MB');
            input.value = '';
            return;
        }
        
        // Check file type
        const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Please upload a valid image file (JPEG, PNG, or GIF)');
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.opacity = '0.7'; // Slightly dim the preview
            cancelBtn.style.display = 'inline-block';
        }
        reader.readAsDataURL(file);
    }
}

function cancelUpload() {
    const input = document.getElementById('profilePictureInput');
    const preview = document.getElementById('profilePreview');
    const cancelBtn = document.getElementById('cancelUpload');
    
    // Reset the file input
    input.value = '';
    
    // Reset the preview to original image
    preview.src = 'default.jpg';
    preview.style.opacity = '1';
    
    // Hide cancel button
    cancelBtn.style.display = 'none';
}

// Add form submission handling
document.getElementById('profileForm').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('profilePictureInput');
    if (fileInput.files.length > 0) {
        // If a new file is selected, ensure the form is submitted with the file
        const formData = new FormData(this);
        e.preventDefault();
        
        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (response.ok) {
                window.location.reload();
            } else {
                alert('Error uploading profile picture. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error uploading profile picture. Please try again.');
        });
    }
});
</script>

<style>
/* Add these styles to your existing CSS */
.file-upload {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-bottom: 20px;
}

.profile-img {
    transition: opacity 0.3s ease;
    max-width: 200px;
    max-height: 200px;
    object-fit: cover;
}

#cancelUpload {
    background-color: #dc3545;
    border-color: #dc3545;
}

#cancelUpload:hover {
    background-color: #c82333;
    border-color: #bd2130;
}

@media (max-width: 576px) {
    .file-upload {
        flex-direction: column;
        align-items: center;
    }
    
    .file-upload .btn {
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>

<style>
.message-indicator {
    position: absolute;
    top: -5px;
    right: -5px;
    width: 12px;
    height: 12px;
    background-color: #ff4444;
    border-radius: 50%;
    border: 2px solid #1928b0;
    animation: pulse 2s infinite;
}

.message-count {
    position: absolute;
    top: -8px;
    right: -8px;
    background-color: #ff4444;
    color: white;
    border-radius: 50%;
    min-width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: bold;
    border: 2px solid #1928b0;
}

@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 68, 68, 0.7);
    }
    70% {
        transform: scale(1.1);
        box-shadow: 0 0 0 6px rgba(255, 68, 68, 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 68, 68, 0);
    }
}

.abc42 {
    position: relative;
}

.xyz88 {
    position: relative;
}
</style>
</body>
</html>
