<?php require_once("includes/initialize.php"); ?>
<?php include_layout_web("header.php");
if ($session->is_logged_in()) 
{ 

}
?>
<style>
.form-check-input
{    opacity: 1 !important;
    display: block !important;}
</style>
<?php
$time_start = date("h:i:s A"); 
$_SESSION['start'] = $time_start;
if(isset($_SESSION['cor_id']))
{
	
unset($_SESSION['start']);
//unset($_SESSION['cor_id']);
 $sql=Question::find_by_topic_id($_SESSION['cor_id']);
foreach($sql as $row)
{
$m[]=$row->id;
$m1[]=$row->marks;
$n[]=0;
}
 $ms=implode(",",$m);

 $ms1=implode(",",$n);
 
    $data=new Result();	
	$data->cid=$_SESSION['user_id'];
	$data->topic_id=$_SESSION['cor_id'];
	$data->qts=$ms;
	$data->answer=$ms1;
	$data->marks_obtain=0;
	$data->attempt=1;
	date_default_timezone_set('Asia/Kolkata');
	$data->start=$_SESSION['start'];
	$data->end=date("h:i:s");
    $data->date=date('Y-m-d H:i:s');
	$data->status="Active";
	//$pp=$data->create();
	if($pp)
   {
	?>
<script>
function Redirect()
{
 alert("Your Exam Not Completed");
 window.location="courses.html";
}
setTimeout('Redirect()', 1000);
</script>
<?php
   }
}
$cor_id='';
if(isset($_POST['cor_id']))
{
$cor_id=$_POST['cor_id'];
$_SESSION['cor_id']=$cor_id;
}else
{
  ?>
<script>
	function Redirect()
	  {
		window.location="quiz.php";
	  }
	  setTimeout('Redirect()', 0);
</script>
<?php	
}
$rws = Topic::find_by_id($_SESSION['cor_id']);
?>
<link rel="stylesheet" href="css/jquery.keypad.css">
<script src="<?=BASE_PATH?>js/jquery-1.10.2.min.js"></script>
<script src="js/countdown.js"></script>

<div class="main-wrapper">
  <div class="breadcrumb-wrapper">
    <div class="container">
    <h1 class="page-title"><?=$rws->name?> Exam</h1>
      <div class="row">
        <div class="col-xs-12 col-sm-8">
          <ol class="breadcrumb hidden-xs">
            <li><a href="index.html">Home</a></li>
            <li class="active">My Questions</li>
          </ol>
        </div>
        <div class="col-xs-12 col-sm-4">
          <div id='timer'>
            <?php
	  $times=0;
	  $top=Topic::find_by_id($_POST['cor_id']);
	  $times=$top->timer*60;
	  ?>
            <script type="application/javascript">
                  var myCountdownTest = new Countdown({
                  time: <?=$times?>, 
                   width:200, 
                   height:80, 
                   rangeHi:"minute"
                  });
           </script> 
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="course-detail-header">
    <div class="container">
      <div class="content">     
        <ul class="meta-list clearfix" style="margin-left:0px;">
          <?php

