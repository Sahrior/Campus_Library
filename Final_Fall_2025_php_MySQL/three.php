<?php

$conn = new mysqli("localhost","root","");

if($conn->connect_error){
    die("connection failed");
}else{
    echo "Connected to DB";
}

echo "<h2>BOOK DATA</h2> <br>";

$conn->query("CREATE DATABASE IF NOT EXISTS campus_library");
$conn->select_db("campus_library");

$conn->query("
CREATE TABLE IF NOT EXISTS book_loans(

LoanID INT PRIMARY KEY,
StudentName VARCHAR(50),
BookTittle VARCHAR(100),
DaysOverdue INT,
PenaltyFee INT,
Status VARCHAR(10)

)");

$conn->query("
INSERT IGNORE INTO book_loans
(LoanID,StudentName,BookTittle,DaysOverdue,PenaltyFee,Status)
VALUES
(101,'Abdul','Data Structure',0,0,'Returned'),
(102,'Jabbar','Operating system',12,24,'Overdue'),
(103,'Barkat','Discret Math',5,10,'Overdue'),
(104,'Rahim','Linear Algebra',2,4,'Overdue'),
(105,'Karim','Discret Math',15,30,'Lost'),
(106,'Fahim','Operating system',0,0,'Returned')
");

echo "<b>Books status</b><br>";

//one

$r = $conn->query("

SELECT Status, Count(Status) as TotalBokks
FROM book_loans
GROUP BY Status
HAVING TotalBokks>1

");

while($row=$r->fetch_assoc()){
    echo $row['Status']. ": ".$row['TotalBokks']."<br>";
}

//two

$r = $conn->query("

UPDATE book_loans
SET Status = 'Grace Period', PenaltyFee =0
WHERE Status = 'Overdue' AND DaysOverdue<7

");

//Three


$r = $conn->query("

UPDATE book_loans
SET PenaltyFee = PenaltyFee + PenaltyFee*1.10
WHERE PenaltyFee > 20 AND PenaltyFee + 20<=50

");

//Four

echo "<b>Books Money Ordering</b><br>";

$r = $conn->query("

SELECT BookTittle, COUNT(*) AS Total
FROM book_loans
GROUP BY BookTittle
ORDER BY Total DESC

");


while($row=$r->fetch_assoc()){
    echo $row['BookTittle']. ": ".$row['Total']."<br>";
}










?>

