<?php

function addLog($conn,$user_id,$fullname,$action){

    mysqli_query(
    $conn,
    "
    INSERT INTO activity_logs
    (
    user_id,
    fullname,
    action
    )

    VALUES
    (
    '$user_id',
    '$fullname',
    '$action'
    )
    "
    );

}
?>