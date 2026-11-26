<!DOCTYPE html>
<html lang="en">

<?php include('partials/head.php') ?>

<body>
  <div class="admin-shell">
  <!-- sidebar start -->
   <?php include('components/sidebar.php') ?>
  <!-- sidebar end -->

    <div class="admin-main">
      <!--header start  -->
      <?php include ('components/header.php') ?>
      <!--header end  -->

      <main class="dashboard-content">
       <?php 
       $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
       // fungsinya untuk mengubah halaman inti admin 
       switch($page){
        // fungsi case untuk menamai halaman yang mau diarahkan
        // Dashboard
        case 'dashboard':
            // halaman yang dibuka
            include 'pages/dashboard.php';
            // menahan unlimeted lopping
            break;
            // About page
            case 'about':
                include 'pages/about/about.php';
                break;
            case 'about-tambah':
                include 'pages/about/tambah.php';
                break;
            case 'hero':
                include 'pages/hero/hero.php';
                break;
            case 'portfolio':
                include 'pages/portfolio/portfolio.php';
                break;
            case 'contact':
                include 'pages/contact/contact.php';
                break;

       }

       ?> 
      </main>

    </div>
    <!-- footer start -->
     <?php include ('components/footer.php') ?>
    <!-- footer end -->
  </div>

 <!-- script start -->
  <?php include ('partials/script.php') ?>
 <!-- script end -->
</body>
</html>
