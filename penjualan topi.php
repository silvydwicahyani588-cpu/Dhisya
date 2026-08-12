<html>
   <head>
      <title>table sederhana</title>
	  <style>
	              html, body {
					  margin: 0;
					  padding: 0;
				  height: 100%;
			}
			table {
			    width: 100%;
				height :100%;
				border-collapase: collapase;
			}
			th, td {
				border: 1px solid black;
				text-align: center;
				
			}
			/*mengatur lebar kolom 1*/
			th.kecil, td.kecil{
			    width: 100px;
			}
			*/Mengatur tinggi kolom*/
			tr.baris1 td {
				 height: 5%;  /*Baris pertama: 40% dari tinggi tabel*/
			}
			tr.baris2 td { 
			     height:15%; /*Baris kedua:30% dari tinggi tabel*/
			}
			tr.baris3 td {
				height:80%; /*baris ketiga :30% dari tinggi tabel*/
		    }
			/* Layout teks kiri-kanan di dalam sel */
			.cell-flex {
				display: flex;
				justify-content: space-between; /* pisahkan kiri & kanan */
				align-items: center; /*vertikal tengah */
				height: 100%;
				padding: 0 5px;
			}
			
			/* Bungkus teks kiri dan kanan */
			.left-text, .right-text {
				display: flex;
				flex-direction: colum; /* dua teks di tumpuk */
				gap: 2px; /* jarak antar teks */
			}
		</style>
	</head>
	<body>
	
	<?php
echo"<table border='1'>";
        echo"<tr class='baris1'>
            <th class='kecil'>
			<div class='cell-flex'>
			        <div class='left-teks'>
					     <span>PUMA SNEAKRS </span>
					</div>
					<div class='right-teks'>
					     <span>TLP +6283892551311 Mail  : pumasneakrs@gmail.com</span>
					</div>
				</div>		 	 
            </th>
            </tr>";
         
        echo"<tr class='baris2'>
              <td class='kecil'>
			  <div class='cell-flex'>
			  <!-- kiri:logo.PNG + nama -->
			  <div class='lift-teks' style='dispalay:flex aling-items:center: gap:10px:'>
			  <img src='logo.PNG'alt='logo'width='100'hegiht='80'>
			  <span><b></b></span>
			  </div>
			  <!-- tengah: menu -->
					<div class='menu'>
					     <a href='home.php'>home</a> |
						 <a href='profil.php'>profil</a> |
						 <a href='stok.php'>Stok Barang</a> |
						 <a href='tambah.php'>Tambah Penjualan</a> |
						 <a href='kontak.php'>Kontak</a>
					 </div>

			            <!-- kanan: search -->
			              <div class='search'>
                          <form action='cari.php' method='get'>
						        <input type='teks' name='q' placeholder='Cari...'>
								<input type='submit' flue='cari'>
							</form>
							</div>
							 

              </td>
             </tr>";

        echo "<tr class='baris3'>
        <td class='kecil'>
            <div class='row-card' style='display:flex; justify-content:space-around; gap:20px;'>

                <div class='card' style='background:#111; color:white; width:30%; padding:15px; text-align:center;'>
                    <img src='topi1.JPG' style='width:100%; height:auto;'>
                    <h2>Rp.25.000.00 <small>/ satu topi</small></h2>
                    <h3>TOPI PANTAI</h3>
                    <p>fungsi : melindungi kulit kepala dari sinar matahari</p>
                    <p>warna : navy,hitam dan cream</p>
                    <p>desain dan gaya : menggunakan motif corak yang astetik</p>
                    <button style='margin-top:10px; padding:8px 15px; border:1px solid gold; background:none; color:white;'>GET NOW</button>
                </div> 

                <!-- Card 2 -->
                <div class='card' style='background:#111; color:white; width:30%; padding:15px; text-align:center;'>
                    <img src='topi2.JPG' style='width:100%; height:auto;'>
                    <h2>Rp.460.500 <small>/ satu topi</small></h2>
                    <h3>topi bucket anak</h3>
                    <p>fungsi : melindungi kepala anak</p>
                    <p>warna : violet,biru dan hijau</p>
                    <p>desain dan gaya : menggunakan motif desain berbentuk telinga kelinci yang lucu dan cocok untuk anak anak</p>
                    <button style='margin-top:10px; padding:8px 15px; border:1px solid gold; background:none; color:white;'>GET NOW</button>
                </div>

                <div class='card' style='background:#111; color:white; width:30%; padding:15px; text-align:center;'>
                    <img src='topi3.JPG' style='width:100%; height:auto;'>
                    <h2>Rp.56.000.00 <small>/ satu topi</small></h2>
                    <h3>HAT CAT</h3>
                    <p>fungsi : aksesoris kucing</p>
                    <p>warna : abu-abu,biru muda dan pink</p>
                    <p>desain dan gaya : dibuat dengan bahan yang lembut sehingga kucing nyaman menggunakannya</p>
                    <button style='margin-top:10px; padding:8px 15px; border:1px solid gold; background:none; color:white;'>GET NOW</button>
                </div>
            </div>
        </td>
      </tr>";
echo "</table>";
?>

</body>
</html>