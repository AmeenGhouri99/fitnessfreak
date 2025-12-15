 <?php 
    $page= substr($_SERVER['SCRIPT_NAME'],strrpos($_SERVER['SCRIPT_NAME'],'/')+1);
?>
 <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-light-primary elevation-4">
    <!-- Brand Logo -->
    <a href="../index.php" class="brand-link">
      <img src="../images/logo3.png" alt="Admin Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text text-success">Fitness Freak</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/default.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="" class="d-block"><?php echo $_SESSION['username']; ?> <br><?php echo $_SESSION['type']; ?></a>
       
        </div>
      </div>

      

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
      <?php if(isset($_SESSION['AdminLoggedIn'])){?>
          
        <?php if($page=='index.php'){ ?>
          <li class="nav-item ">
            <a href="index.php" class="nav-link bg-success">
              <i class="bi bi-bounding-box"></i> &nbsp;
              <p>Dashboard</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="bi bi-bounding-box"></i> &nbsp;
              <p>Dashboard</p>
            </a>
          </li>
        <?php } ?>



        <?php if($page=='members.php'){ ?>
          <li class="nav-item">
            <a href="members.php" class="nav-link bg-success">
              <i class="bi bi-person-plus"></i> &nbsp;
              <p>Members</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="members.php" class="nav-link ">
              <i class="bi bi-person-plus"></i> &nbsp;
              <p>Members</p>
            </a>
          </li>
        <?php } ?>


        <?php if($page=='trainer.php'){ ?>
          <li class="nav-item">
            <a href="trainer.php" class="nav-link bg-success">
              <i class="bi bi-person-add"></i></i> &nbsp;
              <p>Trainer</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="trainer.php" class="nav-link">
              <i class="bi bi-person-add"></i> &nbsp;
              <p>Trainer</p>
            </a>
          </li>
        <?php } ?>


        <?php if($page=='packages.php'){ ?>
          <li class="nav-item">
            <a href="plan_form.php" class="nav-link bg-success">
              <i class="bi bi-microsoft-teams"></i> &nbsp;
              <p>Packages</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="packages.php" class="nav-link">
              <i class="bi bi-microsoft-teams"></i> &nbsp;
              <p>Packages</p>
            </a>
          </li>
        <?php } ?>


        <?php if($page=='fprogram.php'){ ?>
          <li class="nav-item">
            <a href="plan_form.php" class="nav-link bg-success">
              <i class="bi bi-clipboard2-pulse-fill"></i> &nbsp;
              <p>Fitness Programs</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="fprogram.php" class="nav-link">
              <i class="bi bi-clipboard2-pulse-fill"></i>&nbsp;
              <p>Fitness Programs</p>
            </a>
          </li>
        <?php } ?>


        <?php if($page=='assign.php'){ ?>
          <li class="nav-item">
            <a href="plan_form.php" class="nav-link bg-success">
              <i class="bi bi-sliders2"></i> &nbsp;
              <p>Assign Trainer</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="assign.php" class="nav-link">
              <i class="bi bi-sliders2"></i>&nbsp;
              <p>Assign Trainer</p>
            </a>
          </li>
        <?php } ?>

        


        <?php if($page=='contact.php'){ ?>
          <li class="nav-item">
            <a href="contact.php" class="nav-link bg-success">
              <i class="bi bi-person-lines-fill"></i>&nbsp;
              <p>Contact US</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="contact.php" class="nav-link">
              <i class="bi bi-person-lines-fill"></i> &nbsp;
              <p>Contact US</p>
            </a>
          </li>
        <?php } ?>

      <?php  }else if(isset($_SESSION['trainerLoggedIn'])){?>

        <?php if($page=='index.php'){ ?>
          <li class="nav-item ">
            <a href="index.php" class="nav-link bg-success">
              <i class="bi bi-bounding-box"></i> &nbsp;
              <p>Dashboard</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="index.php" class="nav-link">
              <i class="bi bi-bounding-box"></i> &nbsp;
              <p>Dashboard</p>
            </a>
          </li>
        <?php } ?>


         <?php if($page=='uteam.php'){ ?>
          <li class="nav-item ">
            <a href="uteam.php" class="nav-link bg-success">
              <i class="bi bi-git"></i> &nbsp;
              <p>Your Team</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="uteam.php" class="nav-link">
              <i class="bi bi-git"></i> &nbsp;
              <p>Your Team</p>
            </a>
          </li>
        <?php } ?>

         <?php if($page=='class.php'){ ?>
          <li class="nav-item ">
            <a href="class.php" class="nav-link bg-success">
              <i class="bi bi-cloud-upload-fill"></i> &nbsp;
              <p>Uplaod Class</p>
            </a>
          </li>
        <?php }else{ ?>
          <li class="nav-item">
            <a href="class.php" class="nav-link">
              <i class="bi bi-cloud-upload-fill"></i> &nbsp;
              <p>Uplaod Class</p>
            </a>
          </li>
        <?php } ?>



        <?php } ?>


        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <section class="content">
      <div class="container-fluid">
<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper bg-light">
    <!-- Content Header (Page header) -->
    