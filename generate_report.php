<?php
session_start();
require_once 'backend/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $heart_rate = floatval($_POST['heart_rate'] ?? 0);
    $spo2 = floatval($_POST['spo2'] ?? 0);
    $temperature = floatval($_POST['temperature'] ?? 0);
    
    // New Advanced Vitals
    $bp_sys = intval($_POST['bp_sys'] ?? 120);
    $bp_dia = intval($_POST['bp_dia'] ?? 80);
    $resp = intval($_POST['resp'] ?? 16);
    $glucose = floatval($_POST['glucose'] ?? 100);

    // AI Health Engine Logic
    $status = 'Good';
    $precautions = 'Your vitals are within normal ranges. Maintain a healthy lifestyle and diet.';

    // CRITICAL THRESHOLDS
    if ($spo2 < 90 || $heart_rate > 120 || $heart_rate < 50 || $temperature > 39.0 || 
        $bp_sys > 180 || $bp_dia > 120 || $resp > 30 || $resp < 8 || $glucose > 300 || $glucose < 50) {
        
        $status = 'Bad';
        $precautions = "CRITICAL WARNING: ";
        if ($spo2 < 90) $precautions .= "Extremely low blood oxygen (Hypoxemia). ";
        if ($heart_rate > 120) $precautions .= "Tachycardia detected. ";
        if ($heart_rate < 50) $precautions .= "Severe Bradycardia. ";
        if ($temperature > 39.0) $precautions .= "High fever indicating infection. ";
        if ($bp_sys > 180 || $bp_dia > 120) $precautions .= "Hypertensive Crisis (Extremely High BP). ";
        if ($resp > 30) $precautions .= "Severe Tachypnea (Breathing too fast). ";
        if ($resp < 8) $precautions .= "Severe Bradypnea (Breathing too slow). ";
        if ($glucose > 300) $precautions .= "Severe Hyperglycemia (Dangerously high blood sugar). ";
        if ($glucose < 50) $precautions .= "Severe Hypoglycemia (Dangerously low blood sugar). ";
        
        $precautions .= "Please seek IMMEDIATE medical attention or proceed to the nearest emergency room.";
    } 
    // MODERATE THRESHOLDS
    elseif ($spo2 < 95 || $heart_rate > 100 || $heart_rate < 60 || $temperature > 37.5 || 
            $bp_sys > 130 || $bp_dia > 85 || $resp > 20 || $resp < 12 || $glucose > 140 || $glucose < 70) {
        
        $status = 'Moderate';
        $precautions = "ATTENTION REQUIRED: ";
        if ($spo2 < 95) $precautions .= "Oxygen levels slightly low; practice deep breathing. ";
        if ($heart_rate > 100) $precautions .= "Elevated heart rate; avoid caffeine and rest. ";
        if ($heart_rate < 60) $precautions .= "Low resting heart rate; monitor closely. ";
        if ($temperature > 37.5) $precautions .= "Low-grade fever; stay hydrated and rest. ";
        if ($bp_sys > 130 || $bp_dia > 85) $precautions .= "Elevated Blood Pressure; reduce sodium intake. ";
        if ($resp > 20 || $resp < 12) $precautions .= "Irregular breathing rate; sit upright and relax. ";
        if ($glucose > 140) $precautions .= "Elevated blood sugar; drink water and avoid carbs. ";
        if ($glucose < 70) $precautions .= "Low blood sugar; consume a fast-acting carb (e.g., juice). ";
        
        $precautions .= "If symptoms persist, consult a doctor within 24 hours.";
    }

    // Save to Database
    $stmt = $conn->prepare("INSERT INTO health_reports 
        (user_id, heart_rate, spo2, temperature, bp_systolic, bp_diastolic, respiration_rate, blood_glucose, health_status, precautions) 
        VALUES 
        (:user_id, :hr, :spo2, :temp, :sys, :dia, :resp, :gluc, :status, :precautions)");
        
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':hr', $heart_rate);
    $stmt->bindParam(':spo2', $spo2);
    $stmt->bindParam(':temp', $temperature);
    $stmt->bindParam(':sys', $bp_sys);
    $stmt->bindParam(':dia', $bp_dia);
    $stmt->bindParam(':resp', $resp);
    $stmt->bindParam(':gluc', $glucose);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':precautions', $precautions);
    
    if ($stmt->execute()) {
        $report_id = $conn->lastInsertId();
        header("Location: view_report.php?id=" . $report_id);
    } else {
        echo "Error generating report.";
    }
} else {
    header("Location: user_dashboard.php");
}
