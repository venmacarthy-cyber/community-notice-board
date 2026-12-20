<section class="profile-container">

    <h2>Edit Profile</h2>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <div class="profile-picture">
        <img src="images/default-profile.png"
             alt="Profile Picture">

        <button type="button">Edit</button>
    </div>

    <form id="profileForm">

        <label>Username</label>
        <input type="text" name="username">

        <label>Email</label>
        <input type="email" name="email">

        <label>Bio</label>
        <textarea name="bio"></textarea>

        <button type="submit">
            Update Profile
        </button>

    </form>
   
    <script src="assets/js/ajax.js"></script>
    <script src="assets/js/main.js"></script>
    
</section>
