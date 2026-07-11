<!DOCTYPE html>
<html lang="en">
<head>
  <base href="./">
  <?php include('head.php'); ?>

</head>
<body>
    <!-- include sidebar here -->
     <?php include('sidebar.php'); ?>

        <div class="wrapper d-flex flex-column min-vh-100">
          <?php include('header.php');?>

            <div class="body flex-grow-1">
                <div class="container-lg px-4">
                    <div class="row row-cols-2">
                        <div class="col">
                            <div class="card mb-4">
                                <div class="card-header">
                                 <strong>Chart</strong>
                                  <span class="small ms-1">Line</span>
                                </div>
                                <div class="card-body">
                                    <div class="example">
                                       <ul class="nav nav-underline-border" role="tablist">
                                           <li class="nav-item">
                                               <a class="nav-link active" data-coreui-toggle="tab" href="#preview-1000" role="tab">
                                                   <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                     <path fill="var(--ci-primary-color, currentcolor)" d="M444.4 235.236 132.275 49.449A24 24 0 0 0 96 70.072v364.142a24.017 24.017 0 0 0 35.907 20.839L444.03 276.7a24 24 0 0 0 .367-41.461ZM128 420.429V84.144l288.244 171.574Z" class="ci-primary" />
                                                   </svg>
                                                 Preview
                                               </a>
                                           </li>
                                           <li class="nav-item">
                                               <a class="nav-link" href="http://www.chartjs.org/" target="_blank">
                                                   <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                     <path fill="var(--ci-primary-color, currentcolor)" d="m388.632 393.82 107.191-137.88-107.139-137.762-25.26 19.644 91.864 118.122-91.92 118.236zm-240.053-19.639L56.712 255.999l91.917-118.176-25.258-19.646L16.177 255.993l107.137 137.826zM330.529 16h-32.97L178.441 496h32.971z" class="ci-primary" />
                                                   </svg>
                                                 Code
                                                </a>
                                           </li>
                                       </ul>
                                       <div class="tab-content rounded-bottom">
                                            <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1000">
                                               <div class="c-chart-wrapper">
                                                  <canvas id="canvas-1"></canvas>
                                               </div>
                                            </div>
                                       </div>
                                   </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                           <div class="card mb-4">
                                <div class="card-header">
                                  <strong>Chart</strong>
                                    <span class="small ms-1">Bar</span>
                                </div>
                                <div class="card-body">
                                    <div class="example">
                                        <ul class="nav nav-underline-border" role="tablist">
                                           <li class="nav-item">
                                               <a class="nav-link active" data-coreui-toggle="tab" href="#preview-1001" role="tab">
                                                   <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                       <path fill="var(--ci-primary-color, currentcolor)" d="M444.4 235.236 132.275 49.449A24 24 0 0 0 96 70.072v364.142a24.017 24.017 0 0 0 35.907 20.839L444.03 276.7a24 24 0 0 0 .367-41.461ZM128 420.429V84.144l288.244 171.574Z" class="ci-primary" />
                                                   </svg>
                                                 Preview
                                               </a>
                                           </li>
                                           <li class="nav-item">
                                                <a class="nav-link" href="http://www.chartjs.org/" target="_blank">
                                                   <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                        <path fill="var(--ci-primary-color, currentcolor)" d="m388.632 393.82 107.191-137.88-107.139-137.762-25.26 19.644 91.864 118.122-91.92 118.236zm-240.053-19.639L56.712 255.999l91.917-118.176-25.258-19.646L16.177 255.993l107.137 137.826zM330.529 16h-32.97L178.441 496h32.971z" class="ci-primary" />
                                                   </svg>
                                                  Code
                                                </a>
                                           </li>
                                       </ul>
                                       <div class="tab-content rounded-bottom">
                                           <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1001">
                                                <div class="c-chart-wrapper">
                                                    <canvas id="canvas-2"></canvas>
                                                </div>
                                           </div>
                                       </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card mb-4">
                                <div class="card-header">
                                   <strong>Chart</strong>
                                   <span class="small ms-1">Doughnut</span>
                                </div>
                                <div class="card-body">
                                    <div class="example">
                                       <ul class="nav nav-underline-border" role="tablist">
                                            <li class="nav-item">
                                               <a class="nav-link active" data-coreui-toggle="tab" href="#preview-1002" role="tab">
                                                  <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                       <path fill="var(--ci-primary-color, currentcolor)" d="M444.4 235.236 132.275 49.449A24 24 0 0 0 96 70.072v364.142a24.017 24.017 0 0 0 35.907 20.839L444.03 276.7a24 24 0 0 0 .367-41.461ZM128 420.429V84.144l288.244 171.574Z" class="ci-primary" />
                                                   </svg>
                                                 Preview
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="http://www.chartjs.org/" target="_blank">
                                                   <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                        <path fill="var(--ci-primary-color, currentcolor)" d="m388.632 393.82 107.191-137.88-107.139-137.762-25.26 19.644 91.864 118.122-91.92 118.236zm-240.053-19.639L56.712 255.999l91.917-118.176-25.258-19.646L16.177 255.993l107.137 137.826zM330.529 16h-32.97L178.441 496h32.971z" class="ci-primary" />
                                                   </svg>
                                                 Code
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="tab-content rounded-bottom">
                                           <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1002">
                                                <div class="c-chart-wrapper">
                                                    <canvas id="canvas-3"></canvas>
                                                </div>
                                           </div>
                                        </div>
                                   </div>
                               </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <strong>Chart</strong>
                                    <span class="small ms-1">Radar</span>
                                </div>
                                <div class="card-body">
                                    <div class="example">
                                        <ul class="nav nav-underline-border" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" data-coreui-toggle="tab" href="#preview-1003" role="tab">
                                                    <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                        <path fill="var(--ci-primary-color, currentcolor)" d="M444.4 235.236 132.275 49.449A24 24 0 0 0 96 70.072v364.142a24.017 24.017 0 0 0 35.907 20.839L444.03 276.7a24 24 0 0 0 .367-41.461ZM128 420.429V84.144l288.244 171.574Z" class="ci-primary" />
                                                    </svg>
                                                 Preview
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="http://www.chartjs.org/" target="_blank">
                                                    <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                       <path fill="var(--ci-primary-color, currentcolor)" d="m388.632 393.82 107.191-137.88-107.139-137.762-25.26 19.644 91.864 118.122-91.92 118.236zm-240.053-19.639L56.712 255.999l91.917-118.176-25.258-19.646L16.177 255.993l107.137 137.826zM330.529 16h-32.97L178.441 496h32.971z" class="ci-primary" />
                                                    </svg>
                                                 Code
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="tab-content rounded-bottom">
                                            <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1003">
                                                <div class="c-chart-wrapper">
                                                    <canvas id="canvas-4"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <strong>Chart</strong>
                                    <span class="small ms-1">Pie</span>
                                </div>
                                <div class="card-body">
                                    <div class="example">
                                        <ul class="nav nav-underline-border" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" data-coreui-toggle="tab" href="#preview-1004" role="tab">
                                                    <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                        <path fill="var(--ci-primary-color, currentcolor)" d="M444.4 235.236 132.275 49.449A24 24 0 0 0 96 70.072v364.142a24.017 24.017 0 0 0 35.907 20.839L444.03 276.7a24 24 0 0 0 .367-41.461ZM128 420.429V84.144l288.244 171.574Z" class="ci-primary" />
                                                    </svg>
                                                 Preview
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" href="http://www.chartjs.org/" target="_blank">
                                                    <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                        <path fill="var(--ci-primary-color, currentcolor)" d="m388.632 393.82 107.191-137.88-107.139-137.762-25.26 19.644 91.864 118.122-91.92 118.236zm-240.053-19.639L56.712 255.999l91.917-118.176-25.258-19.646L16.177 255.993l107.137 137.826zM330.529 16h-32.97L178.441 496h32.971z" class="ci-primary" />
                                                    </svg>
                                                 Code
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="tab-content rounded-bottom">
                                            <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1004">
                                                <div class="c-chart-wrapper">
                                                   <canvas id="canvas-5"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card mb-4">
                                <div class="card-header">
                                    <strong>Chart</strong>
                                    <span class="small ms-1">Polar Area</span>
                                </div>
                            <div class="card-body">
                            <div class="example">
                               <ul class="nav nav-underline-border" role="tablist">
                                   <li class="nav-item">
                                       <a class="nav-link active" data-coreui-toggle="tab" href="#preview-1005" role="tab">
                                            <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                <path fill="var(--ci-primary-color, currentcolor)" d="M444.4 235.236 132.275 49.449A24 24 0 0 0 96 70.072v364.142a24.017 24.017 0 0 0 35.907 20.839L444.03 276.7a24 24 0 0 0 .367-41.461ZM128 420.429V84.144l288.244 171.574Z" class="ci-primary" />
                                            </svg>
                                         Preview
                                       </a>
                                   </li>
                                   <li class="nav-item">
                                       <a class="nav-link" href="http://www.chartjs.org/" target="_blank">
                                            <svg class="icon me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                               <path fill="var(--ci-primary-color, currentcolor)" d="m388.632 393.82 107.191-137.88-107.139-137.762-25.26 19.644 91.864 118.122-91.92 118.236zm-240.053-19.639L56.712 255.999l91.917-118.176-25.258-19.646L16.177 255.993l107.137 137.826zM330.529 16h-32.97L178.441 496h32.971z" class="ci-primary" />
                                            </svg>
                                         Code
                                        </a>
                                   </li>
                               </ul>
                               <div class="tab-content rounded-bottom">
                                    <div class="tab-pane p-3 active preview" role="tabpanel" id="preview-1005">
                                       <div class="c-chart-wrapper">
                                           <canvas id="canvas-6"></canvas>
                                       </div>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
        </div>
      </div>
     </div>
       <?php include('footer.php'); ?>
    </div>

    <!-- CoreUI and necessary plugins-->
    <script src="vendors/@coreui/coreui/js/coreui.bundle.min.js"></script>
    <script src="vendors/simplebar/js/simplebar.min.js"></script>
    <script>
      const header = document.querySelector("header.header");

      document.addEventListener("scroll", () => {
        if (header) {
          header.classList.toggle("shadow-sm", document.documentElement.scrollTop > 0);
        }
      });
    </script>
    <script src="vendors/chart.js/js/chart.umd.js"></script>
    <script src="vendors/@coreui/chartjs/js/coreui-chartjs.js"></script>
    <script src="js/charts.js"></script>
</body>
</html>