$co =  Question::count_by_topic_id($rws->id);
$sum = Question::find_by_sum($rws->id);
$gks = Result::find_by_id($rws->id);
?>
          <li>
            <div class="meta-category">
              <div class="content">
                <h6>Total Question : <?=$co?></h6>
              </div>
            </div>
          </li>
          <li>
            <div class="meta-category">
              <div class="content">
                <h6>Total Marks : <?=$rws->marks?></h6>
              </div>
            </div>
          </li>
       <?php
	   if($rws->calculator!=0)
	   {
	   ?>
          <li>
          
          <div class="meta-category">
              <div class="content">
          <h6><a title="Calculator" href="#myModal" data-backdrop="false" data-toggle="modal">
          <i class="fa fa-calculator" style="font-size: 20px;"></i>&nbsp;&nbsp;<span class="hs">Calculator</span></a></h6>
          </div></div>
          </li>
          <?php
		  }
	   ?>
       <li><div class="meta-category">
              <div class="content">
            <h6><a title="Question Paper" href="#myPaper"  data-toggle="modal">
         <i class="fa fa-edit" style="font-size: 20px;"></i>&nbsp;&nbsp;<span class="hs">Question Paper</span></a></h6>
                </div>  </div>
                </li>
           <li><div class="meta-category">
              <div class="content">
                <h6> <a title="General Instructions" href="#instruction" data-toggle="modal">
               <i class="fa fa-info" style="font-size: 20px;"></i>&nbsp;&nbsp;<span class="hs">Instructions</span></a></h6>
                </div></div>
                </li>
                <li>&nbsp;</li>
        </ul>
      </div>
    </div>
  </div>
         <?php
		 $m[]='';
			$st=$cor_id;
			$sql=Question::find_by_dtid($st);
			foreach($sql as $row)
            {
            $m[]=Question::count_by_mark($st,$row->marks);
            $m1[]=$row->marks;
            }
			$le=sizeof($m);
			?>
  <div class="equal-content-sidebar-wrapper">
  <div class="equal-content-sidebar-by-gridLex right-sidebar">
    <div class="container">
      <div class="GridLex-grid-noGutter-equalHeight">
        <div class="GridLex-col-8_sm-8_xs-12_xss-12">
          <div class="content-wrapper">
           <form class="form-horizontal" role="form" id='login' method="post" action="result.php">
                  <?php 
				     $con = mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME); 
				    $res = mysqli_query($con,"SELECT * FROM `que_ans` WHERE `topic_id`=$cor_id  ORDER BY RAND()");
                    $rows = mysqli_num_rows($res);
					$i=1;
                    while($result=mysqli_fetch_array($res))
					{
					?>
                  <?php if($i==1)
					{
					?>
                  <div id='question<?php echo $i;?>' class='cont'>
                    <div class="alert alert-success"> Question For <strong><?=$result['marks']?></strong> Marks</div>
                    <p class='questions' id="qname<?php echo $i;?>"><?php echo $i?>).&nbsp;&nbsp;<?php echo $result['qname'];?></p>
                    <?php
				  if($result['image']!='')
						{
							echo '<img src="public/ckeditor/files/Uploads/exam/'.$result['image'].'" style="width:auto;"><br>';
							}
				  ?>
                  <?php
				  $to=0;
                  if($result['ans1']!=0 || $result['ans1']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"   value="1" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans1'], ".jpg") !== false){
						 echo '(a) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans1'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans1'];
					 }
					 ?> <br/>
                    <?php
					}
					?>
                    <?php
				  $to=0;
                  if($result['ans2']!=0 || $result['ans2']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="2" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans2'], ".jpg") !== false){
						 echo '(b) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans2'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans2'];
					 }
					 ?> <br/>
                    <?php
				  }
					?>
                    <?php
				  $to=0;
                  if($result['ans3']!=0 || $result['ans3']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="3" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans3'], ".jpg") !== false){
						 echo '(c) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans3'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans3'];
					 }
					 ?> <br/>
                    <?php
				  }
				  ?>
                  <?php
				  $to=0;
                  if($result['ans4']!=0 || $result['ans4']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="4" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                   <?php
					 if(strpos($result['ans4'], ".jpg") !== false){
						 echo '(d) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans4'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans4'];
					 }
					 ?> <br/>
                    <?php
				  }
					?>
                 
                    <?php
					if($to==0)
					{
                     echo '<div><input type="text" id="radio1_'.$result['id'].'" name="'.$result['id'].'" class="form-control defaultKeypad question'.$i.'"></div>' ;
					}else
					{
					?>
                    <input type="radio"   checked='checked' style='display:none' value="0" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/><?php
					}
					?>
                    <br/>
                    <button id='<?php echo $i;?>' class='mark btn btn-default' type='button' >Mark for Review</button>
                    <button id='<?php echo $i;?>' class='clear btn btn-default' type='button' >Clear</button>
                    <button id='<?php echo $i;?>' class='next btn btn-primary' type='button'>Save & Next</button>
                  </div>
                  <?php }elseif($i<1 || $i<$rows){?>
                  <div id='question<?php echo $i;?>' class='cont'>
                    <div class="alert alert-success"> Question For <strong><?=$result['marks']?></strong> Marks</div>
                    <p class='questions' id="qname<?php echo $i;?>"><?php echo $i?>).&nbsp;&nbsp;<?php echo $result['qname'];?></p>
                    <?php
				  if($result['image']!='')
					{
					echo '<img src="public/ckeditor/files/Uploads/exam/'.$result['image'].'" style="width:auto;"><br>';
					}
				  ?>
                  <?php
				  $to=0;
                  if($result['ans1']!=0 || $result['ans1']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="1" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans1'], ".jpg") !== false){
						 echo '(a) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans1'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans1'];
					 }
					 ?> <br/>
                    <?php
				  }
					?>
                    <?php
				  $to=0;
                  if($result['ans2']!=0 || $result['ans2']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="2" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans2'], ".jpg") !== false){
						 echo '(b) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans2'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans2'];
					 }
					 ?> <br/>
                    <?php
				  }
				  ?>
                  <?php
				  $to=0;
                  if($result['ans3']!=0 || $result['ans3']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="3" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans3'], ".jpg") !== false){
						 echo '(c) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans3'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans3'];
					 }
					 ?> <br/>
                    <?php
				  }
				  ?>
                  <?php
				  $to=0;
                  if($result['ans4']!=0 || $result['ans4']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="4" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans4'], ".jpg") !== false){
						 echo '(d) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans4'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans4'];
					 }
					 ?> <br/>
                    <?php
				  }
				  ?>
                  
                    <?php
					if($to==0)
					{
                     echo '<div><input type="text" id="radio1_'.$result['id'].'" name="'.$result['id'].'" class="form-control defaultKeypad question'.$i.'"></div>' ;
					}else
					{
					?>
                    <input type="radio"  checked='checked' style='display:none' value="0" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/><?php
					}
					?>
                    <br/>
                    <button id='<?php echo $i;?>' class='previous btn btn-default' type='button'>Previous</button>
                    <button id='<?php echo $i;?>' class='mark btn btn-default' type='button' >Mark for Review</button>
                    <button id='<?php echo $i;?>' class='clear btn btn-default' type='button' >Clear</button>
                    <button id='<?php echo $i;?>' class='next btn btn-primary' type='button' >Save & Next</button>
                  </div>
                  <?php }elseif($i==$rows){?>
                  <div id='question<?php echo $i;?>' class='cont'>
                    <div class="alert alert-success"> Question For <strong><?=$result['marks']?></strong> Marks</div>
                    <p class='questions' id="qname<?php echo $i;?>"><?php echo $i?>).&nbsp;&nbsp;<?php echo $result['qname'];?></p>
                    <?php
				   if($result['image']!='')
					{
					echo '<img src="public/ckeditor/files/Uploads/exam/'.$result['image'].'" style="width:auto;"><br>';
					}
				  ?>
                  <?php
				  $to=0;
                  if($result['ans1']!=0 || $result['ans1']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="1" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                   <?php
					 if(strpos($result['ans1'], ".jpg") !== false){
						 echo '(a) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans1'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans1'];
					 }
					 ?> <br/>
                    <?php
				  }
				  ?>
                    <?php
				  $to=0;
                  if($result['ans2']!=0 || $result['ans2']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="2" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans2'], ".jpg") !== false){
						 echo '(b) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans2'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans2'];
					 }
					 ?> <br/>
                    <?php
				  }
				  ?>
                    <?php
				  $to=0;
                  if($result['ans3']!=0 || $result['ans3']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="3" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                   <?php
					 if(strpos($result['ans3'], ".jpg") !== false){
						 echo '(c) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans3'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans3'];
					 }
					 ?> <br/>
                    <?php
				  }
				  ?>
                    <?php
				  $to=0;
                  if($result['ans4']!=0 || $result['ans4']!=NULL)
				  {
					$to++;  
				  ?>
                    <input type="radio" class="form-check-input"  value="4" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/>
                    <?php
					 if(strpos($result['ans4'], ".jpg") !== false){
						 echo '(d) <img src="public/ckeditor/files/Uploads/exam/'.$result['ans4'].'" style="width:auto;">';
					 }else
					 {
					 echo $result['ans4'];
					 }
					 ?> <br/>
                    <?php
				  }
				  ?>
                   <?php
					if($to==0)
					{
                    echo '<div><input type="text" id="radio1_'.$result['id'].'" name="'.$result['id'].'" class="form-control defaultKeypad question'.$i.'"></div>' ;
					}else
					{
					?>
                    <input type="radio"   checked='checked' style='display:none' value="0" id='radio1_<?php echo $result['id'];?>' name='<?php echo $result['id'];?>'/><?php
					}
					?>
                    <br/>
                    <button id='<?php echo $i;?>' class='previous btn btn-default' type='button'>Previous</button>
                    <button id='<?php echo $i;?>' class='mark btn btn-default' type='button' >Mark for Review</button>
                    <button id='<?php echo $i;?>' class='clear btn btn-default' type='button' >Clear</button>
                    <button id='<?php echo $i;?>' class='next btn btn-primary' type='submit'>Submit</button>
                  </div>
                  <?php } $i++;} ?>
                  
                </form>
          </div>
        </div>
        <div class="GridLex-col-4_sm-4_xs-12_xss-12">
          <aside class="sidebar-wrapper for-blog">
          <div class="review-form-wrapper mb-0">
            <div class="GridLex-grid-noGutter-equalHeight">
             <div class="col-12">
              
          <div class="calculator container-fluid">
          
          <?php
		       $i=1;
			   $tt=Question::count_by_topic_id($rws->id);
			   $tt=$tt+1;
			   while($i!=$tt)
			  {
				  if($i==1)
				  {
					  $my="visit";
					  }else
					  {
						   $my="";
						  }
			  ?>
               <div class="gk <?=$my?> ques<?=$i?>" id="<?=$i?>"><a  href="javascript:void(0)"><?=$i?></a></div>
             <?php
				$i++;}
	  			?>
      </div>
            
             <?php
			
			  ?>
             </div>
             </div>
              </div>
           </aside>
        </div>
      </div>
    </div>
  </div>
