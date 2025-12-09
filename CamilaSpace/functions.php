<?php
function redirect($url)
{?>
	<script type="text/javascript">
		document.location.href="<?php echo $url;?>";
</script>
<?php
 die;
}
?>

<?php
function nonErrorState($name, $data, $label, $feedback)
{?>
	<?php
	echo '<div class="form-group has-success">';
	echo '<label class="control-label"> '.$label.' :</label>';
	echo '<input type="text" name='.$name.' class="form-control" value="'.$_SESSION[$data].'">';
	echo '<span class="help-block" id='.$feedback.'> '.$label.' success</span>';
	echo '</div>';

}
?>

<?php
function defaultState($name, $data, $label, $feedback)
{?>
	<?php
	echo '<div class="form-group">';
	echo '<label class="control-label"> '.$label.' :</label>';
	echo '<input type="text" name='.$name.' class="form-control">';
	echo '<span class="help-block" id='.$feedback.'></span>';
	echo '</div>';

}
?>


<?php
function nullError($name, $data, $label) //fnNull null 
{?>
	<?php
		echo '<div class="form-group has-error">';
		echo '<label class="control-label"> '.$label.' :</label>';
		echo '<input type="text" name='.$name.' class="form-control">';
		echo '<span class="help-block"> '.$label.' cannot be blank </span>';
		echo '</div>';
}
?>




<!--
if(isset($_SESSION['fnData'])) //previous data success state
					{
					echo '<div class="form-group has-success">';
					echo '<label class="control-label">First Name:</label>';
					echo '<input type="text" name="firstName" class="form-control" value="'.$_SESSION['fnData'].'">';
					echo '<span class="help-block" id="fnfeedback"></span>';
					echo '</div>';
					}-->
