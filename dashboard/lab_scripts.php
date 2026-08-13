<script>
// Open complete modal
$(document).on('click', '.open-complete-modal', function(){
    $('#complete_lab_id').val($(this).data('id'));
    $('#complete_lab_patient').text($(this).data('name'));
    $('#complete_lab_test').text($(this).data('test'));
});

// Submit complete form
$(document).on('submit', '#complete_lab_form', function(e){
    e.preventDefault();
    var $btn = $(this).find('[type="submit"]');
    $btn.prop('disabled', true).html('<i class="ti ti-loader me-1"></i>Submitting...');

    $.ajax({
        url: 'complete_lab.php',
        type: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function(response){
            $('#complete_lab_modal').modal('hide');
            if(response.success){
                alert('Lab test marked as completed!');
                location.reload();
            } else {
                alert('Error: ' + response.message);
                $btn.prop('disabled', false)
                    .html('<i class="ti ti-check me-1"></i>Submit & Mark Completed');
            }
        },
        error: function(xhr){
            alert('Server error: ' + xhr.responseText);
            $btn.prop('disabled', false)
                .html('<i class="ti ti-check me-1"></i>Submit & Mark Completed');
        }
    });
});

// Mark as In Progress
$(document).on('click', '.mark-inprogress', function(){
    var id = $(this).data('id');
    if(confirm('Start this test and mark as In Progress?')){
        $.post('update_lab_statuss.php',
            { id: id, status: 'inprogress' },
            function(){ location.reload(); }
        );
    }
});

// Revert back to Pending
$(document).on('click', '.mark-pending', function(){
    var id = $(this).data('id');
    if(confirm('Move this test back to Pending?')){
        $.post('update_lab_statuss.php',
            { id: id, status: 'pending' },
            function(){ location.reload(); }
        );
    }
});
</script>