<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#saveUserBtn').click(function() {
            var name = $('#userName').val().trim();
            var email = $('#userEmail').val().trim();
            
            if (name === '' || email === '') {
                alert('Please fill in both the Name and Email fields.');
                return;
            }

            var $btn = $(this);
            $btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: 'add_user.php',
                type: 'POST',
                data: $('#addUserForm').serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $('#addUserModal').modal('hide');
                        $('#addUserForm')[0].reset();
                        location.reload(); 
                    } else {
                        alert('Error: ' + response.message);
                        $btn.prop('disabled', false).text('Save User');
                    }
                },
                error: function() {
                    alert('A server error occurred while trying to save the user.');
                    $btn.prop('disabled', false).text('Save User');
                }
            });
        });
    });
    </script>
</body>
</html>