<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safai Wala</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<link rel="stylesheet" href="{{ asset('css/style.css') }}">

      
</head>
<body>
  <!-- Header -->
<header class="header">
  <div class="logo">MyWebsite</div>
  <div class="menu-icon" onclick="toggleSidebar()">
    <i class="fa-solid fa-bars"></i>
  </div>
</header>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <a href="javascript:void(0)" class="closebtn" onclick="toggleSidebar()">&times;</a>
  <a href="#banner">Home</a>
  <hr>
  <a href="{{route('servicePage')}}">Services Cleaning</a>
  <hr>
  <a href="#footer">Contact</a>
  <hr>
</div>