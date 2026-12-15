<html>
<body bgcolor=pink text=brown>
<marquee><h1>B11313067育安跳樓大拍賣會場</marquee>

<form action="" method="post">
	<p>一、拍賣品<br>
		nike   (3800元) <input type=checkbox name='nike' value=1>
                <img src=nike.jpg width=250><br>
		adidas (2800元) <input type=checkbox name='adidas' value=1>
                <img src=Adidas.jpg width=250><br>
                puma   (1800元) <input type=checkbox name='puma' value=1>
                <img src=puma.jpg width=250>
        <p>二、服飾 (800元)<br> <img src=shopping.jpg width=150><br>
		<input type=radio name= "a" value="0" <label>0</label>
		<input type=radio name= "a" value="1" <label>1</label>
		<input type=radio name= "a" value="2" <label>2</label>
		<input type=radio name= "a" value="3" <label>3</label>
                <input type=radio name= "a" value="4" <label>4</label>
	<p> <input type="submit" value="點我送出" >

</form>

</body> 
</html>

<?php
	error_reporting(0);
	$nike = $_POST['nike'];
	$adidas = $_POST['adidas'];
        $puma = $_POST['puma'];
	$a  = $_POST['a'];
	$sum = 0;
	if($nike)   {echo " 您買了一個nike球鞋, 恭喜! 恭喜!";   $sum += 3800;}
        if($adidas) {echo " 您買了一個adidas球鞋, 恭喜!";       $sum += 2800;}
        if($puma)   {echo " 您買了一個puma球鞋, 恭喜!";         $sum += 1800;}
        if($a)      {echo " 您買了 $a 服飾, 恭喜 $a 點點!";     $sum += $a * 800;}
        if($nike || $adidas || $puma) echo "總價= $sum, 從您的帳戶扣除, 謝謝光臨";
	else echo "最少要買一個球鞋喔";
?>