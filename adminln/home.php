<?php

function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';

$sel_total_blogs = mysqli_query($conn,"select * from blogs order by id desc");
$total_blogs = mysqli_num_rows($sel_total_blogs);

$sel_total_active = mysqli_query($conn,"select * from blogs where status = '1' order by id desc");
$total_active = mysqli_num_rows($sel_total_active);

$sel_total_inactive = mysqli_query($conn,"select * from blogs where status = '0' order by id desc");
$total_inactive = mysqli_num_rows($sel_total_inactive);

?><body>

				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
					<div class="col">
						<div class="card radius-10 bg-primary  Packed bg-gradient">
							<div class="card-body">
								<a href="list-blog.php">
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Total Blogs</p>
										<h4 class="my-1 text-white"><?=$total_blogs; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="bx bx-cart-alt"></i>
									</div>
								</div>
							</div></a>
						</div>
					</div>
					<div class="col">
						<div class="card radius-10 bg-danger Shipped bg-gradient">
							<div class="card-body">
								<a href="list-blog.php?status=1">
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Active Blogs</p>
										<h4 class="my-1 text-white"><?=$total_active; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="fadeIn animated bx bx-cookie"></i>
									</div>
								</div></a>
							</div>
						</div>
					</div>
					<div class="col">
						<div class="card radius-10 bg-warning Delivered bg-gradient">
							<div class="card-body">
								<a href="list-blog.php?status=0">
								<div class="d-flex align-items-center">
									<div>
										<p class="mb-0 text-white">Inactive Blogs</p>
										<h4 class="text-white my-1"><?=$total_inactive; ?></h4>
									</div>
									<div class="text-white ms-auto font-35"><i class="bx bx-cart-alt"></i>
									</div>
								</div></a>
							</div>
						</div>
					</div>
					
				</div>
				
			</div>
		</div>
		<!--end page wrapper -->
		<!--start overlay-->
		
	</div>
	<!--end wrapper-->
	<!--start switcher-->
	

   <?php
   
}

include 'template.php';

?>