<form action="<?=base_url()?>" method="post">
	

	<select name="category_id" style="width:70%;margin: 5px;">
		<option value="">Pilih Category</option>
		<?php foreach($categories as $l => $val):

			if ($val['id'] == $category_select){
				$selected="selected";
			} else $selected = '';
			?>
			<option value="<?=$val['id']?>" <?=$selected?>><?=$val['name']?></option>
		<?php endForeach; ?>
	</select><br>


	<select name="brand_id" style="width:70%;margin: 5px;">
		<option value="">Pilih Brand</option>
		<?php foreach($brands as $l => $val):?>
			<option value="<?=$val['id']?>"><?=$val['name']?></option>
		<?php endForeach; ?>
	</select><br>


	<input type="" name="dflash_provider_name" style="margin:5px;width: 70%;" placeholder="Masukkan Nama Provider Dflash "><br>

	<input type="" name="provider_name_show" style="margin:5px;width: 70%;" placeholder="Nama Provider Tampil "><br>



	<input type="" name="dflash_product_codes" style="margin:5px;width: 70%;" placeholder="Masukkan product code dflash di pisahkan tanda koma (',') "><br>
	<button type="submit" name="submit">Simpan</button>
</form>