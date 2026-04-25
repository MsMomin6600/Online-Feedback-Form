<?php
session_start();

$conn = mysqli_connect("127.0.0.1","root","","teacher_feedback");

if(!$conn){
    die("❌ Database Error");
}

// Save last page
$_SESSION['t5'] = $_POST['t5'] ?? [];

// Email check
$email = $_SESSION['email'] ?? '';

if($email == ''){
    die("❌ Start from Feedback1");
}

// Function: get ratings in correct order
function getRatings($teacher_id, $conn){
    $ratings = [];

    $q = mysqli_query($conn,"SELECT id FROM questions WHERE teacher_id=$teacher_id ORDER BY id");

    while($row = mysqli_fetch_assoc($q)){
        $qid = $row['id'];
        $ratings[] = $_SESSION["t$teacher_id"][$qid] ?? 0;
    }

    return $ratings;
}

// Get all teachers data
$t1 = getRatings(1,$conn);
$t2 = getRatings(2,$conn);
$t3 = getRatings(3,$conn);
$t4 = getRatings(4,$conn);
$t5 = getRatings(5,$conn);

// Insert query
$query = "INSERT INTO feedback (
email,
t1_q1,t1_q2,t1_q3,t1_q4,t1_q5,
t2_q1,t2_q2,t2_q3,t2_q4,t2_q5,
t3_q1,t3_q2,t3_q3,t3_q4,t3_q5,
t4_q1,t4_q2,t4_q3,t4_q4,t4_q5,
t5_q1,t5_q2,t5_q3,t5_q4,t5_q5
) VALUES (
'$email',

'$t1[0]','$t1[1]','$t1[2]','$t1[3]','$t1[4]',
'$t2[0]','$t2[1]','$t2[2]','$t2[3]','$t2[4]',
'$t3[0]','$t3[1]','$t3[2]','$t3[3]','$t3[4]',
'$t4[0]','$t4[1]','$t4[2]','$t4[3]','$t4[4]',
'$t5[0]','$t5[1]','$t5[2]','$t5[3]','$t5[4]'
)";

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html>
<head>
<title>Submitted</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg,#667eea,#764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Box */
.box {
    background: white;
    padding: 40px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

/* Heading */
h2 {
    color: green;
}

/* Button */
a {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 20px;
    background: #667eea;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

a:hover {
    background: #5a67d8;
}
</style>

</head>
<body>

<div class="box">

<?php if($result){ ?>
    <h2>✅ Feedback Submitted Successfully!</h2>
<?php } else { ?>
    <h2 style="color:red;">❌ Error: <?= mysqli_error($conn) ?></h2>
<?php } ?>

<a href="login.php">Go to Login</a>

</div>

</body>
</html>