</div>

</div>
<?php
	  $times=0;
	  $top=Topic::find_by_id($_POST['cor_id']);
	  $times=$top->timer*60*1000;
	  ?>
    <script>
	$(document).ready(function()
       {
		$('.cont').addClass('hide');
		count=$('.questions').length;
		 $('#question'+1).removeClass('hide');
		  });
		 $(document).on('click','.next',function(){			
		     last=parseInt($(this).attr('id'));			 
		     nex=last+1;
			 last2=last-1
			 $('.ques'+nex).addClass('visit');
			 		 
		     $('#question'+last).addClass('hide');		     
		     $('#question'+nex).removeClass('hide');
			 var ans= $('#question'+last+' input[type=radio]:checked').val();
			 if(ans!=0 && ans!=undefined)		
			 {
				 $('.ques'+last).append('<div class="badge badges badge-pill badge-info bts'+last+'">A</div>');
				 $('.ques'+last).removeClass('visit');	 
				 }
				  var ans= $('#question'+last+' input[type=text]').val();
			 if(ans!=0 && ans!=undefined)		
			 {
				 $('.ques'+last).append('<div class="badge badges badge-pill badge-info bts'+last+'">A</div>');
				 $('.ques'+last).removeClass('visit');	 
				 }
		 });
		 
		 $(document).on('click','.previous',function(){
             last=parseInt($(this).attr('id')); 			        
             pre=last-1;
			 pre2=last+1;			
             $('#question'+last).addClass('hide');             
             $('#question'+pre).removeClass('hide');
			 $('.ques'+pre).addClass('visit');
			
			 var ans= $('#question'+last+' input[type=radio]:checked').val();
			  if(ans!=0 && ans!=undefined)			
			 {
				
				 $('.ques'+last).append('<div class="badge badges badge-pill badge-info bts'+last+'">A</div>'); 
				  $('.ques'+last).removeClass('visit');
				 }
				  var ans= $('#question'+last+' input[type=text]').val();
			 if(ans!=0 && ans!=undefined)		
			 {
				 $('.ques'+last).append('<div class="badge badges badge-pill badge-info bts'+last+'">A</div>');
				 $('.ques'+last).removeClass('visit');	 
				 }
         });
		 
		  $(document).on('click','.clear',function(){
             last=parseInt($(this).attr('id'));
			 $('#question'+last+' input[type=radio]').removeAttr("checked");
			  $('.bts'+last).remove(); 
			 
			   $('.question'+last).val('');
			  $('.bts'+last).remove(); 
			 });
			  $(document).on('click','.mark',function(){
             last=parseInt($(this).attr('id'));
			 $('.ques'+last).append('<div class="badge badges2 badge-pill badge-remark bts'+last+'">R</div>'); 
			
			 });
			 
             $(document).on('click','.gk',function(){			
		     last=parseInt($(this).attr('id'));
		     
			 $( ".cont" ).each(function( index ) {
  				$(".cont").addClass('hide'); 
				         
				});
			   $('#question'+last).removeClass('hide');         
              $('.ques'+last).addClass('visit');
		 });
         setTimeout(function() {
             $("form").submit();			 
          }, <?=$times?>);
		</script> 
        
    <script>
		$(document).ready(function()
       { 
        $(document).bind("contextmenu",function(e){
        return false;
       }); 
     })
	</script>
    
    <!-- Draggable Model -->


<?php  include("include/paper.php"); ?>
<?php  include("include/instr.php"); ?>
<?php  include("include/calct.php"); ?>
<?php include_layout_web("footer.php"); ?>

<script src="js/jquery.plugin.min.js"></script>
<script src="js/jquery.keypad.js"></script>
<script>
$(function () {
	$('.defaultKeypad').keypad({onClose: function() {		
	}});
	});
</script>
