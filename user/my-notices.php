<section class="my-notices">

    <h2>Create Notice</h2>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <form id="noticeForm">

        <label>Title</label>
        <input type="text" name="title"
               placeholder="Enter notice title">

        <label>Content</label>
        <textarea name="content"
                  placeholder="Enter notice content"></textarea>

        <button type="submit">Publish</button>

    </form>


    <h2>My Notices</h2>

    <table>

        <thead>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>Christmas Celebration</td>
                <td>18 Dec 2026</td>
                <td>Published</td>
                <td>
                    <button>Edit</button>
                    <button>Delete</button>
                </td>
            </tr>

            <tr>
                <td>College Announcement</td>
                <td>17 Dec 2026</td>
                <td>Draft</td>
                <td>
                    <button>Edit</button>
                    <button>Delete</button>
                </td>
            </tr>

        </tbody>

    </table>
    
  <script src="assets/js/ajax.js"></script>
  <script src="assets/js/main.js"></script>
    
</section>
