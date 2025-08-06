$(function(){
  $(document).on('click','#delete',function(e){
    e.preventDefault(); // ✅ Default action (like href call) is stopped

    var link = $(this).attr("href"); // ✅ yahan se route (href) value milti hai

    Swal.fire({
      title: 'Are you sure?',
      text: "Delete This Data?",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        // ✅ Ab user ne "YES" bola, tab jaake route call hota hai:
        window.location.href = link;

        // ✅ Success message (matlab user ne confirm kiya)
        Swal.fire(
          'Deleted!',
          'Your file has been deleted.',
          'success'
        )
      }
    });
  });
});
