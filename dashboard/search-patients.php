<?php
include('db_conn.php');

if(isset($_POST['query'])){
    $query = mysqli_real_escape_string($conn, $_POST['query']);
    $sql = "SELECT uin, fullname, phone FROM patientemr 
            WHERE fullname LIKE '%$query%' OR uin LIKE '%$query%' 
            ORDER BY fullname ASC LIMIT 10";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_array($result)){
            echo '<a href="javascript:void(0);" 
                     class="list-group-item list-group-item-action patient-result-item d-flex align-items-center gap-2"
                     data-uin="' . htmlspecialchars($row['uin']) . '"
                     data-fullname="' . htmlspecialchars($row['fullname']) . '">
                     <div>
                         <h6 class="mb-0 fs-14">' . htmlspecialchars($row['fullname']) . '</h6>
                         <p class="mb-0 fs-12 text-muted">' . htmlspecialchars($row['uin']) . ' | ' . htmlspecialchars($row['phone']) . '</p>
                     </div>
                  </a>';
        }
    } else {
        echo '<div class="list-group-item text-muted">No patients found</div>';
    }
}
?>