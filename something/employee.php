<?php

$employee_salary = 1000; 

$sssRate = 0.06;   
$taxRate = 0.03;  

$sss = $employee_salary * $sssRate;
$tax = $employee_salary * $taxRate;
$totalDeductions = $sss + $tax;
$netPay = $employee_salary - $totalDeductions;

echo "Gross Pay: $" . number_format($employee_salary) . "<br>";
echo "SSS Deduction: $" . number_format($sss) . "<br>";
echo "Tax Deduction: $" . number_format($tax) . "<br>";
echo "Total Deductions: $" . number_format($totalDeductions) . "<br>";
echo "Net Pay: $" . number_format($netPay) . "<br>";
?>