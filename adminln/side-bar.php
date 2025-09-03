 <?
$Pagename=basename($_SERVER['PHP_SELF']); 
  ?>

  <div class="sidebar-wrapper" data-simplebar="true">
			<div class="sidebar-header">
				<div style="margin: 0 auto;">
				<a href="home.php"><img src="assets/images/our/logo-1.jpg" style="width: 200px;"></a>
				</div>
				
				<div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
				</div>
			</div>
			<!--navigation-->
			<ul class="metismenu" id="menu">
				<li class="<? if($Pagename=='home.php') { ?>mm-active<? } ?>">
					<a href="home.php">
						<div class="parent-icon"><i class='bx bx-home-circle'></i>
						</div>
						<div class="menu-title">Dashboard</div>
					</a>
				</li>
				
				<li class="<? if($Pagename=='add-blog.php') { ?>mm-active<? } ?>">
					<a href="add-blog.php">
						<div class="parent-icon"><i class="bx bx-user-circle"></i>
						</div>
						<div class="menu-title">Create Blog</div>
					</a>
				</li> 


				<li class="<? if($Pagename=='list-blog.php') { ?>mm-active<? } ?>">
					<a href="list-blog.php">
						<div class="parent-icon"><i class="lni lni-layout"></i>
						</div>
						<div class="menu-title">Manage Blog</div>
					</a>
				</li> 
				<li>
					<li class="<? if($Pagename=='add-video.php') { ?>mm-active<? } ?>">
					<a href="add-video.php">
						<div class="parent-icon"><i class="bx bx-video"></i>
						</div>
						<div class="menu-title">Manage Videos</div>
					</a>
				</li> 
				<li> 
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-gallery"></i>
</div>
<div class="menu-title">Manage Project</div>
</a>
<ul>
<li class="<? if($Pagename=='add-project.php') { ?>mm-active<? } ?>"> <a href="add-project.php"><i class="bx bx-right-arrow-alt"></i>Add Project</a>
</li>
<li class="<? if($Pagename=='list-project.php') { ?>mm-active<? } ?>"> <a href="list-project.php"><i class="bx bx-right-arrow-alt"></i>List Project</a></li>

</ul>
</li>

<li> 
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-gallery"></i>
</div>
<div class="menu-title">Manage Gallery</div>
</a>
<ul>
<li class="<? if($Pagename=='add-gallery.php') { ?>mm-active<? } ?>"> <a href="add-gallery.php"><i class="bx bx-right-arrow-alt"></i>Add Gallery</a>
</li>
<li class="<? if($Pagename=='list-gallery.php') { ?>mm-active<? } ?>"> <a href="list-gallery.php"><i class="bx bx-right-arrow-alt"></i>List Gallery</a></li>

</ul>
</li>

<li>
<a href="javascript:;" class="has-arrow" aria-expanded="false">
<div class="parent-icon"><i class="lni lni-graph"></i>
</div>
<div class="menu-title">Manage Career</div>
</a>
<ul>
<li class="<? if($Pagename=='list-role.php') { ?>mm-active<? } ?>"> <a href="list-role.php"><i class="bx bx-right-arrow-alt"></i>Manage Roll</a>
</li>
<li class="<? if($Pagename=='list-register.php') { ?>mm-active<? } ?>"> <a href="list-register.php"><i class="bx bx-right-arrow-alt"></i>List Registration</a></li>

</ul>
</li>


				<li class="<? if($Pagename=='change-password.php') { ?>mm-active<? } ?>">
					<a href="change-password.php">
						<div class="parent-icon"><i class="lni lni-keyword-research"></i>
						</div>
						<div class="menu-title">Change Password</div>
					</a>
				</li>
				
				<li>
					<a href="logout.php">
						<div class="parent-icon"><i class="fadeIn animated bx bx-log-out"></i>
						</div>
						<div class="menu-title">Logout</div>
					</a>
				</li>
			</ul>
			<!--end navigation-->
		</div>