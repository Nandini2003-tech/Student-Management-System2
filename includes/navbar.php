<?php
require_once("auth.php");
?>
<header class="fixed-top w-100">
  <nav class="navbar navbar-expand-lg bg-dark text-light">
    <div class="container nav-container">
      <a class="navbar-brand fw-bold fs-4 text-white" href="#">Student<span class="text-info">MS</span></a>
      <button class="navbar-toggler  bg-light" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
        aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon bg-white"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">

          <li class="nav-item">
            <a class="text-white nav-link active" href="index.php">Dashboard</a>
          </li>

          <li class="nav-item">
            <a class="text-white nav-link active" href="index.php#students-record">Students</a>
          </li>

          <li class="nav-item">
            <a class="text-white nav-link" href="addstudent.php">Add Student</a>
          </li>
        </ul>
        <ul class="navbar-nav logout">
          <li class="nav-item">
            <a class="text-dark bg-light rounded-2 fw-semibold py-1 px-2 nav-link" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>