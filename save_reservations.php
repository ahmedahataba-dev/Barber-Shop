<?php
include("db.php");
    if ($_SERVER['REQUEST_METHOD']=='POST'){
        $haircut=$_POST['haircut']??'None';
        $beard=$_POST['beard']??'None';// <--- ?? none !
        $services="Haircut: $haircut | Beard: $beard";
        $barber=$_POST['barber']??'';
        $res_date=$_POST['res_date']??'';
        $res_time=$_POST['res_time']??'';
        $total_price=$_POST['total_price']??0;
        if( empty($barber)|| empty($res_date)|| empty($res_time)){
            die ("Erorr: Barber Name And Reservation Date/Time Are Required");
        }
        //searches for how many rows with the duplicate data
        $sql="SELECT 1 FROM reservations WHERE barber= ?  AND res_date= ? AND res_time= ?"; 
        $stmt=$conn->prepare($sql);
        $stmt->bind_param("sss",$barber,$res_date,$res_time);
        $stmt->execute();
        $stmt->store_result();// save rows that matches the select query in stmt obj 
                                            //and no.rows in the num_rows property 
        if ($stmt->num_rows>0){
            $stmt->close();
            die("This Time Slot Is Already Booked ");
        }
        else{
            $stmt->close();
            // $query=mysqli_query($conn,"INSERT INTO reservations (barber,res_date,res_time,services,total_price) 
            // VALUES($barber,$res_date,$res_time,$services,$total_price )");
            $insert_query="INSERT INTO reservations (barber,res_date,res_time,services,total_price) 
            VALUES(?,?,?,?,? )";
            $stmt=$conn->prepare($insert_query);
        $stmt->bind_param("ssssi",$barber,$res_date,$res_time,$services,$total_price);

        if($stmt->execute()){
            echo"Reservation Confirmed Successfully ";
        }
        $stmt->close();
        }
    }

mysqli_close($conn);
?>