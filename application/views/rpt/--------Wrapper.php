<?php
if ( isset($word_header) ) {
?>
<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
    <head>
    <title>Microsoft Office HTML Example</title>
    <!--[if gte mso 9]>
    <xml>
    <w:WordDocument>
    <w:View>Print</w:View>
    <w:Zoom>100</w:Zoom>
    <w:DoNotOptimizeForBrowser/>
    </w:WordDocument>
    </xml>
    <![endif]-->
    <style><!-- 
	@page
	{
	    size:21cm 29.7cmt;  /* A4 */
	    margin:0.5cm 0.5cm 0.5cm 0.5cm; /* Margins: 2.5 cm on each side */
	    mso-page-orientation: portrait;  
	}
	@page WordSection1 { }
	div.WordSection1 { page:WordSection1; }
	--></style>
	    <?php
	} else {?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
	<link rel="icon" type="image/png" href="img/Printer.png">
		<?php
	    }
	    ?>
	    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	    <style type="text/css">
	    </style>

	    <title>Печать <?php echo $user_data['title'] ?></title>
    </head>

    <body>
	<?php if ($show_controls && !isset($word_header) ) { ?>
	<style type="text/css">
	</style>
	<script type="text/javascript">
	    function sendemail(fext) {
		if (opener && opener.Acc.sendEmail) {
		    var subject = '<?php echo addslashes($user_data['title']) ?>';
		    var text = '<?php echo addslashes($user_data['msg']) ?>'.replace(/\\n/img, '\n');
		    var to = '<?php echo addslashes($user_data['email']) ?>';
		    var fgenerator = '<?php echo $_GET['mod']; ?>';
		    var doc_view_id = '<?php echo $user_data['doc_view_id'] ? $user_data['doc_view_id'] : $_GET['doc_view_id']; ?>';
		    opener.Acc.sendEmail(to, subject, text, fgenerator, doc_view_id, fext);
		}
		else {
		    alert('Opener not defined!!!');
		}
	    }
	</script>
	<div class="no_print appbar" align="center">
		<?php
		if ($export_types):
		    foreach ($export_types as $ext => $name):?>
			<div class="gray_grad" style="display:inline-block;padding:3px;font-size:12px;"><a href="javascript:location.href+='&out_type=<?php echo $ext ?>'" style="color:#333;" title="Скачать"><?php echo $name ?><img src="img/down.png" width="24" height="24" border="0" align="absmiddle" /></a> <a href="javascript:sendemail('<?php echo $ext ?>')" style="color:black;font-size:12px;" title="Отправить по Email"><img src="img/email.png" width="24" height="24" border="0" align="absmiddle" /></a></div>
			<?php
		    endforeach;
		endif;
		?>
	    <div style="display:inline-block;width:30px;">&nbsp;</div>
	    <div class="gray_grad" style="display:inline-block;padding:3px;">
		<a href="javascript:window.print()"style="color:black;font-size:12px;">Напечатать <img src="img/print.png" border="0" align="absmiddle" /></a>
	    </div>
	</div>
	<?php } echo "<div align='center' class='WordSection1'>$html</div>" ?>
    </body>
</html>
