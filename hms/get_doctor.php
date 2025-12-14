<?php
include('include/config.php');

// Obtener doctores por especialización
if(!empty($_POST["specilizationid"])) 
{
    $specialization_id = mysqli_real_escape_string($con, $_POST['specilizationid']);
    
    $sql = mysqli_query($con, 
        "SELECT d.id, u.full_name 
         FROM doctors d 
         INNER JOIN users u ON d.user_id = u.id 
         INNER JOIN doctorspecilization ds ON d.specialization_id = ds.id
         WHERE ds.specilization = '$specialization_id' 
         AND d.status = 'active'
         ORDER BY u.full_name"
    );
    ?>
    <option value="" selected="selected">Seleccionar Doctor</option>
    <?php
    while($row = mysqli_fetch_array($sql))
    {?>
        <option value="<?php echo htmlentities($row['id']); ?>">
            <?php echo htmlentities($row['full_name']); ?>
        </option>
    <?php
    }
}

// Obtener tarifa del doctor
if(!empty($_POST["doctor"])) 
{
    $doctor_id = mysqli_real_escape_string($con, $_POST['doctor']);
    
    $sql = mysqli_query($con, 
        "SELECT consultation_fee 
         FROM doctors 
         WHERE id = '$doctor_id'"
    );
    
    while($row = mysqli_fetch_array($sql))
    {?>
        <option value="<?php echo htmlentities($row['consultation_fee']); ?>">
            Bs. <?php echo number_format($row['consultation_fee'], 2); ?>
        </option>
    <?php
    }
}
?>

